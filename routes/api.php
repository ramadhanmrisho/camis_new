<?php

use Illuminate\Http\Request;
use App\Http\Controllers\AppealManagement\RegistrationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('userToken',[RegistrationController::class, 'token'])->name('userToken');
Route::get('userDetailsValidation',[RegistrationController::class, 'userData'])->name('userDetailsValidation');
Route::get('userCompensationSummary',[RegistrationController::class, 'Compensation'])->name('userCompensationSummary');
Route::get('TestSMS',[RegistrationController::class, 'TestSMS'])->name('TestSMS');

Route::get('review/{review_number}', 'AppealManagement\AppealApplicationController@reviewCompensationSummary');
Route::get('verification/{reference_number_number}/{letter_date}', 'AppealManagement\RegistrationController@validateApplicantESB');
//Route::get('verification/{reference_number_number}/{letter_date}', 'AppealManagement\RegistrationController@validateApplicant');










