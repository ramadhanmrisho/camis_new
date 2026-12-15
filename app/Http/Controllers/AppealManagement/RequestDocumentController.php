<?php

namespace App\Http\Controllers\AppealManagement;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\ApplicantRepresentative;
use App\Models\AttachmentType;
use App\Models\RequestedDocument;
use App\Models\Workflow;
use App\Notifications\DocumentRequestNotification;
use App\Notifications\SubmittedDocumentNotification;
use App\Role;
use App\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

use App\Models\AppealApplication;
use App\Models\AppealChecklist;
use App\Models\ApplicationAttachment;
use App\Models\BenefitType;
use App\Models\SelectedSubjectMatter;
use App\Msdgapi;
use App\Models\WorkFlowAssignment;
use App\Notifications\WorkflowNotification;
use App\Region;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class RequestDocumentController extends Controller
{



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
        $appeal = AppealApplication::findOrFail($id);
        $documentRequests = RequestedDocument::with('requester')->where('application_id', $id)->latest('id')->get();
        $officer_id = Role::where('name', 'Officer')->value('id');
        $staffs=User::all()->except(Auth::id())->where('status','Enabled');
        $officers=User::all()->except(Auth::id())->where('status','Enabled')->where('role_id',$officer_id);
        $workflow=Workflow::with(['sender.role', 'receiver'])->where('appeal_application_id', $id)->where('category', 'request_doc')->latest('id')->get();
        $attachments = ApplicationAttachment::with('attachmentTypes')->where('application_id', $id)->get();
        $uploadedFiles = $attachments->where('uploaded_by', 'wcf')->groupBy('attachment_type_id');
        $requestedFiles = collect();
        foreach ($documentRequests->where('status', 'uploaded') as $document) {
            $nextRequest = $documentRequests->where('attachment_type_id', $document->attachment_type_id)
                ->where('id', '>', $document->id)->sortBy('id')->first();
            $matching = $uploadedFiles->get($document->attachment_type_id, collect())->filter(
                fn ($file) => $file->created_at && $document->created_at && $file->created_at >= $document->created_at
                    && (!$nextRequest || $file->created_at < $nextRequest->created_at)
            );
            if ($matching->count() === 1) {
                $requestedFiles->put($document->id, $matching->first());
            }
        }
        $attachment_types=AttachmentType::all()->where('scope','Internal');
        $activeStep = $workflow->first(fn ($step) => $step->status === 'active' && $step->action === 'create');
        $pendingDecision = null;
        if ($appeal->status !== 'completed' && $activeStep && $activeStep->reply === 'no' && (int) $activeStep->receiver_id === (int) Auth::id()
            && auth()->user()->can('workflow-access') && auth()->user()->hasRole('DSS')) {
            $pendingDecision = $documentRequests->where('status', 'pending')
                ->where('created_by', $activeStep->sender_id)->sortBy('id')->first();
        }

        $has_representative=ApplicantRepresentative::where('applicant_id',$appeal->applicant_id)->exists();
        if ($has_representative){
            $representative=ApplicantRepresentative::where('applicant_id',$appeal->applicant_id)->first();
        }

        $applicant=Applicant::where('id',$appeal->applicant_id)->first();
        $appeal_checklist=AppealChecklist::where('application_id',$id)->first();
        $selected_subject_matters=SelectedSubjectMatter::where('application_id',$id)->where('created_by','officer')->get();
        $selected_benefit_type=$selected_subject_matters->first()->benefit_type_id ?? null;
        return view('system.appeal_management.appeal_applications.showRequestedDoc',[
            'staffs'=>$staffs,
            'application_id'=>$id,
            'workflow'=>$workflow,
            'has_assigned' => $activeStep->receiver_id ?? null,
            'last_id' => $activeStep->id ?? null,
            'documentRequests' => $documentRequests,
            'requestedFiles' => $requestedFiles,
            'pendingDecision' => $pendingDecision,
            'officers'=>$officers,
            'attachments'=>$attachments,
            'attachment_types'=>$attachment_types,
            'appeal_checklist'=>!is_null($appeal_checklist)?$appeal_checklist:'',
            'selected_subject_matters'=>!is_null($selected_subject_matters)?$selected_subject_matters:'',
            'selected_benefit_type'=>!is_null($selected_benefit_type)?$selected_benefit_type:'',
            'applicant'=>!is_null($applicant)?$applicant:'',
            'has_representative'=>$has_representative,
            'representative'=>($has_representative)?$representative:'',
        ]);
    }



    public function requestDoc(Request $request, $id)
    {
        $this->authorize('workflow-access');
        $sender = $request->user();
        abort_unless($sender->hasRole('Officer'), 403);

        // The document request modals also use this handler.
        $fromDocumentForm = $request->has('Document_name');
        $request->merge(['Document_name' => $request->input('Document_name', $request->input('attachment_type_id'))]);
        $data = $request->validate([
            'Document_name' => ['required', 'integer', Rule::exists('attachment_types', 'id')->where('scope', 'Internal')->where('status', 'Active')],
            'doc_description' => ['required', 'string', 'max:10000'],
        ]);
        $message = trim(html_entity_decode(strip_tags($data['doc_description']), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if (trim(str_replace("\u{00A0}", ' ', $message)) === '') {
            return back()->withInput()->withErrors(['doc_description' => __('Enter a message to DSS.')]);
        }

        try {
            $receiver = DB::transaction(function () use ($id, $data, $sender, $message) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                if ($appeal->status === 'completed' || !AppealChecklist::where('application_id', $appeal->id)->exists()) {
                    throw ValidationException::withMessages(['request' => __('This appeal is not ready for a document request.')]);
                }
                if (RequestedDocument::where('application_id', $appeal->id)->whereIn('status', ['pending', 'approved'])->exists()) {
                    throw ValidationException::withMessages(['request' => __('This appeal already has an open document request.')]);
                }

                $current = Workflow::where('appeal_application_id', $appeal->id)
                    ->where('category', 'request_doc')->where('action', 'create')->where('status', 'active')
                    ->latest('id')->lockForUpdate()->first();
                if ($current && (int) $current->receiver_id !== (int) $sender->id) {
                    throw ValidationException::withMessages(['request' => __('The current document request is assigned to another staff member.')]);
                }

                $receiver = User::whereHas('role', fn ($query) => $query->where('name', 'DSS'))
                    ->where('status', 'Enabled')->orderBy('id')->first();
                $level = $receiver ? WorkFlowAssignment::where('role_id', $receiver->role_id)
                    ->where('workflow_id', '>', 4)->orderBy('workflow_id')->value('workflow_id') : null;
                if (!$level) {
                    throw ValidationException::withMessages(['request' => __('No DSS recipient is available for document requests.')]);
                }

                $attachment = AttachmentType::where('scope', 'Internal')->where('status', 'Active')->find($data['Document_name']);
                if (!$attachment) {
                    throw ValidationException::withMessages(['Document_name' => __('Select an active document type.')]);
                }

                if ($current) {
                    $current->status = 'completed';
                    $current->save();
                }

                $step = new Workflow();
                $step->appeal_application_id = $appeal->id;
                $step->sender_id = $sender->id;
                $step->receiver_id = $receiver->id;
                $step->workflow_level_id = $level;
                $step->minute = $message;
                $step->action = 'create';
                $step->status = 'active';
                $step->reply = 'no';
                $step->category = 'request_doc';
                $step->save();

                $document = new RequestedDocument();
                $document->application_id = $appeal->id;
                $document->document_name = $attachment->name;
                $document->attachment_type_id = $attachment->id;
                $document->status = 'pending';
                $document->created_by = $sender->id;
                $document->save();

                return $receiver;
            }, 3);
        } catch (ValidationException $exception) {
            return back()->withInput()->withErrors($exception->errors());
        } catch (QueryException $exception) {
            report($exception);
            return back()->withInput()->withErrors(['request' => __('The document request could not be saved. Please try again.')]);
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

        $success = __('Document request sent to DSS.');
        return $fromDocumentForm
            ? redirect()->route('DocRequestForm', ['id' => $id])->with('document_request_success', $success)
            : redirect()->route('appeal')->withStatus($success);
    }


    /**
     * Display a listing of the tags
     *
     * @param \App\Models\RequestedDocument  $model

     */
    public function WCFIndex(RequestedDocument  $model)
    {

        $title="Requested Documents";

        $attachment_types=AttachmentType::all()->where('scope','Internal');
        return view('system.appeal_management.appeal_applications.WCFIndex',['newAppeals'=>$model->all()->where('status','approved'),'attachment_types'=>$attachment_types,'title'=>$title]);

    }

    //CATEGORY INDEX

    /**
     * Display a listing of the tags
     *
     * @param \App\Models\RequestedDocument  $model

     */
    public function categoryIndexWCF(RequestedDocument  $model,$title)
    {
        if($title=="requested_doc"){
            $status="approved";
            $title="Requested Documents";

        }
        if($title=="submitted_doc"){
            $status="uploaded";
            $title="Submitted Documents";
        }

        $attachment_types=AttachmentType::all()->where('scope','Internal');
        return view('system.appeal_management.appeal_applications.WCFIndex',['newAppeals'=>$model->all()->where('status',$status),'attachment_types'=>$attachment_types,"title"=>$title]);
    }



    /**
     * Display a listing of the tags
     *
     * @param \App\Models\AppealApplication  $model

     */
    public function appealDecisionIndex(AppealApplication  $model)
    {

        $title="Completed Appeal Applications";
        return view('system.appeal_management.appeal_applications.WCFIndex',['newAppeals'=>$model->all()->where('status','completed')->where('stages','Decision Communicated'),'title'=>$title]);
    }




    public function uploadDocForm($id)
    {
        $this->authorize('wcf-access');
        $appeal = AppealApplication::findOrFail($id);
        $document = $this->approvedDocumentRequests($id)->first();

        return view('system.appeal_management.appeal_applications.uploadDocForm', [
            'document' => $document,
            'id' => $appeal->id,
        ]);
    }

    public function uploadRequestedDoc(Request $request, $id)
    {
        $this->authorize('wcf-access');
        $data = $request->validate([
            'requested_document_id' => ['required', 'integer'],
            'Document_Name' => ['required', 'integer'],
            'attached_file' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $sender = $request->user();
        $path = null;
        try {
            $receiver = DB::transaction(function () use ($id, $data, $request, $sender, &$path) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $document = $this->approvedDocumentRequests($id)->lockForUpdate()->first();
                if (!$document || (int) $document->id !== (int) $data['requested_document_id']) {
                    throw ValidationException::withMessages(['Document_Name' => __('This document request is no longer awaiting upload.')]);
                }
                if ((int) $data['Document_Name'] !== (int) $document->attachment_type_id) {
                    throw ValidationException::withMessages(['Document_Name' => __('Select the document type approved for this request.')]);
                }

                $receiver = User::where('status', 'Enabled')->find($document->created_by);
                $level = $receiver ? WorkFlowAssignment::where('role_id', $receiver->role_id)
                    ->where('workflow_id', '<', 5)->orderBy('workflow_id')->value('workflow_id') : null;
                if (!$level) {
                    throw ValidationException::withMessages(['Document_Name' => __('The requesting officer is unavailable to receive this document.')]);
                }

                $path = $request->file('attached_file')->store('Attachments', 'public');
                if (!$path) {
                    throw ValidationException::withMessages(['attached_file' => __('The PDF could not be stored. Please try again.')]);
                }

                $attachment = new ApplicationAttachment();
                $attachment->application_id = $appeal->id;
                $attachment->attachment_type_id = $document->attachment_type_id;
                $attachment->path = basename($path);
                $attachment->created_by = $sender->id;
                $attachment->uploaded_by = 'wcf';
                $attachment->save();

                $step = new Workflow();
                $step->minute = __('WCF uploaded the requested document: :document', ['document' => $document->document_name]);
                $step->appeal_application_id = $appeal->id;
                $step->sender_id = $sender->id;
                $step->receiver_id = $receiver->id;
                $step->workflow_level_id = $level;
                $step->action = 'create';
                $step->status = 'active';
                $step->category = 'submitted_doc_by_wcf';
                $step->save();

                $document->status = 'uploaded';
                $document->save();

                return $receiver;
            });
        } catch (ValidationException $exception) {
            return back()->withInput()->withErrors($exception->errors());
        } catch (QueryException $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            report($exception);
            return back()->withInput()->withErrors(['attached_file' => __('The upload could not be saved. Please try again.')]);
        }

        app()->terminating(function () use ($sender, $receiver) {
            try {
                Notification::sendNow($receiver, new SubmittedDocumentNotification([
                    'sender_name' => $sender->first_name . ' ' . $sender->last_name,
                    'receiver_name' => $receiver->first_name . ' ' . $receiver->last_name,
                ]));
            } catch (\Throwable $exception) {
                report($exception);
            }
        });

        return redirect()->route('WCFIndex')->with('document_upload_success', __('Document uploaded and returned to the requesting officer.'));
    }

    private function approvedDocumentRequests($id)
    {
        return RequestedDocument::where('application_id', $id)->where('status', 'approved')->oldest('id');
    }



    /*  REVERSE FUNCTION FOR REQUEST DOC*/
    public function reverseDoc(Request $request,$id){

        DB::beginTransaction();
        try {

            $last_minute=Workflow::where('appeal_application_id',$id)->where('status','active')->where('category','request_doc')->where('action','create')->orderByDesc('created_at')->first();
            $minute_model = new Workflow();
            $minute_model->minute = ucfirst(strtolower(strip_tags($request->reply_message)));
            $minute_model->appeal_application_id = $id;
            $minute_model->sender_id = Auth::id();
            $minute_model->receiver_id = $last_minute->sender_id;
            $minute_model->workflow_level_id = $this->userLevelDown($last_minute->sender_id);
            $minute_model->action = 'create';
            $minute_model->status = 'active';
            $minute_model->reply = 'yes';
            $minute_model->category = 'request_doc';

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

            return redirect()->route('showRequestedDoc',['id'=>$id])->withStatus(__('Failed! Please Contact System Admin'));
            // return view('system.appeal_management.appeal_applications.showAppeal',['staffs'=>$staffs,'application_id'=>$id])->withErrors('Failed to assign');


        } finally {
            DB::commit();
        }


    }


    /* REPLY FUNCTION FOR DOC*/
    public function replyDoc(Request $request,$id){
        DB::beginTransaction();
        try {
            $last_minute=Workflow::where('appeal_application_id',$id)->where('status','active')->where('category','request_doc')->where('action','create')->orderByDesc('created_at')->first();

            $minute_model = new Workflow();
            $minute_model->minute = ucfirst(strtolower(strip_tags($request->reply_message)));
            $minute_model->appeal_application_id = $id;
            $minute_model->sender_id = Auth::id();
            $minute_model->receiver_id = $last_minute->sender_id;
            $minute_model->workflow_level_id = $this->userLevelUp($last_minute->sender_id);
            $minute_model->action = 'create';
            $minute_model->status = 'active';
            $minute_model->category ='request_doc';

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

            return redirect()->route('showRequestedDoc',['id'=>$id])->withStatus(__('Failed to submit! Please Contact System Admin'));
            // return view('system.appeal_management.appeal_applications.showAppeal',['staffs'=>$staffs,'application_id'=>$id])->withErrors('Failed to assign');


        } finally {
            DB::commit();
        }


    }



    /* REVERSE FUNCTION FOR PANEL*/
    public function reversePanel(Request $request,$id){

        DB::beginTransaction();
        try {
            $last_minute=Workflow::where('appeal_application_id',$id)->where('status','active')->where('category','panel')->where('action','create')->orderByDesc('created_at')->first();
            $minute_model = new Workflow();
            $minute_model->minute = ucfirst(strtolower(strip_tags($request->reply_message)));
            $minute_model->appeal_application_id = $id;
            $minute_model->sender_id = Auth::id();
            $minute_model->receiver_id = $last_minute->sender_id;
            $minute_model->workflow_level_id = $this->userLevelDown($last_minute->sender_id);
            $minute_model->action = 'create';
            $minute_model->status = 'active';
            $minute_model->reply = 'yes';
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

            return redirect()->route('appeal')->withStatus(__('Failed! Please Contact System Admin'));
            // return view('system.appeal_management.appeal_applications.showAppeal',['staffs'=>$staffs,'application_id'=>$id])->withErrors('Failed to assign');

        } finally {
            DB::commit();
        }


    }

    /* REPLY FUNCTION FOR PANEL*/
    public function replyPanel(Request $request,$id){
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
            return redirect()->route('appeal')->withStatus(__('Failed to submit! Please Contact System Support'));
            // return view('system.appeal_management.appeal_applications.showAppeal',['staffs'=>$staffs,'application_id'=>$id])->withErrors('Failed to assign');


        } finally {
            DB::commit();
        }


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


    /* FUNCTION TO DECLINE */

    public function rejectDocRequest(Request $request, $id)
    {
        return $this->decideDocumentRequest($request, $id, false);
    }

    public function approveDocRequest(Request $request, $id)
    {
        return $this->decideDocumentRequest($request, $id, true);
    }

    private function decideDocumentRequest(Request $request, $id, bool $approve)
    {
        $sender = $request->user();
        $this->authorize('workflow-access');
        abort_unless($sender->hasRole('DSS'), 403);

        $redirect = redirect()->route('showRequestedDoc', ['id' => $id]);
        try {
            $rules = ['requested_document_id' => [$approve ? 'required' : 'nullable', 'integer']];
            if (!$approve) {
                $rules['rejection_reason'] = ['required', 'string', 'max:10000'];
            }
            $data = $request->validate($rules);
            $reason = $approve ? null : trim(html_entity_decode(strip_tags($data['rejection_reason']), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if (!$approve && trim(str_replace("\u{00A0}", ' ', $reason)) === '') {
                throw ValidationException::withMessages(['rejection_reason' => __('Enter a reason for rejecting the request.')]);
            }

            $receiver = DB::transaction(function () use ($id, $data, $sender, $approve, $reason) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $step = Workflow::where('appeal_application_id', $id)->where('category', 'request_doc')
                    ->where('status', 'active')->where('action', 'create')->latest('id')->lockForUpdate()->first();

                if (!$step || $appeal->status === 'completed') {
                    throw ValidationException::withMessages(['request' => __('This request is no longer awaiting a decision.')]);
                }
                abort_unless((int) $step->receiver_id === (int) $sender->id, 403);

                $document = RequestedDocument::where('application_id', $id)->where('status', 'pending')
                    ->where('created_by', $step->sender_id)->oldest('id')->lockForUpdate()->first();
                if (!$document || $step->reply !== 'no'
                    || (isset($data['requested_document_id']) && (int) $data['requested_document_id'] !== (int) $document->id)) {
                    throw ValidationException::withMessages(['request' => __('This request is no longer awaiting a decision.')]);
                }

                if ($approve) {
                    $receiver = User::whereHas('role', fn ($query) => $query->where('name', 'Wcf Officer'))
                        ->where('status', 'Enabled')->orderBy('id')->first();
                    if (!$receiver) {
                        throw ValidationException::withMessages(['request' => __('No enabled WCF officer is available to receive the request.')]);
                    }
                } else {
                    $receiver = User::where('status', 'Enabled')->find($document->created_by);
                    $level = $receiver ? WorkFlowAssignment::where('role_id', $receiver->role_id)
                        ->where('workflow_id', '<', 5)->orderBy('workflow_id')->value('workflow_id') : null;
                    if (!$level) {
                        throw ValidationException::withMessages(['request' => __('The requesting officer is unavailable to receive the rejection.')]);
                    }

                    $return = new Workflow();
                    $return->appeal_application_id = $appeal->id;
                    $return->sender_id = $sender->id;
                    $return->receiver_id = $receiver->id;
                    $return->workflow_level_id = $level;
                    $return->minute = $reason;
                    $return->action = 'create';
                    $return->status = 'active';
                    $return->category = 'request_doc';
                    $return->save();
                }

                $document->status = $approve ? 'approved' : 'rejected';
                $document->save();
                $step->status = 'completed';
                $step->save();

                return $receiver;
            }, 3);
        } catch (ValidationException $exception) {
            return $redirect->withInput()->withErrors($exception->errors(), 'documentDecision');
        } catch (QueryException $exception) {
            report($exception);
            return $redirect->withInput()->withErrors(['request' => __('The decision could not be saved. Please try again.')], 'documentDecision');
        }

        app()->terminating(function () use ($sender, $receiver, $approve) {
            $details = [
                'sender_name' => $sender->first_name . ' ' . $sender->last_name,
                'receiver_name' => $receiver->first_name . ' ' . $receiver->last_name,
            ];
            try {
                Notification::sendNow($receiver, $approve ? new DocumentRequestNotification($details) : new WorkflowNotification($details));
            } catch (\Throwable $exception) {
                report($exception);
            }
            if ($approve && $receiver->phone_number) {
                try {
                    Msdgapi::sendSMS($receiver->phone_number, 'Dear Officer, you have a new document request. Please log in to the system.');
                } catch (\Throwable $exception) {
                    report($exception);
                }
            }
        });

        return $redirect->with('document_decision_success', $approve
            ? __('Document request approved and sent to WCF.')
            : __('Document request rejected and returned to the officer.'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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
