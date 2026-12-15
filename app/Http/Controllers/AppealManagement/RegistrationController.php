<?php

namespace App\Http\Controllers\AppealManagement;

use App\GovEsb\DataFormat;
use App\GovEsb\EsbHelper;
use App\Http\Controllers\Controller;
use App\Models\ApplicantRepresentative;
use App\Models\AttachmentType;
use App\Msdgapi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use App\Models\BenefitType;
use App\Models\SubjectMatter;
use App\Models\SelectedSubjectMatter;
use App\Models\ClaimsReviewDetail;
use App\Models\Applicant;
use App\Models\AppealApplication;
use App\Models\ApplicationAttachment;
use App\Region;
use App\District;
use Illuminate\Notifications\Facades;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

use App\Notifications\ApplicationNotification;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use mysql_xdevapi\Exception;


class RegistrationController extends Controller
{

   public $ip,$port;

    public function __construct(){
        $this->ip = env('API_IP');
        $this->port = env('API_PORT');

}


    public function apply()
    {

        $benefit_types=BenefitType::all()->where('status','Active');
        $regions=Region::all()->where('status','Active');
        return  view('system.appeal_management.registration.landing',['benefit_types'=>$benefit_types,'regions'=>$regions]);
    }

    public function application(?string $lang = null)
    {
        if ($lang !== null) {
            app()->setLocale($lang === 'en' ? 'en' : 'swa');
        }

        return view('system.appeal_management.registration.application', [
            'benefit_types' => BenefitType::where('status', 'Active')->get(),
            'regions' => Region::where('status', 'Active')->get(),
            'attachment_types' => AttachmentType::where('scope', 'External')->where('status', 'Active')->get(),
        ]);
    }

    public function follow_up()
    {
        $benefit_types=BenefitType::all()->where('status','Active');
        $regions=Region::all()->where('status','Active');
        return  view('system.appeal_management.registration.follow_up',['benefit_types'=>$benefit_types,'regions'=>$regions]);
    }


    public function getSubjects($id)
    {
       // $subjects = SubjectMatter::where("benefit_type_id",$id)->pluck("name_swa","name","id");
        $subjects = SubjectMatter::where("benefit_type_id",$id)->get();
        return json_encode($subjects);
    }


    public function getSelections($id)
    {
        $benefits_selections= BenefitType::where("id",$id)->first()->selection_type;
        return json_encode($benefits_selections);
    }

