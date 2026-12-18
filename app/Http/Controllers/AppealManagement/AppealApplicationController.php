<?php

namespace App\Http\Controllers\AppealManagement;

use App\GovEsb\DataFormat;
use App\GovEsb\EsbHelper;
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
use App\Models\CopiedWorkflow;
use App\Models\OfficerAssignment;
use App\Models\ReqDocWorkflow;
use App\Models\RequestedDocument;
use App\Models\SelectedSubjectMatter;
use App\Models\SubjectMatter;
use App\Models\Workflow;
use App\Models\WorkFlowAssignment;
use App\Notifications\WorkflowNotification;
use App\Region;
use App\Role;
use App\Services\MacReviewSummaries;
use App\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Dompdf\Dompdf;
use Dompdf\Options;

class AppealApplicationController extends Controller
{


    public $ip,$port;

    public function __construct(){
        $this->ip = env('API_IP');
        $this->port = env('API_PORT');

    }
    /**
     * Display a listing of the tags
     *
     * @param \App\Models\AppealApplication  $model

     */


    public function index(AppealApplication  $model)
    {


        $title="New Appeal Applications";
        if (Auth::user()->role()->first()->name=='Minister'){

            $has_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('receiver_id',Auth::id())->first();
            if (!empty($has_task)){
                $task_id=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','new')->orwhere('category','panel')->orwhere('category','recommendation')->where('receiver_id',Auth::id())->first()->appeal_application_id;
                return view('system.appeal_management.appeal_applications.index',['newAppeals'=>$model->all()->where('status','on progress')->where('id',!empty($has_task)?$task_id:''),'title'=>$title]);
            }
            else{
                return view('system.appeal_management.appeal_applications.index',['newAppeals'=>$model->all()->where('status','received'),'title'=>$title]);
            }

        }
        else{
            $has_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','new')->where('receiver_id',Auth::id())->first();
            $has_doc_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','request_doc')->where('receiver_id',Auth::id())->first();
            $has_submitted_doc_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','submitted_doc')->where('receiver_id',Auth::id())->first();
            $has_panel_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','panel')->where('receiver_id',Auth::id())->first();
            if (!empty($has_task)){
                $task_id=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','new')->where('receiver_id',Auth::id())->first()->appeal_application_id;
            }
            if (!is_null($has_doc_task)){
                $doc_task_id=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','request_doc')->where('receiver_id',Auth::id())->first()->appeal_application_id;
                return view('system.appeal_management.appeal_applications.index',['newAppeals'=>$model->all()->where('status','on progress')->where('id',!empty($has_doc_task)?$doc_task_id:''),'title'=>$title]);
            }
            if (!empty($has_submitted_doc_task)){
                $submitted_doc_task_id=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','submitted_doc')->where('receiver_id',Auth::id())->first()->appeal_application_id;
                return view('system.appeal_management.appeal_applications.index',['newAppeals'=>$model->all()->where('status','on progress')->where('id',!empty($has_submitted_doc_task)?$submitted_doc_task_id:''),'title'=>$title]);

            }
            if (!empty($has_panel_task)){
                $panel_task_id=\App\Models\Workflow::where('status','active')->where('action','create')->where('category','panel')->where('receiver_id',Auth::id())->first()->appeal_application_id;
                return view('system.appeal_management.appeal_applications.index',['newAppeals'=>$model->all()->where('status','on progress')->where('id',!empty($has_panel_task)?$panel_task_id:''),'title'=>$title]);
            }
            return view('system.appeal_management.appeal_applications.index',['newAppeals'=>$model->all()->where('status','on progress')->where('id',!empty($has_task)?$task_id:''),'title'=>$title]);
        }


    }



