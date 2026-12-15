<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppealManagement\RegistrationController;
use App\Http\Controllers\FunctionsController;
use App\Http\Controllers\CaptchaValidationController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::get('/', function () {
  return redirect('apply');
});
Auth::routes(['register' => false]);
//Auth::routes();

/*email verification routes*/
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/home');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
/*End email verification routes*/

/*Route::get('appeal_followup/{appeal_number}/{phone_number}',[
    'as' => 'appeal_followup',
    'uses' =>'FunctionsController@appeal_followup'])->name('appeal_followup');*/

/******************************************************************************
 * Tuweke routes zetu hapa kati
 */

//--------------------Begin User Management---------------------------------
Route::group(['middleware' => 'auth'], function () {
    Route::resource('user', 'UserController', [
        //'except' => ['show'],
        // 'middleware'=>['permission:user-management'],
    ]);

    Route::get('profile', ['as' => 'profile.edit', 'uses' => 'ProfileController@edit']);
    Route::put('profile', ['as' => 'profile.update', 'uses' => 'ProfileController@update']);
    Route::put('profile/password', ['as' => 'profile.password', 'uses' => 'ProfileController@password']);

    Route::resource('role', 'RoleController');
    Route::resource('department', 'DepartmentController');
    Route::resource('attachments', 'AttachmentTypesController');
    Route::resource('benefit_types', 'BenefitTypeController');
    Route::resource('subject_matter', 'SubjectMatterController');
    Route::resource('wcf_dg_mail', 'WCFDGMailController');
    Route::resource('regions', 'RegionController');
    Route::resource('districts', 'DistrictController');

    Route::post('assign_permission',['as' => 'assign_permission', 'uses' =>'PermissionController@assign_permission']);

    Route::get('permission/{id}', [
        'middleware' => 'auth',
        'as' => 'permission',
        'uses' => 'PermissionController@setting_permission'
    ]);

    Route::resource('workflow', 'WorkflowController');
    Route::post('assign_workflow',['as' => 'assign_workflow', 'uses' =>'WorkflowController@assign_workflow']);
    Route::get('workflow_assignment/{id}', [
        'middleware' => 'auth',
        'as' => 'workflow_assignment',
        'uses' => 'WorkflowController@setting_assignment'
    ]);

    Route::get('testmail', [
        //'middleware' => 'permission',
        'as' => 'testmail',
        'uses' => 'ItemController@testmail',
    ]);

    Route::get('wc6', [
        'middleware' => 'auth',
        'as' => 'wc6',
        'uses' => 'ItemController@wc6'
    ]);

    Route::get('testsms', [
        //'middleware' => 'permission',
        'as' => 'testsms',
        'uses' => 'FunctionsController@testsms',
    ]);


});


Route::get('wcc6_applicant/{id}', [
    'as' => 'wcc6_applicant',
    'uses' => 'AppealManagement\AppealApplicationController@wcc6'
]);


Route::get('DownloadLetter/{id}', [
    'as' => 'DownloadLetter',
    'uses' => 'AppealManagement\AppealApplicationController@DownloadLetter',
    'middleware' => 'signed'
]);


Route::post('captcha-validation', [CaptchaValidationController::class, 'capthcaFormValidate']);
Route::get('reload-captcha', [CaptchaValidationController::class, 'reloadCaptcha']);

// -----------------End User Management------------------





 /*-----------Begin Appeal  Management-----------*/
Route::get('apply', [RegistrationController::class, 'apply'])->name('apply');

Route::get('/apply/{lang}',function ($lang){
App::setLocale($lang);
return view('system.appeal_management.registration.landing');
}
)->name('locale');

Route::get('/application_form/{lang}', [RegistrationController::class, 'application'])->name('localizeApplicationForm');


Route::get('/followup_form/{lang}',function ($lang){
    App::setLocale($lang);

    return  view('system.appeal_management.registration.follow_up');

})->name('localizeFollowupForm');





Route::get('application', [RegistrationController::class, 'application'])->name('application');
Route::get('follow_up', [RegistrationController::class, 'follow_up'])->name('follow_up');
Route::get('manual_registration', [RegistrationController::class, 'create'])->name('manual_registration');
Route::get('getsubjects/{id}',[RegistrationController::class, 'getSubjects']);
Route::get('getselections/{id}',[RegistrationController::class, 'getSelections']);
Route::get('getdistricts/{id}',[RegistrationController::class, 'getDistricts']);
Route::post('appeal_followup',[FunctionsController::class, 'appeal_followup'])->name('appeal_followup');

Route::post('physicalApplication',[RegistrationController::class, 'savePhysicalApplication'])->name('physicalApplication');
Route::post('registration',[RegistrationController::class, 'store'])->name('registration');
Route::post('registration1',[RegistrationController::class, 'store1'])->name('registration1');