    public function getDistricts($id)
    {
        $districts = District::where("region_id",$id)->pluck("name","id");
        return json_encode($districts);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request

     */

    // ONLINE APPLICATION
    public function store(Request $request)
    {
        app()->setLocale($request->query('lang') === 'en' ? 'en' : 'swa');

        return $this->registerAppeal($request, 'online');
    }

    private function registerAppeal(Request $request, string $source)
    {
        $isRepresentative = $request->input('applicant_type') === 'On Behalf Of Appellant';
        $request->merge(['subject_matter' => Arr::wrap($request->input('subject_matter'))]);

        $regionField = $isRepresentative ? 'rep_region_id' : 'applicant_region_id';
        $districtField = $isRepresentative ? 'rep_district_id' : 'district_id';
        $rules = [
            'applicant_type' => ['required', Rule::in(['Appellant', 'On Behalf Of Appellant'])],
            'letter_reference_number' => ['required', 'string', 'max:255'],
            'claim_review_decision_date' => ['required', 'date'],
            'receipt_date' => ['required', 'date'],
            'summary_of_decision_agreed' => ['required', 'string'],
            'reasons_for_appeal' => ['required', 'string'],
            'benefit_types' => ['required', 'integer'],
            'subject_matter' => ['required', 'array'],
            'subject_matter.*' => ['required', 'integer', 'distinct'],
            $regionField => ['required', 'integer'],
            $districtField => ['required', 'integer'],
            'attached_file' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'Document_Name' => ['nullable', 'required_with:attached_file', 'integer',
                Rule::exists('attachment_types', 'id')->where('scope', 'External')->where('status', 'Active')],
        ];

        if ($source === 'online') {
            $rules['policy'] = ['accepted'];
            $rules['attached_file'][] = 'required_with:Document_Name';
        }

        $rules += $isRepresentative ? [
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'rep_last_name' => ['required', 'string', 'max:255'],
            'rep_phone_number' => ['required', 'phone:TZ'],
            'rep_email' => ['nullable', 'email', 'max:255'],
            'rep_physical_address' => ['required', 'string', 'max:255'],
            'rep_postal_address' => ['nullable', 'string', 'max:255'],
        ] : [
            'phone_number' => ['required', 'phone:TZ'],
            'applicant_email' => ['nullable', 'email', 'max:255'],
            'physical_address' => ['required', 'string', 'max:255'],
            'postal_address' => ['nullable', 'string', 'max:255'],
        ];

        $data = $request->validate($rules);
        $region = Region::where('status', 'Active')->find($data[$regionField]);
        if (!$region) {
            throw ValidationException::withMessages([$regionField => __('Select an active region.')]);
        }
        $district = District::where('region_id', $region->id)->find($data[$districtField]);
        if (!$district) {
            throw ValidationException::withMessages([$districtField => __('Select a district in the chosen region.')]);
        }

        $benefit = BenefitType::where('status', 'Active')->find($data['benefit_types']);
        if (!$benefit) {
            throw ValidationException::withMessages(['benefit_types' => __('Select an active benefit type.')]);
        }
        $subjects = $data['subject_matter'];
        $matchingSubjects = SubjectMatter::where('benefit_type_id', $benefit->id)->whereIn('id', $subjects)->count();
        if ($matchingSubjects !== count($subjects) || ($benefit->selection_type !== 'Multiple Selection' && count($subjects) !== 1)) {
            throw ValidationException::withMessages(['subject_matter' => __('Select valid subject matters for the chosen benefit.')]);
        }

        $letterDate = date('Y-m-d', strtotime($data['claim_review_decision_date']));
        $verified = $this->validateApplicant($data['letter_reference_number'], $letterDate);
        if ($verified === 'Invalid') {
            throw ValidationException::withMessages(['letter_reference_number' => __('application_form.invalid_review_letter')]);
        }
        if (!is_array($verified) || empty($verified['firstname']) || empty($verified['lastname'])
            || !is_string($verified['review_no'] ?? null) || !preg_match('~^[^/]+/[^/]+/[^/]+/[^/]+$~', $verified['review_no'])) {
            throw ValidationException::withMessages(['application' => __('Applicant verification is currently unavailable. Please try again.')]);
        }

        $path = null;
        $lock = Cache::lock('appeal-registration:' . hash('sha256', strtoupper($verified['review_no'])), 60);
        try {
            $lock->block(5);
            [$appeal, $recipient] = DB::transaction(function () use (
                $request, $data, $verified, $letterDate, $region, $district, $benefit, $subjects, $isRepresentative, $source, &$path
            ) {
                $applicant = Applicant::create([
                    'first_name' => $verified['firstname'],
                    'middle_name' => $verified['middlename'] ?? null,
                    'last_name' => $verified['lastname'],
                    'phone_number' => $isRepresentative ? ($verified['phone'] ?? '') : $data['phone_number'],
                    'email' => $isRepresentative ? ($verified['email'] ?? null) : ($data['applicant_email'] ?? null),
                    'region_id' => $isRepresentative ? ($verified['region_name'] ?? '') : $region->name,
                    'district_id' => $isRepresentative ? ($verified['district_name'] ?? '') : $district->name,
                    'physical_address' => $isRepresentative ? ($verified['physical_address'] ?? '') : $data['physical_address'],
                    'postal_address' => $isRepresentative ? ($verified['postal_address'] ?? null) : ($data['postal_address'] ?? null),
                ]);

                $recipient = $applicant;
                if ($isRepresentative) {
                    $recipient = ApplicantRepresentative::create([
                        'applicant_id' => $applicant->id,
                        'first_name' => $data['first_name'],
                        'middle_name' => $data['middle_name'] ?? null,
                        'last_name' => $data['rep_last_name'],
                        'phone_number' => $data['rep_phone_number'],
                        'email' => $data['rep_email'] ?? null,
                        'region_id' => $region->id,
                        'district_id' => $district->id,
                        'physical_address' => $data['rep_physical_address'],
                        'postal_address' => $data['rep_postal_address'] ?? null,
                    ]);
                }

                $appeal = new AppealApplication([
                    'applicant_type' => $data['applicant_type'],
                    'letter_reference_number' => $data['letter_reference_number'],
                    'claim_review_decision_date' => $letterDate,
                    'receipt_date' => date('Y-m-d', strtotime($data['receipt_date'])),
                    'summary_of_decision_agreed' => $data['summary_of_decision_agreed'],
                    'reasons_for_appeal' => $data['reasons_for_appeal'],
                    'source' => $source,
                    'stages' => 'Registered',
                    'status' => 'received',
                    'applicant_id' => $applicant->id,
                    'appeal_number' => $this->generateAppealNumber($verified['review_no']),
                ]);
                $appeal->review_number = $verified['review_no'];
                $appeal->save();

                foreach ($subjects as $subject) {
                    $selection = new SelectedSubjectMatter();
                    $selection->application_id = $appeal->id;
                    $selection->subject_matter_id = $subject;
                    $selection->benefit_type_id = $benefit->id;
                    $selection->created_by = 'applicant';
                    $selection->save();
                }

                if ($request->hasFile('attached_file')) {
                    $path = $request->file('attached_file')->store('Attachments', 'public');
                    if (!$path) {
                        throw new \RuntimeException('Failed to store the appeal attachment.');
                    }

                    $attachment = new ApplicationAttachment();
                    $attachment->application_id = $appeal->id;
                    $attachment->attachment_type_id = $data['Document_Name'];
                    $attachment->uploaded_by = 'client';
                    $attachment->path = basename($path);
                    $attachment->save();
                }

                return [$appeal, $recipient];
            });
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            report($exception);
            throw ValidationException::withMessages(['application' => __('Failed to submit the appeal. Please try again.')]);
        } finally {
            try {
                $lock->release();
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        app()->terminating(function () use ($appeal, $recipient) {
            if ($recipient->email) {
                try {
                    $this->send_Mail($appeal->appeal_number, $recipient);
                } catch (\Throwable $exception) {
                    report($exception);
                }
            }

            try {
                Msdgapi::sendSMS($recipient->phone_number, 'Ndugu Mwajiliwa Ombi lako limepokelewa na linaendelea kushughulikiwa. Namba yako ya Rufaa Ni ' . $appeal->appeal_number);
            } catch (\Throwable $exception) {
                report($exception);
            }
        });

        if ($source === 'physical') {
            return redirect()->route('registry_index')->with('registered_appeal_number', $appeal->appeal_number);
        }

        $destination = route('locale', ['lang' => $request->query('lang') === 'en' ? 'en' : 'swa']);
        $request->session()->flash('appeal_receipt', [
            'number' => $appeal->appeal_number,
            'wcc6_url' => route('wcc6_applicant', ['id' => $appeal->id]),
        ]);

        return $request->expectsJson()
            ? response()->json(['redirect' => $destination], 201)
            : redirect()->to($destination);
    }


    public function store1(Request $request)
    {
        if($request->ajax()){
            $ref_no="OAC/2020/2334";

            //VALIDATE REF NO and Letter Date through API
            $returned_message=$this->validateApplicant($request->letter_reference_number,$request->letter_date);



            if ($returned_message === null) {
                return response()->json([
                    'success' => false,
                    'response' => 'Applicant verification is currently unavailable. Please try again.',
                ], 503);
            }

            if ($returned_message=="Invalid") {
                return ['success' => false, 'response' =>"valid"];
            }
            else
            {
                $response = 'InValid';
                return ['success' => true, 'response' => $response];
            }

        }



    }


    //PHYSICAL APPLICATION
    public function create()
    {
        return view('system.appeal_management.registration.registry_form', [
            'benefit_types' => BenefitType::where('status', 'Active')->get(),
            'regions' => Region::where('status', 'Active')->orderBy('name')->get(),
            'attachment_types' => AttachmentType::where('scope', 'External')->where('status', 'Active')->get(),
        ]);
    }


    public function savePhysicalApplication(Request $request)
    {
        $this->authorize('registry');
        $request->merge([
            'applicant_region_id' => $request->input('applicant_region_id', $request->input('app_region_id')),
            'applicant_email' => $request->input('applicant_email', $request->input('email')),
            'first_name' => $request->input('first_name', $request->input('rep_first_name')),
            'middle_name' => $request->input('middle_name', $request->input('rep_middle_name')),
            'rep_region_id' => $request->input('rep_region_id', $request->input('region_id')),
            'rep_district_id' => $request->input('rep_district_id', $request->input('district_id')),
        ]);

        return $this->registerAppeal($request, 'physical');
    }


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
                return redirect()->route('apply')->withErrors(__('Failed to submit Application! Please Contact System support'));
                //die('Error: "' . curl_error($ch) . '" - Code: ' . curl_errno($ch));
            }
            $returned_token = json_decode($response, true);
            curl_close($ch);
            return $returned_token['access_token'];}
        catch (\Exception $err){
            logger($err);
        }
    }


