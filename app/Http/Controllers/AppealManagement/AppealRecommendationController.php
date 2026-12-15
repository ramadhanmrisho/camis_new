<?php

namespace App\Http\Controllers\AppealManagement;

use App\District;
use App\Http\Controllers\Controller;
use App\Models\AppealApplication;
use App\Models\AppealChecklist;
use App\Models\AppealImplication;
use App\Models\AppealRecommendation;
use App\Models\Applicant;
use App\Models\ApplicantRepresentative;
use App\Models\ApplicationAttachment;
use App\Models\AttachmentType;
use App\Models\BenefitType;
use App\Models\DGMail;
use App\Msdgapi;
use App\Models\SelectedSubjectMatter;
use App\Models\SummaryReport;
use App\Models\SubjectMatter;
use App\Models\Workflow;
use App\Models\WorkFlowAssignment;
use App\Notifications\DecisionLetterNotification;
use App\Notifications\WorkflowNotification;
use App\Region;
use App\Role;
use App\Services\MacReviewSummaries;
use App\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AppealRecommendationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }


    public function show($id)
    {
        $appeal = AppealApplication::with('applicant')->findOrFail($id);
        $workflow = Workflow::with(['sender.role', 'receiver'])->where('appeal_application_id', $id)
            ->where('category', 'recommendation')->where('action', 'create')->latest('id')->get();
        $assignment = $workflow->firstWhere('status', 'active');
        $attachments = ApplicationAttachment::with(['attachmentTypes', 'uploader:id,first_name,middle_name,last_name'])
            ->where('application_id', $id)->latest('id')->get();
        $staffs = User::where('id', '<>', Auth::id())->where('status', 'Enabled')->get();
        $officers = $staffs->where('role_id', Role::where('name', 'Officer')->value('id'));
        $representative = ApplicantRepresentative::where('applicant_id', $appeal->applicant_id)->first();
        $subjects = SelectedSubjectMatter::where('application_id', $id)->where('created_by', 'officer')->get();
        $implications = AppealImplication::where('appeal_application_id', $id)->get();
        $checklist = AppealChecklist::where('application_id', $id)->first();
        $subjectNames = SubjectMatter::whereIn('id', $subjects->pluck('subject_matter_id')->merge($implications->pluck('subject_matter_id'))->unique())
            ->pluck('name', 'id');

        return view('system.appeal_management.appeal_applications.showRecommendations', [
            'application_id' => $id,
            'workflow' => $workflow,
            'has_assigned' => $assignment->receiver_id ?? null,
            'has_assigned_to_recommend' => $assignment->receiver_id ?? null,
            'last_id' => $assignment->id ?? null,
            'officers' => $officers,
            'staffs' => $staffs,
            'attachments' => $attachments,
            'attachment_types' => AttachmentType::where('scope', 'Internal')->whereNotIn('id', $attachments->pluck('attachment_type_id'))->get(),
            'appeal_checklist' => $checklist,
            'regions' => Region::whereIn('id', array_filter([$representative->region_id ?? null, $checklist->region_id ?? null]))->pluck('name', 'id'),
            'districts' => District::whereIn('id', array_filter([$representative->district_id ?? null, $checklist->district_id ?? null]))->pluck('name', 'id'),
            'selected_subject_matters' => $subjects,
            'selected_benefit_name' => BenefitType::whereKey($subjects->first()->benefit_type_id ?? null)->value('name'),
            'subjectNames' => $subjectNames,
            'appeal_implication' => $implications,
            'recommendationSummary' => $appeal->latestRecommendation,
            'applicant' => $appeal->applicant,
            'has_representative' => (bool) $representative,
            'representative' => $representative,
        ]);
    }

    public function reviewSummary($id, MacReviewSummaries $mac)
    {
        $this->authorize('workflow-access');
        $appeal = AppealApplication::findOrFail($id);
        $details = $mac->get($appeal->review_number);
        if ($details === null) {
            return response()->view('system.appeal_management.appeal_applications.recommendationReviewSummary', [
                'message' => __('The Mac review summary is currently unavailable. Please try again.'),
            ], 503);
        }

        return view('system.appeal_management.appeal_applications.recommendationReviewSummary', [
            'message' => !$details ? __('No review summary was found for this appeal in Mac.') : null,
            'review_general_information' => $details['general_information'] ?? [],
            'incident_summary' => $details['incident_summary'] ?? [],
            'compensation_summary' => $details['compensation_summary'] ?? [],
            'review_decision_summary' => $details['review_decision_summary'] ?? [],
        ]);
    }


    public function recommendationToPS(Request $request, $id)
    {
        return $this->forwardRecommendation($request, $id, 'DSS', 'Permanent Secretary', 'recommended_message');
    }

    public function recommendationToMinister(Request $request, $id)
    {
        return $this->forwardRecommendation($request, $id, 'Permanent Secretary', 'Minister', 'recommended_message_to_minister');
    }

    private function forwardRecommendation(Request $request, $id, string $senderRole, string $recipientRole, string $minuteField)
    {
        $this->authorize('workflow-access');
        $sender = $request->user();
        abort_unless($sender->hasRole($senderRole), 403);

        $redirect = redirect()->route('showRecommendation', ['id' => $id]);
        try {
            $data = $request->validate([
                'workflow_step_id' => ['required', 'integer'],
                $minuteField => ['required', 'string'],
            ]);
            $minute = trim(str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($data[$minuteField]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($minute === '') {
                throw ValidationException::withMessages([$minuteField => __('Enter a minute before forwarding the recommendation.')]);
            }

            $receiver = DB::transaction(function () use ($id, $data, $sender, $minute, $recipientRole) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $current = Workflow::where('appeal_application_id', $id)->where('category', 'recommendation')
                    ->where('action', 'create')->where('status', 'active')->latest('id')->lockForUpdate()->first();
                if (!$current || $appeal->status === 'completed' || (int) $current->id !== (int) $data['workflow_step_id'] || $current->reply !== 'no') {
                    throw ValidationException::withMessages(['workflow_step_id' => __('This workflow step has changed. Review the current assignment before forwarding.')]);
                }
                abort_unless((int) $current->receiver_id === (int) $sender->id, 403);

                $receiver = User::whereHas('role', fn ($query) => $query->where('name', $recipientRole))
                    ->where('status', 'Enabled')->orderBy('id')->first();
                $level = $receiver ? WorkFlowAssignment::where('role_id', $receiver->role_id)
                    ->where('workflow_id', '>', 4)->orderBy('workflow_id')->value('workflow_id') : null;
                if (!$level) {
                    throw ValidationException::withMessages(['recipient' => __('No enabled :role with a recommendation workflow level is available.', ['role' => $recipientRole])]);
                }

                $step = new Workflow();
                $step->appeal_application_id = $id;
                $step->sender_id = $sender->id;
                $step->receiver_id = $receiver->id;
                $step->workflow_level_id = $level;
                $step->minute = $minute;
                $step->category = 'recommendation';
                $step->action = 'create';
                $step->status = 'active';
                $step->save();

                $current->status = 'completed';
                $current->save();

                return $receiver;
            });
        } catch (ValidationException $exception) {
            return $redirect->withInput()->withErrors($exception->errors(), 'recommendationForward');
        } catch (QueryException $exception) {
            report($exception);
            return $redirect->withInput()->withErrors(['workflow' => __('The recommendation could not be forwarded. Please try again.')], 'recommendationForward');
        }

        app()->terminating(function () use ($sender, $receiver) {
            try {
                Notification::sendNow($receiver, new WorkflowNotification([
                    'sender_name' => $sender->first_name . ' ' . $sender->last_name,
                    'receiver_name' => $receiver->first_name . ' ' . $receiver->last_name,
                ]));
            } catch (\Throwable $exception) {
                report($exception);
            }
        });

        return redirect()->route('appeal')->with('recommendation_forward_success', __('Recommendation forwarded to the :role.', ['role' => $recipientRole]));
    }


    public function userLevelDown($user_id){
        $user_role_id=User::where('id',$user_id)->first()->role_id;
        $assigned_levels=WorkFlowAssignment::where('role_id',$user_role_id)->where('workflow_id','<',5)->first();
        return $assigned_levels->workflow_id;
    }


    public function userLevelUp($user_id){
        $user_role_id=User::where('id',$user_id)->first()->role_id;
        $assigned_levels=WorkFlowAssignment::where('role_id',$user_role_id)->where('workflow_id','>',4)->first();
        return $assigned_levels->workflow_id;
    }



    public function updateRecommendation(Request $request,$id)
    {
        $recommendation=AppealRecommendation::where('appeal_application_id',$id)->first();
        $recommendation->summary_of_recommendation=$request->summary_of_recommendation;
        $recommendation->save();

        return redirect()->route('showRecommendation',['id'=>$id])->withStatus(__('Updated Successfully!'));

    }


    //MINISTER APPROVAL

    public  function approveRecommendation($id){

        DB::beginTransaction();
        try {
            $last_recommendation= AppealRecommendation::where('appeal_application_id', $id)->where('status','pending')->orderByDesc('created_at')->first();
            $last_recommendation->status = "Approved";
            $last_recommendation->save();

            $minute_model = new Workflow();
            $minute_model->minute = "Upload Decision letter";
            $minute_model->appeal_application_id = $id;
            $minute_model->sender_id = Auth::id();
            $minute_model->receiver_id = Auth::id();
            $minute_model->workflow_level_id = $this->userLevelUp(Auth::id());
            $minute_model->action = 'create';
            $minute_model->status = 'active';
            $minute_model->category = 'decision_letter';
            if ($minute_model->save()) {

                /*ALLOW OFFICER TO UPLOAD*/
                $minute_model = new Workflow();
                $minute_model->minute = "Upload Decision letter";
                $minute_model->appeal_application_id = $id;
                $minute_model->sender_id = Auth::id();
                $minute_model->receiver_id = $last_recommendation->created_by;
                $minute_model->workflow_level_id = $this->userLevelDown($last_recommendation->created_by);
                $minute_model->action = 'create';
                $minute_model->status = 'active';
                $minute_model->category = 'decision_letter';
                $minute_model->save();
                /*ALLOW OFFICER TO UPLOAD*/

                $last_minute = Workflow::where('appeal_application_id', $id)->where('status', 'active')->where('category', 'recommendation')->where('action', 'create')->orderByDesc('created_at')->first();
                /* Updating Last Minute*/
                $last_minute->status = 'completed';
                $last_minute->save();

                //Update Appeal Stage

                DB::table('appeal_applications')->where('id', $id)->update(['stages' => "Determined"]);
            }

            return redirect()->route('appeal')->withStatus(__('Approved Successfully!'));
        }
        catch (\Throwable $th){
            DB::rollBack();
         //   dd($th);
            return redirect()->route('showRecommendation',['id'=>$id])->withStatus(__('Failed to Assign'));
            // return view('system.appeal_management.appeal_applications.showAppeal',['staffs'=>$staffs,'application_id'=>$id])->withErrors('Failed to assign');

        } finally {
            DB::commit();
        }



    }

    //SHOW DECISION LETTER

    public function showDecisionLetter($id){

        $officer_id=Role::where('name','Officer')->first()->id;
        $staffs=User::all()->except(Auth::id())->where('status','Enabled');
        $officers=User::all()->except(Auth::id())->where('status','Enabled')->where('role_id',$officer_id);
        $workflow=Workflow::where('appeal_application_id',$id)->where('category','decision_letter')->where('action','create')->orderByDesc('created_at')->get();
        $dss_role_id=Role::where('name','DSS')->first()->id;
        $dss_user=User::where('role_id',$dss_role_id)->first()->id;
        $attachments=ApplicationAttachment::where('application_id',$id)->orderByDesc('created_at')->get();
        $present_attachments=array_column(ApplicationAttachment::all()->where('application_id',$id)->toArray(),'attachment_type_id');
        $attachment_types=AttachmentType::all()->where('scope','Internal')->whereNotIn('id',$present_attachments);
        $is_assigned= Workflow::where('appeal_application_id',$id)->where('status','active')->where('category','decision_letter')->where('action','create')->first();

        if(!empty($is_assigned)){
            $has_assigned= Workflow::where('appeal_application_id',$id)->where('status','active')->where('action','create')->where('category','decision_letter')->first()->receiver_id;
            $last_id= Workflow::where('appeal_application_id',$id)->where('status','active')->where('action','create')->where('category','decision_letter')->orderByDesc('created_at')->first()->id;
        }

        $appeal_checklist=AppealChecklist::where('application_id',$id)->first();
        $selected_subject_matters=SelectedSubjectMatter::where('application_id',$id)->where('created_by','officer')->get();
        $appeal_implication=AppealImplication::where('appeal_application_id',$id)->get();
        $selected_benefit_type=SelectedSubjectMatter::where('application_id',$id)->where('created_by','officer')->first()->benefit_type_id;
        $applicant=Applicant::where('id',AppealApplication::where('id',$id)->first()->applicant_id)->first();
        $has_representative=ApplicantRepresentative::where('applicant_id',AppealApplication::where('id',$id)->first()->applicant_id)->exists();
        if ($has_representative){
            $representative=ApplicantRepresentative::where('applicant_id',AppealApplication::where('id',$id)->first()->applicant_id)->first();
        }
        return view('system.appeal_management.appeal_applications.showDecisionLetter',[
            'staffs'=>$staffs,
            'application_id'=>$id,
            'workflow'=>$workflow,
            'has_assigned'=>!empty($is_assigned)?$has_assigned:'',
            'last_id'=>!empty($is_assigned)?$last_id:'',
            'officers'=>$officers,
            'attachments'=>$attachments,
            'attachment_types'=>$attachment_types,
            'appeal_checklist'=>!is_null($appeal_checklist)?$appeal_checklist:'',
            'selected_subject_matters'=>!is_null($selected_subject_matters)?$selected_subject_matters:'',
            'selected_benefit_type'=>!is_null($selected_benefit_type)?$selected_benefit_type:'',
            'appeal_implication'=>$appeal_implication,
            'applicant'=>!is_null($applicant)?$applicant:'',
            'has_representative'=>$has_representative,
            'representative'=>($has_representative)?$representative:'',
        ]);
    }




    //DECISION LETTER FORM

    public function decisionLetterForm($id)
    {
        $this->authorize('workflow-access');
        $appeal = AppealApplication::findOrFail($id);
        abort_unless(Workflow::where('appeal_application_id', $id)->where('category', 'decision_letter')
            ->where('action', 'create')->where('status', 'active')->where('receiver_id', Auth::id())->exists(), 403);

        $attachmentTypes = AttachmentType::where('scope', 'Internal')
            ->whereNotIn('id', ApplicationAttachment::where('application_id', $id)->select('attachment_type_id'))
            ->get(['id', 'name']);

        return view('system.appeal_management.appeal_applications.decisionLetterForm', [
            'attachment_types' => $attachmentTypes,
            'id' => $appeal->id,
        ]);
    }

    public function uploadDecisionLetter(Request $request, $id)
    {
        $this->authorize('workflow-access');
        $data = $request->validate([
            'attached_file' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'Document_Name' => ['required', 'integer', Rule::exists('attachment_types', 'id')->where('scope', 'Internal')],
        ]);

        $disk = Storage::disk('public');
        $path = null;
        try {
            $appeal = DB::transaction(function () use ($request, $id, $data, &$path) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $steps = Workflow::where('appeal_application_id', $id)->where('category', 'decision_letter')
                    ->where('action', 'create')->where('status', 'active');
                if ($appeal->status === 'completed') {
                    throw ValidationException::withMessages(['attached_file' => __('This appeal has already been completed.')]);
                }

                abort_unless((clone $steps)->where('receiver_id', $request->user()->id)->exists(), 403);
                if (ApplicationAttachment::where('application_id', $id)->where('attachment_type_id', $data['Document_Name'])->exists()) {
                    throw ValidationException::withMessages(['Document_Name' => __('This document type has already been uploaded for the appeal.')]);
                }

                $path = $request->file('attached_file')->store('Attachments', 'public');
                if (!$path) {
                    throw ValidationException::withMessages(['attached_file' => __('The PDF could not be stored. Please try again.')]);
                }

                $attachment = new ApplicationAttachment();
                $attachment->application_id = $id;
                $attachment->attachment_type_id = $data['Document_Name'];
                $attachment->path = basename($path);
                $attachment->created_by = $request->user()->id;
                $attachment->save();

                $steps->update(['status' => 'completed']);
                $appeal->stages = 'Decision Communicated';
                $appeal->status = 'completed';
                $appeal->decision_date = now()->toDateString();
                $appeal->save();

                return $appeal;
            });
        } catch (\Throwable $exception) {
            if ($path) {
                $disk->delete($path);
            }
            if ($exception instanceof ValidationException
                || $exception instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
                || $exception instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                throw $exception;
            }

            report($exception);
            return redirect()->route('decisionLetterForm', ['id' => $id])->withInput()
                ->withErrors(['attached_file' => __('The decision letter could not be uploaded. Please try again.')]);
        }

        app()->terminating(function () use ($appeal, $disk, $path) {
            try {
                $email = DGMail::where('status', 'Active')->value('mail');
                if ($email) {
                    Notification::route('mail', $email)->notify(new DecisionLetterNotification($disk->path($path)));
                }
            } catch (\Throwable $exception) {
                report($exception);
            }

            try {
                $phone = match ($appeal->applicant_type) {
                    'Appellant' => Applicant::whereKey($appeal->applicant_id)->value('phone_number'),
                    'On Behalf Of Appellant' => ApplicantRepresentative::where('applicant_id', $appeal->applicant_id)->value('phone_number'),
                    default => null,
                };

                if ($phone) {
                    Msdgapi::SMSAPI(
                        'Dear Customer your Appeal application has completed successfully. Visit our Portal to Download Your Decision Letter. Your Appeal Number is ' . $appeal->appeal_number,
                        $phone
                    );
                }
            } catch (\Throwable $exception) {
                report($exception);
            }
        });

        return redirect()->route('appeal')->with('decision_letter_success', __('Decision letter uploaded successfully.'));
    }