Route::get('appeal', ['middleware' => 'auth', 'as' => 'appeal', 'uses' => 'AppealManagement\AppealApplicationController@index']);
Route::get('appealIndex/{status}', ['middleware' => 'auth', 'as' => 'appealIndex', 'uses' => 'AppealManagement\AppealApplicationController@categoryIndex']);
Route::get('onprogress', ['middleware' => 'auth', 'as' => 'onprogress', 'uses' => 'AppealManagement\AppealApplicationController@onProgress']);
Route::get('overdue', ['middleware' => 'auth', 'as' => 'overdue', 'uses' => 'AppealManagement\AppealApplicationController@overDue']);
Route::get('attendedAppealIndex/{status}', ['middleware' => 'auth', 'as' => 'attendedAppealIndex', 'uses' => 'AppealManagement\AppealApplicationController@attendedIndex']);
Route::get('completedAppealIndex/{status}', ['middleware' => 'auth', 'as' => 'completedAppealIndex', 'uses' => 'AppealManagement\AppealApplicationController@completedAppealIndex']);
Route::get('viewAppeal/{id}', ['middleware' => 'auth', 'as' => 'viewAppeal', 'uses' => 'AppealManagement\AppealApplicationController@show']);
Route::post('minister_assignment/{id}', ['middleware' => 'auth', 'as' => 'minister_assignment', 'uses' => 'AppealManagement\AppealApplicationController@store']);
Route::get('registry_index', ['middleware' => 'auth', 'as' => 'registry_index', 'uses' => 'AppealManagement\RegistrationController@index']);
Route::get('physical_index', ['middleware' => 'auth', 'as' => 'physical_index', 'uses' => 'AppealManagement\RegistrationController@physicalIndex']);
Route::get('online_index', ['middleware' => 'auth', 'as' => 'online_index', 'uses' => 'AppealManagement\RegistrationController@onlineIndex']);
Route::get('wcc6/{id}', ['middleware' => 'auth', 'as' => 'wcc6', 'uses' => 'AppealManagement\AppealApplicationController@wcc6']);
Route::post('reverse/{id}', ['middleware' => 'auth', 'as' => 'reverse', 'uses' => 'AppealManagement\AppealApplicationController@reverse']);
Route::post('reply/{id}', ['middleware' => 'auth', 'as' => 'reply', 'uses' => 'AppealManagement\AppealApplicationController@reply']);
Route::post('assignToDSS/{id}', ['middleware' => 'auth', 'as' => 'assignToDSS', 'uses' => 'AppealManagement\AppealApplicationController@assignToDSS']);
Route::post('assignToOfficer/{id}', ['middleware' => 'auth', 'as' => 'assignToOfficer', 'uses' => 'AppealManagement\AppealApplicationController@assignToOfficer']);
Route::get('attend/{id}', ['middleware' => 'auth', 'as' => 'attend', 'uses' => 'AppealManagement\AppealApplicationController@attend']);
Route::post('checklist/{id}', ['middleware' => 'auth', 'as' => 'checklist', 'uses' => 'AppealManagement\AppealApplicationController@checklist']);
Route::get('DocRequestForm/{id}', ['middleware' => 'auth', 'as' => 'DocRequestForm', 'uses' => 'AppealManagement\AppealApplicationController@docRequestForm']);
Route::get('showRequestedDoc/{id}', ['middleware' => 'auth', 'as' => 'showRequestedDoc', 'uses' => 'AppealManagement\RequestDocumentController@show']);
Route::post('RequestDoc/{id}', ['middleware' => 'auth', 'as' => 'RequestDoc', 'uses' => 'AppealManagement\RequestDocumentController@requestDoc']);
Route::post('reverse_requestDoc/{id}', ['middleware' => 'auth', 'as' => 'reverse_requestDoc', 'uses' => 'AppealManagement\RequestDocumentController@reverseDoc']);
Route::post('reply_requestDoc/{id}', ['middleware' => 'auth', 'as' => 'reply_requestDoc', 'uses' => 'AppealManagement\RequestDocumentController@replyDoc']);

Route::post('reply_panel/{id}', ['middleware' => 'auth', 'as' => 'reply_panel', 'uses' => 'AppealManagement\RequestDocumentController@replyPanel']);
Route::post('reverse_panel/{id}', ['middleware' => 'auth', 'as' => 'reverse_panel', 'uses' => 'AppealManagement\RequestDocumentController@reversePanel']);

Route::post('reverseRecommendation/{id}', ['middleware' => 'auth', 'as' => 'reverseRecommendation', 'uses' => 'AppealManagement\AppealRecommendationController@reverseRecommend']);
Route::post('replyRecommendation/{id}', ['middleware' => 'auth', 'as' => 'replyRecommendation', 'uses' => 'AppealManagement\AppealRecommendationController@replyRecommend']);