    /* TESTING FUNCTION FOR API*/
    public function token(){

       dd($this->authenticationToken());
    }

    /* TESTING FUNCTION FOR API*/
    public function TestSMS()
    {
        return Msdgapi::sendSMS('255689853638', 'Huu ni ujumbe wa majaribio kutoka CAMIS.');
    }

    public function userData(){
        $reference_number="ODS/301063157/431/40";
        $letter_date="2022-05-16";
        dd($this->validateApplicant($reference_number,$letter_date));
    }

    public function Compensation(){
        $review_number="REV/ODS/572/1";
        dd($this->reviewCompensationSummary($review_number));

    }

    public function validateApplicant($reference_number, $letter_date)
    {
        try {
            $response = Http::acceptJson()
                ->withOptions(['connect_timeout' => 3])
                ->timeout(10)
                ->post(rtrim(config('services.mac.url'), '/') . '/verify_applicant', [
                    'letter_reference' => $reference_number,
                    'letter_date' => $letter_date,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('Could not connect to Mac applicant verification.');
            return null;
        }

        $status = $response->json('statusCode');
        $applicant = $response->json('message');

        if ($status === 400 || $status === 404) {
            return 'Invalid';
        }

        if ($response->successful() && $status === 200 && is_array($applicant) && !empty($applicant['review_no'])) {
            return $applicant;
        }

        Log::warning('Unexpected Mac applicant verification response.', [
            'http_status' => $response->status(),
            'api_status' => $status,
        ]);

        return null;
    }


    public function validateApplicant_old($reference_number,$letter_date){
        $url = 'http://'.$this->ip.':'.$this->port.'/nhifapi/public/v1/claim_appeal/applicant_verification';
       // $url = 'http://192.168.1.15:8000/v1/claim_appeal/applicant_verification';
        $authorization = $this->authenticationToken();

                $user_details = array("letter_reference" =>$reference_number,"letter_date"=>$letter_date);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$user_details);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: multipart/form-data', "Authorization: Bearer $authorization"));
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $response = curl_exec($ch);


        if (!$response) {
           // dd("yes is here");
            return back()->withInput()->withErrors('Failed to submit Application! Please Contact System support');
           // return redirect()->route('apply')->withErrors(__('Failed to submit Application! Please Contact System support'));
            //die('Error: "' . curl_error($ch) . '" - Code: ' . curl_errno($ch
        }

       $returned_values = json_decode($response, true);
       //return $returned_values;
       return $returned_values['message'];
    }

    public function validateApplicantESB($reference_number,$letter_date)
    {
        $privateKey = config("govesb.private-key");
        $esbPublicKey = config("govesb.esb-public-key");
        $clientId = config("govesb.client-id");
        $clientSecret = config("govesb.client-secret");
        $esbDomain = config("govesb.esb-domain");

        $verificationConnectionCode =  config("govesb.verification_connection_code");

        $nidaPayload = array("letter_reference" =>$reference_number,"letter_date"=>$letter_date);

        $esbTokenResponse = EsbHelper::getEsbAccessToken($clientId, $clientSecret, $esbDomain . "/gw/govesb-uaa/oauth/token");
        if (!isset($esbTokenResponse["access_token"])) {
            //handle not getting token from GovESB
            throw new  \Exception("Could not get access token from GovESB");
        }


        $esbAccessToken = $esbTokenResponse["access_token"];
        $esbResponse = EsbHelper::esbRequest($verificationConnectionCode, $esbAccessToken,
            $nidaPayload, DataFormat::json, $privateKey, $esbDomain . "/engine/esb/request", $esbPublicKey);

        if (!$esbResponse) {
            //handle if esbResponse is null, most likely because you have failed to verify payload's signature, check inside implementation
            throw new \Exception("Could not verify GovESB payload signature");
        }

        if (!$esbResponse["success"]) {
            //handle if request is unsuccessful
            Log::info($esbResponse);
            //dd($esbResponse);
            return "Invalid";
            //return redirect()->route('appeal')->withErrors(__('Failed to Load Review Compensation Summary! Please Contact System support'));

        }else{
           // dd($esbResponse);
            Log::info($esbResponse);
            return $esbResponse;
        }

    }


    //API FOR REVIEW COMPENSATION SUMMARY

    public function reviewCompensationSummary_old($review_number){


        $url = 'http://'.$this->ip.':'.$this->port.'/nhifapi/public/v1/claim_appeal/review_summaries';

        $authorization = $this->authenticationToken();

       //$review_no = "Rev/OAC/1419/15";
        $review_no = array("review_no" =>$review_number);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$review_no);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: multipart/form-data', "Authorization: Bearer $authorization"));
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $response = curl_exec($ch);
        curl_close($ch);
        $returned_values = json_decode($response, true);

        return $returned_values['message'];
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
            Log::info($esbResponse);

            return $esbResponse;
        }

    }











