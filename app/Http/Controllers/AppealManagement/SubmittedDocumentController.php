<?php

namespace App\Http\Controllers\AppealManagement;

use App\Http\Controllers\Controller;
use App\Models\AppealApplication;
use App\Models\AppealChecklist;
use App\Models\AppealImplication;
use App\Models\Applicant;
use App\Models\ApplicantRepresentative;
use App\Models\ApplicationAttachment;
use App\Models\AttachmentType;
use App\Models\BenefitType;
use App\Models\CopiedWorkflow;
use App\Models\PanelistMember;
use App\Models\SelectedSubjectMatter;
use App\Models\SummaryReport;
use App\Models\SubjectMatter;
use App\Models\Workflow;
use App\Models\WorkFlowAssignment;
use App\Notifications\WorkflowNotification;
use App\Region;
use App\Role;
use App\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SubmittedDocumentController extends Controller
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
        $officer_id=Role::where('name','Officer')->first()->id;
        $staffs=User::all()->except(Auth::id())->where('status','Enabled');
        $officers=User::all()->except(Auth::id())->where('status','Enabled')->where('role_id',$officer_id);
        $workflow=Workflow::where('appeal_application_id',$id)->whereIn('category', ['submitted_doc', 'panel'])->where('action','create')->orderByDesc('created_at')->get();
        $attachments = ApplicationAttachment::with(['attachmentTypes', 'uploader:id,first_name,middle_name,last_name'])
            ->where('application_id', $id)->get();
        $attachment_types=AttachmentType::all()->where('scope','Internal');
        $assignment = $workflow->where('status', 'active')->sortByDesc('id')->first();
        $panelAssignment = $workflow->where('status', 'active')->where('category', 'panel')->sortByDesc('id')->first();

        $appeal_checklist=AppealChecklist::where('application_id',$id)->first();
        $selected_subject_matters=SelectedSubjectMatter::where('application_id',$id)->where('created_by','officer')->get();
        $selected_benefit_type=$selected_subject_matters->first()->benefit_type_id ?? null;

        $initiate_workflow=Workflow::where('appeal_application_id',$id)->where('category','submitted_doc_by_wcf')->where('status','active')->where('action','create')->first();

        return view('system.appeal_management.appeal_applications.showSubmittedDoc',[
            'staffs'=>$staffs,
            'application_id'=>$id,
            'workflow'=>$workflow,
            'has_assigned' => $assignment->receiver_id ?? null,
            'has_assigned_to_recommend' => $panelAssignment->receiver_id ?? null,
            'last_id' => $assignment->id ?? null,
            'panelStepId' => $panelAssignment->id ?? null,
            'panelSummary' => SummaryReport::where('appeal_application_id', $id)->latest('id')->first(),
            'officers'=>$officers,
            'attachments'=>$attachments,
            'attachment_types'=>$attachment_types,
            'appeal_checklist'=>!is_null($appeal_checklist)?$appeal_checklist:'',
            'selected_subject_matters'=>!is_null($selected_subject_matters)?$selected_subject_matters:'',
            'selected_benefit_type'=>!is_null($selected_benefit_type)?$selected_benefit_type:'',
            'initiate_workflow'=>$initiate_workflow
        ]);
    }

    public function showDecision($id)
    {
        $attachments=ApplicationAttachment::all()->where('application_id',$id);
        $attachment_types=AttachmentType::all()->where('scope','Internal');
        $applicant=Applicant::where('id',AppealApplication::where('id',$id)->first()->applicant_id)->first();
        $has_representative=ApplicantRepresentative::where('applicant_id',AppealApplication::where('id',$id)->first()->applicant_id)->exists();
        if ($has_representative){
            $representative=ApplicantRepresentative::where('applicant_id',AppealApplication::where('id',$id)->first()->applicant_id)->first();
        }

        $selected_subject_matters=SelectedSubjectMatter::where('application_id',$id)->where('created_by','applicant')->get();
        $selected_benefit_type=SelectedSubjectMatter::where('application_id',$id)->where('created_by','applicant')->first()->benefit_type_id;
        $appeal_implication=AppealImplication::where('appeal_application_id',$id)->get();
        $appeal_checklist=AppealChecklist::where('application_id',$id)->first();

        return view('system.appeal_management.appeal_applications.showDecision',[
            'application_id'=>$id,
            'attachments'=>$attachments,
            'selected_subject_matters'=>!is_null($selected_subject_matters)?$selected_subject_matters:'',
            'selected_benefit_type'=>!is_null($selected_benefit_type)?$selected_benefit_type:'',
            'applicant'=>!is_null($applicant)?$applicant:'',
            'has_representative'=>$has_representative,
            'representative'=>($has_representative)?$representative:'',
            'appeal_implication'=>$appeal_implication,
            'appeal_checklist'=>$appeal_checklist,
        ]);


    }

    public function officerDecision($id)
    {
        $this->authorize('workflow-access');
        abort_unless(auth()->user()->hasRole('Officer'), 403);
        $appeal = AppealApplication::findOrFail($id);
        $assignment = $this->activeOfficerDecision($id)->first();
        abort_unless($assignment && (int) $assignment->receiver_id === (int) auth()->id(), 403);

        return view('system.appeal_management.appeal_applications.officerDecision', [
            'application_id' => $appeal->id,
            'assignmentId' => $assignment->id,
            'attachment_types' => AttachmentType::where('scope', 'Internal')->where('status', 'Active')->orderBy('name')->get(),
        ]);
    }

    public function addSummary(Request $request, $id)
    {
        $this->authorize('workflow-access');
        $officer = $request->user();
        abort_unless($officer->hasRole('Officer'), 403);
        $data = $request->validate([
            'decision_required' => ['required', Rule::in(['Panel', 'Guidance'])],
            'assignment_id' => ['nullable', 'integer'],
            'moreName' => ['required_if:decision_required,Panel', 'array'],
            'moreName.*' => ['required', 'string', 'max:255'],
            'moreDesignation' => ['required_if:decision_required,Panel', 'array'],
            'moreDesignation.*' => ['required', 'string', 'max:255'],
            'moreInstitution' => ['required_if:decision_required,Panel', 'array'],
            'moreInstitution.*' => ['required', 'string', 'max:255'],
            'institution' => ['required_if:decision_required,Guidance', 'nullable', 'string', 'max:255'],
            'reasons' => ['required_if:decision_required,Panel', 'nullable', 'string'],
            'claim_appeal_summary' => ['required_if:decision_required,Panel', 'nullable', 'string'],
            'guidance_reasons' => ['required_if:decision_required,Guidance', 'nullable', 'string'],
            'appeal_summary_guidance' => ['required_if:decision_required,Guidance', 'nullable', 'string'],
            'attached_file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'attachment_type_id' => ['nullable', 'required_with:attached_file', 'integer',
                Rule::exists('attachment_types', 'id')->where('scope', 'Internal')->where('status', 'Active')],
        ]);

        $panel = $data['decision_required'] === 'Panel';
        $reasonsField = $panel ? 'reasons' : 'guidance_reasons';
        $summaryField = $panel ? 'claim_appeal_summary' : 'appeal_summary_guidance';
        $descriptions = [];
        foreach ([$reasonsField, $summaryField] as $field) {
            $descriptions[$field] = trim(str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($data[$field]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($descriptions[$field] === '') {
                return back()->withInput()->withErrors([$field => __('Enter the reasons and appeal summary.')]);
            }
        }

        if ($panel && (array_diff_key($data['moreName'], $data['moreDesignation'])
            || array_diff_key($data['moreName'], $data['moreInstitution'])
            || array_diff_key($data['moreDesignation'], $data['moreName'])
            || array_diff_key($data['moreInstitution'], $data['moreName']))) {
            return back()->withInput()->withErrors(['moreName' => __('Enter a name, designation, and institution for every expert.')]);
        }

        $file = $request->file('attached_file');
        $path = null;
        try {
            $receiver = DB::transaction(function () use ($id, $officer, $data, $panel, $file, $descriptions, $reasonsField, $summaryField, &$path) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $assignment = $this->activeOfficerDecision($id)->lockForUpdate()->first();
                if (!$assignment || $appeal->status === 'completed'
                    || (isset($data['assignment_id']) && (int) $data['assignment_id'] !== (int) $assignment->id)) {
                    throw ValidationException::withMessages(['assignment_id' => __('This workflow step is no longer available.')]);
                }
                abort_unless((int) $assignment->receiver_id === (int) $officer->id, 403);
                if (Workflow::where('appeal_application_id', $id)->where('category', 'panel')->where('status', 'active')->exists()) {
                    throw ValidationException::withMessages(['assignment_id' => __('A summary is already awaiting approval.')]);
                }

                $dss = User::whereHas('role', fn ($query) => $query->where('name', 'DSS'))
                    ->where('status', 'Enabled')->orderBy('id')->first();
                $level = $dss ? WorkFlowAssignment::where('role_id', $dss->role_id)
                    ->where('workflow_id', '>', 4)->orderBy('workflow_id')->value('workflow_id') : null;
                if (!$level) {
                    throw ValidationException::withMessages(['summary' => __('No enabled DSS recipient is available for approval.')]);
                }

                if ($panel) {
                    foreach ($data['moreName'] as $key => $name) {
                        $expert = new PanelistMember();
                        $expert->appeal_application_id = $id;
                        $expert->created_by = $officer->id;
                        $expert->full_name = $name;
                        $expert->designation = $data['moreDesignation'][$key];
                        $expert->institution = $data['moreInstitution'][$key];
                        $expert->status = 'pending';
                        $expert->save();
                    }
                }

                if ($file) {
                    $path = $file->store('Attachments', 'public');
                    if (!$path) {
                        throw ValidationException::withMessages(['attached_file' => __('The attachment could not be saved.')]);
                    }

                    $attachment = new ApplicationAttachment();
                    $attachment->application_id = $id;
                    $attachment->attachment_type_id = $data['attachment_type_id'];
                    $attachment->path = basename($path);
                    $attachment->created_by = $officer->id;
                    $attachment->save();
                }

                $report = new SummaryReport();
                $report->appeal_application_id = $id;
                $report->requirement_type = $data['decision_required'];
                $report->reasons_for_requiring = $descriptions[$reasonsField];
                $report->claim_appeal_summary = $descriptions[$summaryField];
                $report->institution_name = $panel ? null : $data['institution'];
                $report->attachment_type_id = $file ? $data['attachment_type_id'] : null;
                $report->path = $path ? basename($path) : null;
                $report->created_by = $officer->id;
                $report->status = 'pending';
                $report->save();

                $assignment->status = 'completed';
                $assignment->save();

                $step = new Workflow();
                $step->minute = __('Seeking your approval');
                $step->appeal_application_id = $id;
                $step->sender_id = $officer->id;
                $step->receiver_id = $dss->id;
                $step->workflow_level_id = $level;
                $step->action = 'create';
                $step->status = 'active';
                $step->category = 'panel';
                $step->save();

                return $dss;
            });
        } catch (ValidationException $exception) {
            if (isset($exception->errors()['assignment_id'])) {
                return redirect()->route('showSubmittedDoc', ['id' => $id])->withErrors($exception->errors(), 'officerSummary');
            }
            return back()->withInput()->withErrors($exception->errors());
        } catch (QueryException $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            report($exception);
            return back()->withInput()->withErrors(['summary' => __('The summary could not be saved. Please try again.')]);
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

        return redirect()->route('showSubmittedDoc', ['id' => $id])
            ->with('officer_summary_success', __('Summary submitted to DSS for approval.'));
    }

    private function activeOfficerDecision($id)
    {
        return Workflow::where('appeal_application_id', $id)->where('category', 'submitted_doc_by_wcf')
            ->where('status', 'active')->where('action', 'create')->latest('id');
    }


    public function userLevelUp($user_id){
        $user_role_id=User::where('id',$user_id)->first()->role_id;
        $assigned_levels=WorkFlowAssignment::where('role_id',$user_role_id)->where('workflow_id','>',4)->first();
        return $assigned_levels->workflow_id;
    }

    public function updateSummary(Request $request,$id)
    {
        $summary_report=SummaryReport::where('appeal_application_id',$id)->first();
        $summary_report->claim_appeal_summary=$request->claim_appeal_summary;
        $summary_report->save();


        //SAVING ATTACHMENTS
        if ($request->hasFile('attached_file')) {
            $application_attachment = new ApplicationAttachment();
            $application_attachment->application_id = $id;
            $application_attachment->attachment_type_id = $request->attachment_type_id;
            $application_attachment->path = $request->file('attached_file')->getClientOriginalName();
            $application_attachment->created_by = Auth::id();
            $application_attachment->save();

            //PUT FILES INTO FOLDER
            $filename = $request->file('attached_file')->getClientOriginalName();
            $path = 'Attachments/' . $filename;
            Storage::disk('public')->put($path, fopen($request->file('attached_file'), 'r+'));
        }

        return redirect()->route('showSubmittedDoc',['id'=>$id])->withStatus(__('Updated Successfully!'));

    }




    public function recommendToPS(Request $request, $id)
    {
        return $this->forwardSummary($request, $id, 'DSS', 'Permanent Secretary', 'recommended_message');
    }

    public function recommendToMinister(Request $request, $id)
    {
        return $this->forwardSummary($request, $id, 'Permanent Secretary', 'Minister', 'recommended_message_to_minister');
    }

    private function forwardSummary(Request $request, $id, string $senderRole, string $recipientRole, string $field)
    {
        $this->authorize('workflow-access');
        $sender = $request->user();
        abort_unless($sender->hasRole($senderRole), 403);

        $redirect = redirect()->route('showSubmittedDoc', ['id' => $id]);
        try {
            $data = $request->validate([
                $field => ['required', 'string', 'max:10000'],
                'panel_step_id' => ['required', 'integer'],
            ]);
            $message = trim(str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($data[$field]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($message === '') {
                throw ValidationException::withMessages([$field => __('Enter a minute before forwarding the summary.')]);
            }

            $receiver = DB::transaction(function () use ($id, $data, $sender, $recipientRole, $message) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $current = Workflow::where('appeal_application_id', $id)->where('category', 'panel')
                    ->where('action', 'create')->where('status', 'active')->latest('id')->lockForUpdate()->first();
                if (!$current || $appeal->status === 'completed' || (int) $current->id !== (int) $data['panel_step_id'] || $current->reply !== 'no') {
                    throw ValidationException::withMessages(['panel_step_id' => __('This workflow step has changed. Review the current assignment before forwarding.')]);
                }
                abort_unless((int) $current->receiver_id === (int) $sender->id, 403);

                $receiver = User::whereHas('role', fn ($query) => $query->where('name', $recipientRole))
                    ->where('status', 'Enabled')->orderBy('id')->first();
                $level = $receiver ? WorkFlowAssignment::where('role_id', $receiver->role_id)
                    ->where('workflow_id', '>', 4)->orderBy('workflow_id')->value('workflow_id') : null;
                if (!$level) {
                    throw ValidationException::withMessages(['recipient' => __('No enabled :role recipient is available.', ['role' => $recipientRole])]);
                }

                $step = new Workflow();
                $step->appeal_application_id = $id;
                $step->sender_id = $sender->id;
                $step->receiver_id = $receiver->id;
                $step->workflow_level_id = $level;
                $step->minute = $message;
                $step->category = 'panel';
                $step->action = 'create';
                $step->status = 'active';
                $step->save();

                $current->status = 'completed';
                $current->save();

                if ($recipientRole === 'Minister') {
                    $summary = SummaryReport::where('appeal_application_id', $id)->latest('id')->lockForUpdate()->first();
                    if ($summary && $summary->status === 'Rejected') {
                        $summary->status = 'pending';
                        $summary->save();
                    }
                }

                return $receiver;
            });
        } catch (ValidationException $exception) {
            return $redirect->withInput()->withErrors($exception->errors(), 'summaryForward');
        } catch (QueryException $exception) {
            report($exception);
            return $redirect->withInput()->withErrors(['workflow' => __('The summary could not be forwarded. Please try again.')], 'summaryForward');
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

        return $redirect->with('summary_forward_success', __('Summary forwarded to :role.', ['role' => $recipientRole]));
    }


    public function ministerApproval(Request $request, $id)
    {
        return $this->decidePanelSummary($request, $id, true);
    }

    public function declinePanel(Request $request, $id)
    {
        return $this->decidePanelSummary($request, $id, false);
    }

    private function decidePanelSummary(Request $request, $id, bool $approve)
    {
        $this->authorize('workflow-access');
        $minister = $request->user();
        abort_unless($minister->hasRole('Minister'), 403);

        $redirect = redirect()->route('showSubmittedDoc', ['id' => $id]);
        try {
            $rules = ['panel_step_id' => ['required', 'integer']];
            if (!$approve) {
                $rules['decline_reason'] = ['required', 'string', 'max:10000'];
            }
            $data = $request->validate($rules);
            $message = $approve
                ? __('Approved')
                : trim(str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($data['decline_reason']), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
            if ($message === '') {
                throw ValidationException::withMessages(['decline_reason' => __('Enter a reason for rejecting the summary.')]);
            }

            $receiver = DB::transaction(function () use ($id, $data, $minister, $approve, $message) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $current = Workflow::where('appeal_application_id', $id)->where('category', 'panel')
                    ->where('action', 'create')->where('status', 'active')->latest('id')->lockForUpdate()->first();
                if (!$current || $appeal->status === 'completed' || (int) $current->id !== (int) $data['panel_step_id'] || $current->reply !== 'no') {
                    throw ValidationException::withMessages(['panel_step_id' => __('This summary is no longer awaiting your decision.')]);
                }
                abort_unless((int) $current->receiver_id === (int) $minister->id, 403);

                $summary = SummaryReport::where('appeal_application_id', $id)->latest('id')->lockForUpdate()->first();
                if (!$summary || $summary->status !== 'pending') {
                    throw ValidationException::withMessages(['summary' => __('There is no pending summary to decide.')]);
                }

                $receiver = User::where('status', 'Enabled')->find($approve ? $summary->created_by : $current->sender_id);
                $level = $receiver ? $this->panelDecisionLevel($receiver) : null;
                if (!$level) {
                    throw ValidationException::withMessages(['recipient' => __('The recipient is unavailable to receive this decision.')]);
                }

                $next = new Workflow();
                $next->appeal_application_id = $id;
                $next->sender_id = $minister->id;
                $next->receiver_id = $receiver->id;
                $next->workflow_level_id = $level;
                $next->minute = $message;
                $next->action = 'create';
                $next->status = 'active';
                $next->category = 'panel';
                $next->save();

                if ($approve) {
                    $secretary = User::where('status', 'Enabled')->find($current->sender_id);
                    $dssStep = Workflow::where('appeal_application_id', $id)->where('category', 'panel')
                        ->whereHas('sender.role', fn ($query) => $query->where('name', 'DSS'))->latest('id')->first();
                    $dss = $dssStep?->sender;
                    foreach (collect([$secretary, $dss])->filter()->unique('id') as $staff) {
                        $copyLevel = $this->panelDecisionLevel($staff);
                        if ($staff->status !== 'Enabled' || !$copyLevel || (int) $staff->id === (int) $receiver->id) {
                            continue;
                        }
                        $copy = new CopiedWorkflow();
                        $copy->forceFill($next->only(['appeal_application_id', 'sender_id', 'minute', 'category', 'status']));
                        $copy->receiver_id = $staff->id;
                        $copy->workflow_level_id = $copyLevel;
                        $copy->action = 'view';
                        $copy->save();
                    }
                }

                $summary->status = $approve ? 'Approved' : 'Rejected';
                $summary->save();
                $current->status = 'completed';
                $current->save();

                return $receiver;
            });
        } catch (ValidationException $exception) {
            return $redirect->withInput()->withErrors($exception->errors(), 'ministerDecision');
        } catch (QueryException $exception) {
            report($exception);
            return $redirect->withInput()->withErrors(['summary' => __('The decision could not be saved. Please try again.')], 'ministerDecision');
        }

        app()->terminating(function () use ($minister, $receiver) {
            try {
                Notification::sendNow($receiver, new WorkflowNotification([
                    'sender_name' => $minister->first_name . ' ' . $minister->last_name,
                    'receiver_name' => $receiver->first_name . ' ' . $receiver->last_name,
                ]));
            } catch (\Throwable $exception) {
                report($exception);
            }
        });

        return $redirect->with('minister_decision_success', $approve
            ? __('Summary approved and returned to the officer.')
            : __('Summary rejected and returned to the Permanent Secretary.'));
    }

    private function panelDecisionLevel(User $user)
    {
        return WorkFlowAssignment::where('role_id', $user->role_id)->where('workflow_id', '<', 5)
            ->orderBy('workflow_id')->value('workflow_id');
    }


public function userLevelDown($user_id){
        $user_role_id=User::where('id',$user_id)->first()->role_id;
        $assigned_levels=WorkFlowAssignment::where('role_id',$user_role_id)->where('workflow_id','<',5)->first();
        return $assigned_levels->workflow_id;
    }



//IMPLEMENTING DECISION
    public function implementDecisionForm($id)
    {
        $this->authorize('workflow-access');
        abort_unless(auth()->user()->hasRole('Officer'), 403);
        $appeal = AppealApplication::findOrFail($id);
        $assignment = Workflow::activeForRecommendation($id)->first();
        abort_unless($assignment && (int) $assignment->receiver_id === (int) auth()->id(), 403);

        $attachmentTypes = AttachmentType::where('scope', 'Internal')->where('status', 'Active')
            ->whereNotIn('id', ApplicationAttachment::where('application_id', $id)->select('attachment_type_id'))->orderBy('name')->get();
        $subjects = SubjectMatter::whereIn('id', SelectedSubjectMatter::where('application_id', $id)
            ->where('created_by', 'officer')->select('subject_matter_id'))->orderBy('id')->get(['id', 'name']);

        return view('system.appeal_management.appeal_applications.implementationForm', [
            'application_id' => $appeal->id,
            'attachment_types' => $attachmentTypes,
            'selected_subject_matters' => $subjects,
            'workflowStepId' => $assignment->id,
        ]);
    }


    /* REPLY FUNCTION*/
    public function reply(Request $request,$id){
        DB::beginTransaction();
        try {
            $last_minute=Workflow::where('appeal_application_id',$id)->where('status','active')->where('category','panel')->where('action','create')->orderByDesc('created_at')->first();
            $minute_model = new Workflow();
            $minute_model->minute = ucfirst(strtolower(strip_tags($request->reply_message)));
            $minute_model->appeal_application_id = $id;
            $minute_model->sender_id = Auth::id();
            $minute_model->receiver_id = $last_minute->sender_id;
            $minute_model->workflow_level_id = $this->userLevelUp($last_minute->sender_id);
            $minute_model->action = 'create';
            $minute_model->status = 'active';
            $minute_model->category ='panel';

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
            return redirect()->route('viewAppeal',['id'=>$id])->withStatus(__('Failed to Assign'));
            // return view('system.appeal_management.appeal_applications.showAppeal',['staffs'=>$staffs,'application_id'=>$id])->withErrors('Failed to assign');
        } finally {
            DB::commit();
        }


    }




}