Route::post('decline_request_doc/{id}', ['middleware' => 'auth', 'as' => 'decline_request_doc', 'uses' => 'AppealManagement\RequestDocumentController@rejectDocRequest']);
Route::post('approve_request_doc/{id}', ['middleware' => 'auth', 'as' => 'approve_request_doc', 'uses' => 'AppealManagement\RequestDocumentController@approveDocRequest']);
Route::get('WCFIndex', ['middleware' => 'auth', 'as' => 'WCFIndex', 'uses' => 'AppealManagement\RequestDocumentController@WCFIndex']);
Route::get('categoryIndexWCF/{title}', ['middleware' => 'auth', 'as' => 'categoryIndexWCF', 'uses' => 'AppealManagement\RequestDocumentController@categoryIndexWCF']);
Route::get('appealDecisionIndex', ['middleware' => 'auth', 'as' => 'appealDecisionIndex', 'uses' => 'AppealManagement\RequestDocumentController@appealDecisionIndex']);
Route::get('uploadDocForm/{id}', ['middleware' => 'auth', 'as' => 'uploadDocForm', 'uses' => 'AppealManagement\RequestDocumentController@uploadDocForm']);

Route::post('uploadRequestedDoc/{id}', ['middleware' => 'auth', 'as' => 'uploadRequestedDoc', 'uses' => 'AppealManagement\RequestDocumentController@uploadRequestedDoc']);
Route::get('showSubmittedDoc/{id}', ['middleware' => 'auth', 'as' => 'showSubmittedDoc', 'uses' => 'AppealManagement\SubmittedDocumentController@show']);

Route::get('officerDecision/{id}', ['middleware' => 'auth', 'as' => 'officerDecision', 'uses' => 'AppealManagement\SubmittedDocumentController@officerDecision']);

Route::post('summary/{id}', ['middleware' => 'auth', 'as' => 'summary', 'uses' => 'AppealManagement\SubmittedDocumentController@addSummary']);
Route::post('update_summary/{id}', ['middleware' => 'auth', 'as' => 'update_summary', 'uses' => 'AppealManagement\SubmittedDocumentController@updateSummary']);

Route::post('recommend_to_ps/{id}', ['middleware' => 'auth', 'as' => 'recommend_to_ps', 'uses' => 'AppealManagement\SubmittedDocumentController@recommendToPS']);
Route::post('recommend_to_minister/{id}', ['middleware' => 'auth', 'as' => 'recommend_to_minister', 'uses' => 'AppealManagement\SubmittedDocumentController@recommendToMinister']);
Route::post('ministerApproval/{id}', ['middleware' => 'auth', 'as' => 'ministerApproval', 'uses' => 'AppealManagement\SubmittedDocumentController@ministerApproval']);
Route::post('declinePanel/{id}', ['middleware' => 'auth', 'as' => 'declinePanel', 'uses' => 'AppealManagement\SubmittedDocumentController@declinePanel']);


Route::get('showRecommendation/{id}', ['middleware' => 'auth', 'as' => 'showRecommendation', 'uses' => 'AppealManagement\AppealRecommendationController@show']);
Route::get('showRecommendation/{id}/review-summary', ['middleware' => 'auth', 'as' => 'recommendation.reviewSummary', 'uses' => 'AppealManagement\AppealRecommendationController@reviewSummary']);
Route::get('showAppealDecision/{id}', ['middleware' => 'auth', 'as' => 'showAppealDecision', 'uses' => 'AppealManagement\SubmittedDocumentController@showDecision']);

Route::get('showAttended/{id}', ['middleware' => 'auth', 'as' => 'showAttended', 'uses' => 'AppealManagement\AppealApplicationController@showAttended']);

Route::get('implement_decision/{id}', ['middleware' => 'auth', 'as' => 'implement_decision', 'uses' => 'AppealManagement\SubmittedDocumentController@implementDecisionForm']);
Route::post('submit_recommendations/{id}', ['middleware' => 'auth', 'as' => 'submit_recommendations', 'uses' => 'AppealManagement\AppealRecommendationController@submitRecommendations']);


Route::post('update_recommendation/{id}', ['middleware' => 'auth', 'as' => 'update_recommendation', 'uses' => 'AppealManagement\AppealRecommendationController@updateRecommendation']);
Route::post('recommendation_to_ps/{id}', ['middleware' => 'auth', 'as' => 'recommendation_to_ps', 'uses' => 'AppealManagement\AppealRecommendationController@recommendationToPS']);
Route::post('recommendation_to_minister/{id}', ['middleware' => 'auth', 'as' => 'recommendation_to_minister', 'uses' => 'AppealManagement\AppealRecommendationController@recommendationToMinister']);
Route::get('approveRecommendation/{id}', ['middleware' => 'auth', 'as' => 'approveRecommendation', 'uses' => 'AppealManagement\AppealRecommendationController@approveRecommendation']);
Route::get('showDecisionLetter/{id}', ['middleware' => 'auth', 'as' => 'showDecisionLetter', 'uses' => 'AppealManagement\AppealRecommendationController@showDecisionLetter']);
Route::get('decisionLetterForm/{id}', ['middleware' => 'auth', 'as' => 'decisionLetterForm', 'uses' => 'AppealManagement\AppealRecommendationController@decisionLetterForm']);
Route::post('uploadDecisionLetter/{id}', ['middleware' => 'auth', 'as' => 'uploadDecisionLetter', 'uses' => 'AppealManagement\AppealRecommendationController@uploadDecisionLetter']);