    /**
     * Display a listing of the tags
     *
     * @param \App\Models\AppealApplication  $model

     */
    public function categoryIndex(AppealApplication  $model,$status)
    {
        if ($status === 'recommendation') {
            $work = Workflow::where('status', 'active')->where('action', 'create')->where('receiver_id', Auth::id());
            $appeals = $model->newQuery()->with(['applicant', 'latestRecommendation']);
            if (Auth::user()->role?->name === 'Minister' && !(clone $work)->exists()) {
                $appeals->where('status', 'received');
            } else {
                $appeals->where('status', 'on progress')
                    ->whereIn('id', $work->where('category', 'recommendation')->select('appeal_application_id'));
            }

            return view('system.appeal_management.appeal_applications.categoryIndex', [
                'newAppeals' => $appeals->get(),
                'title' => $this->generateTitle($status),
            ]);
        }


        if ($status=="copied"){
            $title=$this->generateTitle($status);
            $copied=\App\Models\CopiedWorkflow::where('status','active')->where('action','view')->where('receiver_id',Auth::id())->first();
            if (!empty($copied)){


                //$copied_id=\App\Models\CopiedWorkflow::where('status','active')->where('action','view')->where('receiver_id',Auth::id())->first()->appeal_application_id;

                $copied_ids=\App\Models\CopiedWorkflow::where('status','active')->where('action','view')->where('receiver_id',Auth::id())->get();
                $all_copied_task_id=[];
                foreach ($copied_ids as $id){

                    $all_copied_task_id[]=$id->appeal_application_id;
                }
                return view('system.appeal_management.appeal_applications.categoryIndex',['newAppeals'=>$model->all()->where('status','on progress')->whereIn('id',!empty($copied)?$all_copied_task_id:''),'title'=>$title]);
            }

            // return view('system.appeal_management.appeal_applications.categoryIndex',['newAppeals'=>$model->all()->where('id',!empty($copied)?$copied_id:''),'title'=>$title]);
        }



        $title=$this->generateTitle($status);
        if (Auth::user()->role()->first()->name=='Minister'){


            $has_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('receiver_id',Auth::id())->first();
            if (!empty($has_task)){

                $task_ids=\App\Models\Workflow::where('status','active')->where('action','create')->where('category',$status)->where('receiver_id',Auth::id())->get();
                $all_task_id=[];
                foreach ($task_ids as $id){

                    $all_task_id[]=$id->appeal_application_id;
                }
                return view('system.appeal_management.appeal_applications.categoryIndex',['newAppeals'=>$model->all()->where('status','on progress')->whereIn('id',!empty($has_task)?$all_task_id:''),'title'=>$title]);
            }

            else{
               // return view('system.appeal_management.appeal_applications.categoryIndex',['newAppeals'=>$model->all()->where('status','on progress')->where('id',!empty($has_task)?$task_id:''),'title'=>$title]);
                return view('system.appeal_management.appeal_applications.categoryIndex',['newAppeals'=>$model->all()->where('status','received'),'title'=>$title]);
            }
//            else{
//                return view('system.appeal_management.appeal_applications.categoryIndex',['newAppeals'=>$model->all()->where('status','on progress')->where('id',!empty($has_task)?$all_task_id:''),'title'=>$title]);
//            }

        }



        $has_task=\App\Models\Workflow::where('status','active')->where('action','create')->where('category',$status)->where('receiver_id',Auth::id())->first();


        if (!empty($has_task)){
            $task_ids=\App\Models\Workflow::where('status','active')->where('action','create')->where('category',$status)->where('receiver_id',Auth::id())->get();


            $all_task_id=[];
            foreach ($task_ids as $id){

                $all_task_id[]=$id->appeal_application_id;
            }

        }
        $title=$this->generateTitle($status);
        return view('system.appeal_management.appeal_applications.categoryIndex',['newAppeals'=>$model->all()->where('status','on progress')->whereIn('id',!empty($has_task)?$all_task_id:''),'title'=>$title]);

    }



    public function attendedIndex(AppealApplication  $model,$status)
    {

        $has_attended_task=\App\Models\Workflow::where('status','completed')->where('action','create')->where('receiver_id',Auth::id())->first();
        if (!empty($has_attended_task)){
            $task_id=\App\Models\Workflow::where('status','completed')->where('action','create')->where('receiver_id',Auth::id())->first()->appeal_application_id;
        }

        $title=$this->generateTitle($status);
        return view('system.appeal_management.appeal_applications.categoryIndex',['newAppeals'=>$model->all()->where('id',!empty($has_attended_task)?$task_id:''),'title'=>$title]);

    }

    public function completedAppealIndex(AppealApplication  $model,$status)
    {

        $title=$this->generateTitle($status);
        return view('system.appeal_management.appeal_applications.categoryIndex',['newAppeals'=>$model->all()->where('status','completed'),'title'=>$title]);
    }