//APPEAL NUMBER GENERATION
    protected function generateAppealNumber($review_number)
    {

        [, $incidentType, $claimNumber, $reviewNumber] = explode('/', $review_number);
        $prefix = "Appeal/{$incidentType}/{$claimNumber}/{$reviewNumber}/";
        $serial = 0;

        foreach (AppealApplication::where('review_number', $review_number)->pluck('appeal_number') as $number) {
            if (str_starts_with($number, $prefix)) {
                $serial = max($serial, (int) substr($number, strlen($prefix)));
            }
        }

        return $prefix . str_pad((string) ($serial + 1), 2, '0', STR_PAD_LEFT);
    }

    public function send_Mail($reference,$applicant_model){
        $data = [
            'reference'=>$reference,
            'phone'=>$applicant_model->phone_number,
            'name'=>$applicant_model->first_name.' '.$applicant_model->last_name,
        ];


        Notification::route('mail', $applicant_model->email)
            ->notify(new ApplicationNotification($data));

        return redirect()->route('login')->withStatus(__('Application Submitted Successfully'));

    }





    /**
     * Display a listing of the Appeal
     *
     * @param \App\Models\AppealApplication  $model

     */
    public function index(AppealApplication  $model)
    {

        return view('system.appeal_management.registration.index',['newAppeals'=>$model->all()->where('status','received')->where('source','physical')->sortByDesc('created_at')]);
    }


    /**
     * Display a listing of the Appeal
     *
     * @param \App\Models\AppealApplication  $model

     */
    public function physicalIndex(AppealApplication  $model)
    {

        return view('system.appeal_management.registration.physical_index',['newAppeals'=>$model->all()->sortByDesc('created_at')->where('source','physical')]);
    }

    /**
     * Display a listing of the Appeal
     *
     * @param \App\Models\AppealApplication  $model

     */
    public function onlineIndex(AppealApplication  $model)
    {

        return view('system.appeal_management.registration.online_index',['newAppeals'=>$model->all()->sortByDesc('created_at')->where('source','online')]);
    }



}