Route::post('reassign/{id}', ['middleware' => 'auth', 'as' => 'reassign', 'uses' => 'AppealManagement\AppealApplicationController@Reassignment']);


/*-----------End APPEAL MANAGEMENT-----------*/

/*****************************************************************************
 *
 */

Route::get('home', 'HomeController@index')->name('home');
Route::get('home/appeals/{stage}', 'HomeController@appeals')->name('dashboard.appeals');
Route::get('dashboard', 'HomeController@index')->name('home.dashboard');



//Route::get('pricing', 'ExamplePagesController@pricing')->name('page.pricing');
//Route::get('lock', 'ExamplePagesController@lock')->name('page.lock');
//Route::get('error', ['as' => 'page.error', 'uses' => 'ExamplePagesController@error']);

//Route::group(['middleware' => 'auth'], function () {
//    Route::resource('category', 'CategoryController', ['except' => ['show']]);
//    Route::resource('tag', 'TagController', ['except' => ['show']]);
//    Route::resource('item', 'ItemController', ['except' => ['show']]);
   // Route::resource('role', 'RoleController', ['except' => ['show', 'destroy', 'create']]);
    //Route::resource('user', 'UserController', ['except' => ['show']]);

//    Route::get('rtl-support', ['as' => 'page.rtl-support', 'uses' => 'ExamplePagesController@rtlSupport']);
//    Route::get('timeline', ['as' => 'page.timeline', 'uses' => 'ExamplePagesController@timeline']);
//    Route::get('widgets', ['as' => 'page.widgets', 'uses' => 'ExamplePagesController@widgets']);
//    Route::get('charts', ['as' => 'page.charts', 'uses' => 'ExamplePagesController@charts']);
//    Route::get('calendar', ['as' => 'page.calendar', 'uses' => 'ExamplePagesController@calendar']);
//
//    Route::get('buttons', ['as' => 'page.buttons', 'uses' => 'ComponentPagesController@buttons']);
//    Route::get('grid-system', ['as' => 'page.grid', 'uses' => 'ComponentPagesController@grid']);
//    Route::get('panels', ['as' => 'page.panels', 'uses' => 'ComponentPagesController@panels']);
//    Route::get('sweet-alert', ['as' => 'page.sweet-alert', 'uses' => 'ComponentPagesController@sweetAlert']);
//    Route::get('notifications', ['as' => 'page.notifications', 'uses' => 'ComponentPagesController@notifications']);
//    Route::get('icons', ['as' => 'page.icons', 'uses' => 'ComponentPagesController@icons']);
//    Route::get('typography', ['as' => 'page.typography', 'uses' => 'ComponentPagesController@typography']);
//
//    Route::get('regular-tables', ['as' => 'page.regular_tables', 'uses' => 'TablePagesController@regularTables']);
//    Route::get('extended-tables', ['as' => 'page.extended_tables', 'uses' => 'TablePagesController@extendedTables']);
//    Route::get('datatable-tables', ['as' => 'page.datatable_tables', 'uses' => 'TablePagesController@datatableTables']);
//
//    Route::get('regular-form', ['as' => 'page.regular_forms', 'uses' => 'FormPagesController@regularForms']);
//    Route::get('extended-form', ['as' => 'page.extended_forms', 'uses' => 'FormPagesController@extendedForms']);
//    Route::get('validation-form', ['as' => 'page.validation_forms', 'uses' => 'FormPagesController@validationForms']);
//    Route::get('wizard-form', ['as' => 'page.wizard_forms', 'uses' => 'FormPagesController@wizardForms']);
//
//    Route::get('google-maps', ['as' => 'page.google_maps', 'uses' => 'MapPagesController@googleMaps']);
//    Route::get('fullscreen-maps', ['as' => 'page.fullscreen_maps', 'uses' => 'MapPagesController@fullscreenMaps']);
//    Route::get('vector-maps', ['as' => 'page.vector_maps', 'uses' => 'MapPagesController@vectorMaps']);
//  });

//Route::get('testmail', [
//    //'middleware' => 'permission',
//    'as' => 'testmail',
//    'uses' => 'ItemController@testmail',
//]);