    protected function generateTitle($status){
        if ($status=='new'){
            return 'New Appeal Applications';
        }
        if ($status=='recommendation'){
            return 'Appeal Requiring Recommendations';
        }
        if ($status=='panel'){
            return 'Appeal Requiring Panel/External Guidance';
        }
        if ($status=='decision_letter'){
            return 'Appeal Requiring Decision Letter';
        }
        if ($status=='request_doc'){
            return 'Requested Documents';
        }
        if ($status=='submitted_doc'){
            return 'Submitted Documents';
        }
        if ($status=='submitted_doc_by_wcf'){
            return 'Submitted Documents';
        }
        if ($status=='attended'){
            return 'Attended Appeal Applications';

        }  if ($status=='on progress'){
            return 'On progress Appeal Applications';
        }
        if ($status=='copied'){
            return 'Copied Appeal Applications';
        }
        if ($status=='completed'){
            return 'Completed Appeal Applications';
        }

    }


    /**
     * Display a listing of the tags
     *
     * @param \App\Models\AppealApplication  $model

     */
    public function onProgress(AppealApplication  $model)
    {

        return view('system.appeal_management.appeal_applications.onprogress',['newAppeals'=>$model->all()->where('status','on progress')]);

    }






    public function showAttended($id)
    {
        $officer_id=Role::where('name','Officer')->first()->id;
        $staffs=WorkFlowAssignment::where('workflow_id',2)->orWhere('workflow_id',3)->orderBy('workflow_id','asc')->get();
        $officers=User::all()->except(Auth::id())->where('status','Enabled')->where('role_id',$officer_id);
        $new_workflow=Workflow::where('appeal_application_id',$id)->where('category','new')->orderBy('created_at','asc')->get();
        $recommendation_workflow=Workflow::where('appeal_application_id',$id)->where('category','recommendation')->where('action','create')->orderBy('created_at','asc')->get();
        $panel_workflow_exists=Workflow::where('appeal_application_id',$id)->where('category','submitted_doc')->orWhere('category','panel')->where('action','create')->exists();
        if ($panel_workflow_exists){
            $panel_workflow=Workflow::where('appeal_application_id',$id)->where('category','submitted_doc')->orWhere('category','panel')->where('action','create')->orderBy('created_at','asc')->get();
        }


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

        return view('system.appeal_management.appeal_applications.showAttended',[
            'staffs'=>$staffs,
            'application_id'=>$id,
            'new_workflow'=>$new_workflow,
            'recommendation_workflow'=>$recommendation_workflow,
            'panel_workflow'=>($panel_workflow_exists)?$panel_workflow:'',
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request

     */


    // Minister Assignment
    public function store(Request $request, $id)
    {
        return $this->moveNewAppeal($request, $id, 'assign');
    }

    public function userLevelDown($user_id){
        $user_role_id=User::where('id',$user_id)->first()->role_id;
        $assigned_levels=WorkFlowAssignment::where('role_id',$user_role_id)->where('workflow_id','<',5)->first();
        return $assigned_levels->workflow_id;
    }



    public function wcc6($id)
    {
        $application_details = AppealApplication::findOrFail($id);
        $applicant=$application_details->applicant;
        $data = [
            'name'=>$applicant->first_name.'  '.$applicant->last_name,
            'address'=>$applicant->region_id.' - '.$applicant->district_id,
            'claim_number'=>$application_details->appeal_number,
            'reason'=>$application_details->reasons_for_appeal,
            'summary'=>$application_details->summary_of_decision_agreed,
            'date'=>date('d-m-Y',strtotime($application_details->created_at)),
        ];
        $pdf = new Dompdf(new Options(['chroot' => public_path()]));
        $pdf->setPaper('A4');
        $pdf->loadHtml(view('system.pdf.wc6_form', ['data' => $data])->render(), 'UTF-8');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="WCC-6.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function DownloadLetter($id)
    {
        $appeal = AppealApplication::findOrFail($id);
        abort_unless($appeal->stages === 'Decision Communicated', 404);

        $letter = ApplicationAttachment::decisionLetterFor($id)->firstOrFail();
        $filename = basename($letter->path);
        $disk = Storage::disk('public');
        $path = 'Attachments/' . $filename;
        abort_unless($disk->exists($path), 404);

        return $disk->download($path, $filename, ['Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store']);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id

     */


    public function show($id)
    {
        $appeal = AppealApplication::findOrFail($id);
        $staffs = Role::whereIn('id', WorkFlowAssignment::whereIn('workflow_id', [2, 3])->select('role_id'))
            ->whereIn('id', User::where('status', 'Enabled')->select('role_id'))->orderBy('name')->get();
        $officers = $this->enabledWorkflowUsers('Officer')->orderBy('first_name')->get();
        $workflow = Workflow::with(['sender.role', 'receiver'])->where('appeal_application_id', $id)
            ->where('category', 'new')->latest('id')->get();
        $activeStep = $workflow->first(fn ($step) => $step->status === 'active' && $step->action === 'create');
        $attachments = ApplicationAttachment::with('attachmentTypes')->where('application_id', $id)->get();
        $applicant=Applicant::where('id',$appeal->applicant_id)->first();
        $has_representative=ApplicantRepresentative::where('applicant_id',$appeal->applicant_id)->exists();
        if ($has_representative){
            $representative=ApplicantRepresentative::where('applicant_id',$appeal->applicant_id)->first();
        }

        $selected_subject_matters=SelectedSubjectMatter::where('application_id',$id)->where('created_by','applicant')->get();
        $selectedBenefitId = $selected_subject_matters->first()->benefit_type_id ?? null;
        $reviewDetails = $this->reviewCompensationSummary($appeal->review_number);

        return view('system.appeal_management.appeal_applications.showAppeal',[
            'staffs'=>$staffs,
            'application_id'=>$id,
            'workflow'=>$workflow,
            'has_assigned' => $activeStep->receiver_id ?? null,
            'last_id' => $activeStep->id ?? null,
            'can_start_workflow' => !$activeStep && $appeal->status === 'received' && $staffs->isNotEmpty(),
            'workflow_complete' => $appeal->status === 'completed',
            'officers'=>$officers,
            'attachments'=>$attachments,
            'selected_subject_matters'=>!is_null($selected_subject_matters)?$selected_subject_matters:'',
            'selected_benefit_name' => $selectedBenefitId ? BenefitType::whereKey($selectedBenefitId)->value('name') : null,
            'applicant'=>!is_null($applicant)?$applicant:'',
            'has_representative'=>$has_representative,
            'representative'=>($has_representative)?$representative:'',
            'review_general_information' => $reviewDetails['general_information'] ?? [],
            'incident_summary' => $reviewDetails['incident_summary'] ?? [],
            'compensation_summary' => $reviewDetails['compensation_summary'] ?? [],
            'review_decision_summary' => $reviewDetails['review_decision_summary'] ?? [],
            'review_summary_message' => $reviewDetails === null
                ? __('The Mac review summary is currently unavailable. Please try again.')
                : (empty($reviewDetails) ? __('No review summary was found for this appeal in Mac.') : null),
        ]);
    }


//    public function authenticationToken(){
//        $url = 'http://192.168.1.15:8000/v1/authenticate';
//        $data = ['name' => config('services.legacy_appeal.name'), 'shid' => config('services.legacy_appeal.shid'), 'password' => config('services.legacy_appeal.password')];
//        $ch = curl_init($url);
//        curl_setopt($ch, CURLOPT_POST, true);
//        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
//        curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
//        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//        $response = curl_exec($ch);
//        if (!$response) {
//            die('Error: "' . curl_error($ch) . '" - Code: ' . curl_errno($ch));
//        }
//        $returned_token = json_decode($response, true);
//        curl_close($ch);
//        return $returned_token['access_token'];
//    }


    public function authenticationToken(){

        try{
            $url = 'http://'.$this->ip.':'.$this->port.'/nhifapi/public/v1/authenticate';
            // $url = 'http://192.168.1.15:8000/v1/authenticate';
            $data = ['name' => config('services.legacy_appeal.name'), 'shid' => config('services.legacy_appeal.shid'), 'password' => config('services.legacy_appeal.password')];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

            $response = curl_exec($ch);


            if (!$response) {
                return redirect()->route('index')->withStatus(__('Failed to submit Application! Please Contact System support'));
                //die('Error: "' . curl_error($ch) . '" - Code: ' . curl_errno($ch));
            }
            $returned_token = json_decode($response, true);
            curl_close($ch);
            return $returned_token['access_token'];}
        catch (\Exception $err){
            logger($err);
        }
    }

    public function reviewCompensationSummary(?string $review_number): ?array
    {
        return app(MacReviewSummaries::class)->get($review_number);
    }


    public function reviewCompensationSummaryESB($review_number)
    {
        $privateKey = config("govesb.private-key");
        $esbPublicKey = config("govesb.esb-public-key");
        $clientId = config("govesb.client-id");
        $clientSecret = config("govesb.client-secret");
        $esbDomain = config("govesb.esb-domain");
        $reviewConnectionCode =  config("govesb.review_connection_code");

        $Payload = array("review_no" =>$review_number);

        $esbTokenResponse = EsbHelper::getEsbAccessToken($clientId, $clientSecret, $esbDomain . "/gw/govesb-uaa/oauth/token");
        if (!isset($esbTokenResponse["access_token"])) {
            //handle not getting token from GovESB
            throw new  \Exception("Could not get access token from GovESB");
        }

//         dump($esbDomain);
//        dump($esbTokenResponse);
        $esbAccessToken = $esbTokenResponse["access_token"];
        $esbResponse = EsbHelper::esbRequest($reviewConnectionCode, $esbAccessToken,
            $Payload, DataFormat::json, $privateKey, $esbDomain . "/engine/esb/request", $esbPublicKey);

        if (!$esbResponse) {
            //handle if esbResponse is null, most likely because you have failed to verify payload's signature, check inside implementation
            throw new \Exception("Could not verify GovESB payload signature");
        }

        if (!$esbResponse["success"]) {
            //handle if request is unsuccessful
            Log::info($esbResponse);
            return redirect()->route('appeal')->withErrors(__('Failed to Load Review Compensation Summary! Please Contact System support'));

            }else{
           // dump($esbResponse);
            //dump(1111);
            Log::info($esbResponse);
            $returned_values = $esbResponse;
            return $returned_values['esbBody']['message'];
            //return 'Review Loaded';
        }

    }

    /*  REVERSE FUNCTION*/
    public function reverse(Request $request, $id)
    {
        return $this->moveNewAppeal($request, $id, 'reverse');
    }

    public function reply(Request $request, $id)
    {
        return $this->moveNewAppeal($request, $id, 'reply');
    }

    public function assignToDSS(Request $request, $id)
    {
        return $this->moveNewAppeal($request, $id, 'forward');
    }

    public function assignToOfficer(Request $request, $id)
    {
        return $this->moveNewAppeal($request, $id, 'officer');
    }

    private function moveNewAppeal(Request $request, $id, string $action)
    {
        $sender = $request->user();
        $this->authorize('workflow-access');

        $requiredRole = match ($action) {
            'assign' => 'Minister',
            'forward' => 'Permanent Secretary',
            'officer' => 'DSS',
            default => null,
        };
        abort_if($requiredRole && !$sender->hasRole($requiredRole), 403);

        $messageField = match ($action) {
            'assign' => 'minute',
            'forward' => 'minute_to',
            'officer' => 'minute_to_officer',
            default => 'reply_message',
        };
        $rules = [
            $messageField => ['required', 'string', 'max:10000'],
            'deadline' => ['nullable', 'date'],
            'workflow_step_id' => ['nullable', 'integer'],
        ];
        if ($action === 'assign') {
            $rules['receiver_id'] = ['required', 'integer'];
        }
        if ($action === 'officer') {
            $rules['selection_mode'] = ['required', 'in:auto,manual'];
            $rules['receiver_id'] = ['nullable', 'required_if:selection_mode,manual', 'integer'];
        }

        $redirect = redirect()->route('viewAppeal', ['id' => $id]);
        try {
            $data = $request->validate($rules);
            $message = trim(html_entity_decode(strip_tags($data[$messageField]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if (trim(str_replace("\u{00A0}", ' ', $message)) === '') {
                throw ValidationException::withMessages([$messageField => __('Enter a workflow message.')]);
            }

            $receiver = DB::transaction(function () use ($id, $action, $data, $sender, $message) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $current = $this->activeNewWorkflow($id)->lockForUpdate()->first();
                if ($action === 'assign') {
                    if ($current || $appeal->status !== 'received') {
                        throw ValidationException::withMessages(['workflow' => __('This appeal has already been assigned.')]);
                    }
                } elseif (!$current || $appeal->status === 'completed'
                    || (isset($data['workflow_step_id']) && (int) $data['workflow_step_id'] !== (int) $current->id)) {
                    throw ValidationException::withMessages(['workflow' => __('This workflow step has changed. Review the current assignment and try again.')]);
                } else {
                    abort_unless((int) $current->receiver_id === (int) $sender->id, 403);
                    if ($current->reply !== ($action === 'reply' ? 'yes' : 'no')) {
                        throw ValidationException::withMessages(['workflow' => __('This action is unavailable for the current workflow step.')]);
                    }
                }

                $receiver = match ($action) {
                    'assign' => $this->initialWorkflowRecipient((int) $data['receiver_id']),
                    'forward' => $this->enabledWorkflowUsers('DSS')->orderBy('id')->first(),
                    'officer' => $this->selectWorkflowOfficer($data),
                    default => User::where('status', 'Enabled')->find($current->sender_id),
                };
                $level = $receiver ? $this->workflowLevelForRole($receiver->role_id) : null;
                if (!$level || (int) $receiver->id === (int) $sender->id) {
                    throw ValidationException::withMessages(['workflow' => __('No eligible recipient is available for this step.')]);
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
                $step->deadline = isset($data['deadline']) ? date('Y-m-d', strtotime($data['deadline'])) : null;
                $step->category = 'new';
                $step->action = 'create';
                $step->status = 'active';
                $step->reply = $action === 'reverse' ? 'yes' : 'no';
                $step->save();

                if ($action === 'assign') {
                    $appeal->status = 'on progress';
                    $appeal->save();

                    if ((int) $level === 3) {
                        $secretary = $this->enabledWorkflowUsers('Permanent Secretary')->orderBy('id')->first();
                        if ($secretary) {
                            $copy = new CopiedWorkflow();
                            $copy->forceFill($step->only(['minute', 'appeal_application_id', 'sender_id', 'deadline', 'category', 'status']));
                            $copy->receiver_id = $secretary->id;
                            $copy->workflow_level_id = 2;
                            $copy->action = 'view';
                            $copy->save();
                        }
                    }
                }

                if (in_array($action, ['forward', 'officer'], true) && $appeal->stages === 'Registered') {
                    $appeal->stages = 'Pending Hearing';
                    $appeal->save();
                }

                if ($action === 'officer') {
                    $assignment = new OfficerAssignment();
                    $assignment->appeal_application_id = $appeal->id;
                    $assignment->user_id = $receiver->id;
                    $assignment->status = 'active';
                    $assignment->count = 1;
                    $assignment->save();
                }

                return $receiver;
            }, 3);
        } catch (ValidationException $exception) {
            return $redirect->withInput()->withErrors($exception->errors(), 'workflow');
        } catch (QueryException $exception) {
            report($exception);
            return $redirect->withInput()->withErrors(['workflow' => __('The workflow could not be saved. Please try again.')], 'workflow');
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

        $message = match ($action) {
            'assign' => __('Appeal assigned successfully.'),
            'forward' => __('Appeal forwarded to DSS.'),
            'officer' => __('Appeal forwarded to the officer.'),
            'reverse' => __('Appeal returned to the previous sender.'),
            'reply' => __('Reply sent successfully.'),
        };

        return $redirect->with('workflow_success', $message);
    }

    private function activeNewWorkflow($id)
    {
        return Workflow::where('appeal_application_id', $id)
            ->where('category', 'new')->where('action', 'create')->where('status', 'active')->latest('id');
    }

    private function workflowLevelForRole($roleId)
    {
        return WorkFlowAssignment::where('role_id', $roleId)->where('workflow_id', '<', 5)
            ->orderBy('workflow_id')->value('workflow_id');
    }

    private function enabledWorkflowUsers(string $role)
    {
        return User::where('status', 'Enabled')->whereHas('role', fn ($query) => $query->where('name', $role));
    }

    private function initialWorkflowRecipient(int $roleId)
    {
        $eligible = WorkFlowAssignment::where('role_id', $roleId)->whereIn('workflow_id', [2, 3])->exists();
        return $eligible ? User::where('role_id', $roleId)->where('status', 'Enabled')->orderBy('id')->first() : null;
    }

    private function selectWorkflowOfficer(array $data)
    {
        $officers = $this->enabledWorkflowUsers('Officer');
        if ($data['selection_mode'] === 'manual') {
            return $officers->find($data['receiver_id']);
        }

        // Serialize rotation across appeals, including the first assignment.
        Role::where('name', 'Officer')->lockForUpdate()->first();
        $previous = OfficerAssignment::latest('id')->value('user_id');
        return (clone $officers)->where('id', '>', $previous ?? 0)->orderBy('id')->first()
            ?? $officers->orderBy('id')->first();
    }


    public function attend($id)
    {
        $this->authorize('workflow-access');
        abort_unless(auth()->user()->hasRole('Officer'), 403);
        $appeal = AppealApplication::findOrFail($id);
        $step = $this->activeNewWorkflow($id)->first();
        abort_unless($step && (int) $step->receiver_id === (int) auth()->id(), 403);

        $benefits = $this->applicantBenefits($id)->orderBy('name')->get(['id', 'name', 'selection_type']);
        $subjects = SubjectMatter::whereIn('benefit_type_id', $benefits->pluck('id'))
            ->orderBy('name')->get(['id', 'name', 'benefit_type_id'])->groupBy('benefit_type_id');

        return view('system.appeal_management.appeal_applications.attend_form', [
            'benefit_types' => $benefits,
            'subjects' => $subjects,
            'regions' => Region::where('status', 'Active')->orderBy('name')->get(),
            'appeal' => $appeal,
            'stepId' => $step->id,
        ]);
    }

    public function checklist(Request $request, $id)
    {
        $this->authorize('workflow-access');
        abort_unless($request->user()->hasRole('Officer'), 403);
        $request->merge(['subject_matter' => Arr::wrap($request->input('subject_matter'))]);
        $data = $request->validate([
            'workflow_step_id' => ['nullable', 'integer'],
            'physical_address' => ['required', 'string', 'max:1000'],
            'region_id' => ['required', 'integer', Rule::exists('regions', 'id')->where('status', 'Active')],
            'district_id' => ['required', 'integer'],
            'benefit_types' => ['required', 'integer'],
            'subject_matter' => ['required', 'array'],
            'subject_matter.*' => ['required', 'integer', 'distinct'],
            'attached_file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ]);

        if (!District::whereKey($data['district_id'])->where('region_id', $data['region_id'])->exists()) {
            return back()->withInput()->withErrors(['district_id' => __('Select a district in the chosen region.')]);
        }

        $benefit = $this->applicantBenefits($id)->find($data['benefit_types']);
        $subjectIds = $data['subject_matter'];
        if (!$benefit) {
            return back()->withInput()->withErrors(['benefit_types' => __('Select a benefit listed on this appeal.')]);
        }
        if (($benefit->selection_type !== 'Multiple Selection' && count($subjectIds) !== 1)
            || SubjectMatter::where('benefit_type_id', $benefit->id)->whereIn('id', $subjectIds)->count() !== count($subjectIds)) {
            return back()->withInput()->withErrors(['subject_matter' => __('Select valid subject matters for the chosen benefit.')]);
        }

        $file = $request->file('attached_file');
        $path = null;
        try {
            DB::transaction(function () use ($id, $request, $data, $benefit, $subjectIds, $file, &$path) {
                $appeal = AppealApplication::lockForUpdate()->findOrFail($id);
                $step = $this->activeNewWorkflow($id)->lockForUpdate()->first();
                if (!$step || $appeal->status === 'completed'
                    || (isset($data['workflow_step_id']) && (int) $data['workflow_step_id'] !== (int) $step->id)) {
                    throw ValidationException::withMessages(['workflow_step_id' => __('This workflow step has changed. Review the current assignment before continuing.')]);
                }
                abort_unless((int) $step->receiver_id === (int) $request->user()->id, 403);
                if (AppealChecklist::where('application_id', $id)->exists()) {
                    throw ValidationException::withMessages(['checklist' => __('This appeal already has a saved checklist.')]);
                }

                $checklist = new AppealChecklist();
                $checklist->application_id = $appeal->id;
                $checklist->region_id = $data['region_id'];
                $checklist->district_id = $data['district_id'];
                $checklist->physical_address = $data['physical_address'];
                $checklist->created_by = $request->user()->id;
                $checklist->save();

                foreach ($subjectIds as $subjectId) {
                    $subject = new SelectedSubjectMatter();
                    $subject->application_id = $appeal->id;
                    $subject->subject_matter_id = $subjectId;
                    $subject->benefit_type_id = $benefit->id;
                    $subject->created_by = 'officer';
                    $subject->save();
                }

                if ($file) {
                    $attachmentType = AttachmentType::where('scope', 'Internal')->where('status', 'Active')
                        ->where('name', 'WCC 6')->value('id');
                    if ($appeal->source !== 'physical' || !$attachmentType) {
                        throw ValidationException::withMessages(['attached_file' => __('WCC-6 upload is unavailable for this appeal.')]);
                    }

                    $path = $file->store('Attachments', 'public');
                    if (!$path) {
                        throw ValidationException::withMessages(['attached_file' => __('The WCC-6 attachment could not be saved.')]);
                    }

                    $attachment = new ApplicationAttachment();
                    $attachment->application_id = $appeal->id;
                    $attachment->attachment_type_id = $attachmentType;
                    $attachment->created_by = $request->user()->id;
                    $attachment->uploaded_by = 'staff';
                    $attachment->path = basename($path);
                    $attachment->save();
                }

                $step->status = 'completed';
                $step->save();
            });
        } catch (ValidationException $exception) {
            if (isset($exception->errors()['workflow_step_id'])) {
                return redirect()->route('viewAppeal', ['id' => $id])->withErrors($exception->errors(), 'workflow');
            }
            return back()->withInput()->withErrors($exception->errors());
        } catch (QueryException $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            report($exception);
            return back()->withInput()->withErrors(['checklist' => __('The checklist could not be saved. Please try again.')]);
        }

        return redirect()->route('DocRequestForm', ['id' => $id])
            ->with('checklist_success', __('Checklist saved successfully.'));
    }

    private function applicantBenefits($id)
    {
        return BenefitType::whereIn('id', SelectedSubjectMatter::where('application_id', $id)
            ->where('created_by', 'applicant')->select('benefit_type_id'));
    }


    public function docRequestForm($id)
    {
        $this->authorize('workflow-access');
        abort_unless(auth()->user()->hasRole('Officer'), 403);
        $appeal = AppealApplication::findOrFail($id);
        $openRequest = RequestedDocument::where('application_id', $id)->whereIn('status', ['pending', 'approved'])->latest('id')->first();
        $attachmentTypes = AttachmentType::where('scope', 'Internal')->where('status', 'Active')->orderBy('name')->get(['id', 'name']);

        return view('system.appeal_management.appeal_applications.DocumentRequestForm', compact('appeal', 'openRequest', 'attachmentTypes'));
    }


    /**
     * Display a listing of the tags
     *
     * @param \App\Models\AppealApplication  $model

     */
    public function overDue(AppealApplication  $model)
    {

        $model=DB::table('appeal_applications')
            ->join('workflows','workflows.appeal_application_id','=','appeal_applications.id')
            ->where('appeal_applications.status','on progress')
            ->where('workflows.status','active')
            ->where('workflows.action','create')
            ->whereDate('workflows.deadline', '<',Date('Y-m-d'))
            ->get();
        $officer_id=Role::where('name','Officer')->first()->id;
        $officers=User::all()->except(Auth::id())->where('status','Enabled')->where('role_id',$officer_id);
        //dd($model);
        return view('system.appeal_management.appeal_applications.overdues',['newAppeals'=>$model,'officers'=>$officers]);
    }

    //TASK RE ASSIGNMENT

    public function Reassignment(Request $request,$id){


        $validator = Validator::make($request->all(), [
            // file validation
            'message' => ['required'],
            'staff_name' => ['required'],
            'deadline' => ['required'],
        ]);

        if ($validator->fails())   //check all validations are fine, if not then redirect and show error messages
        {
            return back()->withInput()->withErrors($validator);
            // validation failed redirect back to form
        }



        DB::beginTransaction();
        try {

            $last_minute=Workflow::where('appeal_application_id',$id)->where('status','active')->where('action','create')->first();
            $minute_model = new Workflow();
            $minute_model->minute = ucfirst(strtolower(strip_tags($request->message)));
            $minute_model->appeal_application_id = $id;
            $minute_model->sender_id = Auth::id();
            $minute_model->receiver_id = $request->staff_name;
            $minute_model->workflow_level_id = $this->userLevelDown($request->staff_name);
            $minute_model->action = 'create';
            $minute_model->status = 'active';
            //$minute_model->reply = 'yes';
            $minute_model->category=$last_minute->category;
            /* Updating Last Minute*/
            $last_minute->status='reassigned';
            $last_minute->save();

            if ($minute_model->save()) {
                /*Email Notification*/

                $details = [
                    'sender_name' => User::where('id', Auth::id())->first()->first_name . ' ' . User::where('id', Auth::id())->first()->last_name,
                    'receiver_name' => User::where('id', $request->staff_name)->first()->first_name . ' ' . User::where('id', $request->staff_name)->first()->last_name,
                ];
                $receiver = User::where('id', $request->staff_name)->first();
                Notification::sendNow($receiver, new WorkflowNotification($details));
            }
            return redirect()->route('appeal')->withStatus(__('Task Reassigned Successfully!'));

        }
        catch (\Throwable $th){
            DB::rollBack();
            dd($th);
            return redirect()->route('viewAppeal',['id'=>$id])->withStatus(__('Failed to Assign'));
            // return view('system.appeal_management.appeal_applications.showAppeal',['staffs'=>$staffs,'application_id'=>$id])->withErrors('Failed to assign');
        } finally {
            DB::commit();
        }
    }



}