//RECOMMENDATION FUNCTION
    public function submitRecommendations(Request $request, $id)
    {
        $this->authorize('workflow-access');
        $officer = $request->user();
        abort_unless($officer->hasRole('Officer'), 403);

        $data = $request->validate([
            'workflow_step_id' => ['required', 'integer'],
            'summary_of_appeal' => ['required', 'string'],
            'observation_summary' => ['required', 'string'],
            'recommendation_summary' => ['required', 'string'],
            'subject_matter_value' => ['required', 'array'],
            'subject_matter_value.*' => ['required', 'string'],
            'implication' => ['required', 'array'],
            'implication.*' => ['required', 'string'],
            'attached_file' => ['nullable', 'array'],
            'attached_file.*' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'moreAttachmentsId' => ['nullable', 'array'],
            'moreAttachmentsId.*' => ['nullable', 'integer', Rule::exists('attachment_types', 'id')->where('scope', 'Internal')->where('status', 'Active')],
        ]);

        $summaries = [];
        foreach (['summary_of_appeal', 'observation_summary', 'recommendation_summary'] as $field) {
            $summaries[$field] = trim(str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($data[$field]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($summaries[$field] === '') {
                return back()->withInput()->withErrors([$field => __('Complete all three summaries before submitting.')]);
            }
        }
        $files = $request->file('attached_file', []);
        $attachmentTypes = array_filter($data['moreAttachmentsId'] ?? []);
        if (array_diff_key($files, $attachmentTypes) || array_diff_key($attachmentTypes, $files)) {
            return back()->withInput()->withErrors(['attached_file' => __('Choose a document type and PDF for each attachment.')]);
        }

        $paths = [];
        try {
            $receiver = DB::transaction(function () use ($id, $officer, $data, $summaries, $files, $attachmentTypes, &$paths) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $assignment = Workflow::activeForRecommendation($id)->lockForUpdate()->first();
                if (!$assignment || $appeal->status === 'completed' || (int) $data['workflow_step_id'] !== (int) $assignment->id) {
                    throw ValidationException::withMessages(['workflow_step_id' => __('This workflow step has changed. Review the current assignment before submitting.')]);
                }
                abort_unless((int) $assignment->receiver_id === (int) $officer->id, 403);

                $subjectIds = SelectedSubjectMatter::where('application_id', $id)->where('created_by', 'officer')
                    ->distinct()->pluck('subject_matter_id')->all();
                if (!$subjectIds || array_diff($subjectIds, array_keys($data['subject_matter_value']))
                    || array_diff(array_keys($data['subject_matter_value']), $subjectIds)
                    || array_diff($subjectIds, array_keys($data['implication'])) || array_diff(array_keys($data['implication']), $subjectIds)) {
                    throw ValidationException::withMessages(['implication' => __('Enter an observed value and implication for each subject matter on this appeal.')]);
                }

                $dss = User::whereHas('role', fn ($query) => $query->where('name', 'DSS'))
                    ->where('status', 'Enabled')->orderBy('id')->first();
                $level = $dss ? WorkFlowAssignment::where('role_id', $dss->role_id)
                    ->where('workflow_id', '>', 4)->orderBy('workflow_id')->value('workflow_id') : null;
                if (!$level) {
                    throw ValidationException::withMessages(['recommendation' => __('No enabled DSS recipient is available for approval.')]);
                }

                foreach ($files as $key => $file) {
                    $path = $file->store('Attachments', 'public');
                    if (!$path) {
                        throw ValidationException::withMessages(['attached_file' => __('An attachment could not be stored. Please try again.')]);
                    }
                    $paths[] = $path;
                    $attachment = new ApplicationAttachment();
                    $attachment->application_id = $id;
                    $attachment->attachment_type_id = $attachmentTypes[$key];
                    $attachment->path = basename($path);
                    $attachment->created_by = $officer->id;
                    $attachment->save();
                }

                foreach ($subjectIds as $subjectId) {
                    $implication = AppealImplication::where('appeal_application_id', $id)->where('subject_matter_id', $subjectId)
                        ->where('status', 'pending')->latest('id')->first() ?? new AppealImplication();
                    $implication->appeal_application_id = $id;
                    $implication->created_by = $officer->id;
                    $implication->subject_matter_id = $subjectId;
                    $implication->subject_matter_value = $data['subject_matter_value'][$subjectId];
                    $implication->implication = $data['implication'][$subjectId];
                    $implication->status = 'pending';
                    $implication->save();
                }

                $recommendation = AppealRecommendation::where('appeal_application_id', $id)->where('status', 'pending')
                    ->latest('id')->first() ?? new AppealRecommendation();
                $recommendation->appeal_application_id = $id;
                $recommendation->created_by = $officer->id;
                $recommendation->summary_of_appeal = $summaries['summary_of_appeal'];
                $recommendation->summary_of_observation = $summaries['observation_summary'];
                $recommendation->summary_of_recommendation = $summaries['recommendation_summary'];
                $recommendation->status = 'pending';
                $recommendation->save();

                $step = new Workflow();
                $step->appeal_application_id = $id;
                $step->sender_id = $officer->id;
                $step->receiver_id = $dss->id;
                $step->workflow_level_id = $level;
                $step->minute = __('Seeking your approval');
                $step->action = 'create';
                $step->status = 'active';
                $step->category = 'recommendation';
                $step->save();

                $assignment->status = 'completed';
                $assignment->save();
                $appeal->stages = 'Heard';
                $appeal->save();

                return $dss;
            });
        } catch (ValidationException $exception) {
            Storage::disk('public')->delete($paths);
            if (isset($exception->errors()['workflow_step_id'])) {
                return redirect()->route('appeal')->withErrors($exception->errors(), 'implementation');
            }
            return back()->withInput()->withErrors($exception->errors());
        } catch (QueryException $exception) {
            Storage::disk('public')->delete($paths);
            report($exception);
            return back()->withInput()->withErrors(['recommendation' => __('The recommendation could not be saved. Please try again.')]);
        }

        app()->terminating(function () use ($officer, $receiver) {
            try {
                Notification::sendNow($receiver, new WorkflowNotification([
                    'sender_name' => $officer->first_name . ' ' . $officer->last_name,
                    'receiver_name' => $receiver->first_name . ' ' . $receiver->last_name,
                ]));
            } catch (\Throwable $exception) {
                report($exception);
            }
        });

        return redirect()->route('appeal')->with('implementation_success', __('Recommendation submitted to DSS for approval.'));
    }


    /*  REVERSE FUNCTION*/
    public function reverseRecommend(Request $request,$id){

        DB::beginTransaction();
        try {
            $last_minute=Workflow::where('appeal_application_id',$id)->where('status','active')->where('category','recommendation')->where('action','create')->orderByDesc('created_at')->first();
            $minute_model = new Workflow();
            $minute_model->minute = ucfirst(strtolower(strip_tags($request->reply_message)));
            $minute_model->appeal_application_id = $id;
            $minute_model->sender_id = Auth::id();
            $minute_model->receiver_id = $last_minute->sender_id;
            $minute_model->workflow_level_id = $this->userLevelDown($last_minute->sender_id);
            $minute_model->action = 'create';
            $minute_model->status = 'active';
            $minute_model->reply = 'yes';
            $minute_model->category ='recommendation';

            /* Updating Last Minute*/
            $last_minute->status='completed';
            $last_minute->save();

            if ($minute_model->save()) {
                /*Email Notification*/

                $details = [
                    'sender_name' => User::where('id', Auth::id())->first()->first_name . ' ' . User::where('id', Auth::id())->first()->last_name,
                    'receiver_name' => User::where('id', $minute_model->receiver_id)->first()->first_name . ' ' . User::where('id', $minute_model->receiver_id)->first()->last_name,
                ];
                $receiver = User::where('id', $minute_model->receiver_id)->first();
                Notification::sendNow($receiver, new WorkflowNotification($details));

            }
            return redirect()->route('appeal')->withStatus(__('Sent Successfully!'));



        }
        catch (\Throwable $th){
            DB::rollBack();
            //dd($th);
            return redirect()->route('viewAppeal',['id'=>$id])->withStatus(__('Failed to submit! Please Contact System Admin'));
            // return view('system.appeal_management.appeal_applications.showAppeal',['staffs'=>$staffs,'application_id'=>$id])->withErrors('Failed to assign');

        } finally {
            DB::commit();
        }

    }



    /* REPLY FUNCTION*/
    public function replyRecommend(Request $request,$id){
        DB::beginTransaction();
        try {
            $last_minute=Workflow::where('appeal_application_id',$id)->where('status','active')->where('category','recommendation')->where('action','create')->orderByDesc('created_at')->first();
            $minute_model = new Workflow();
            $minute_model->minute = ucfirst(strtolower(strip_tags($request->reply_message)));
            $minute_model->appeal_application_id = $id;
            $minute_model->sender_id = Auth::id();
            $minute_model->receiver_id = $last_minute->sender_id;
            $minute_model->workflow_level_id = $this->userLevelDown($last_minute->sender_id);
            $minute_model->action = 'create';
            $minute_model->status = 'active';
            //$minute_model->reverse = 'yes';
            $minute_model->category = 'recommendation';

            /* Updating Last Minute*/
            $last_minute->status='completed';
            $last_minute->save();

            if ($minute_model->save()) {
                /*Email Notification*/
                $details = [
                    'sender_name' => User::where('id', Auth::id())->first()->first_name . ' ' . User::where('id', Auth::id())->first()->last_name,
                    'receiver_name' => User::where('id', $minute_model->receiver_id)->first()->first_name . ' ' . User::where('id', $minute_model->receiver_id)->first()->last_name,
                ];
                $receiver = User::where('id', $minute_model->receiver_id)->first();
                Notification::sendNow($receiver, new WorkflowNotification($details));
            }
            return redirect()->route('appeal')->withStatus(__('Sent Successfully!'));

        }
        catch (\Throwable $th){
            DB::rollBack();
            return redirect()->route('viewAppeal',['id'=>$id])->withStatus(__('Failed to Assign'));
            // return view('system.appeal_management.appeal_applications.showAppeal',['staffs'=>$staffs,'application_id'=>$id])->withErrors('Failed to assign');


        } finally {
            DB::commit();
        }


    }






    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
