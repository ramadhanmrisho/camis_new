<?php

namespace App\Http\Controllers;

use App\Msdgapi;

use App\Models\AppealApplication;
use App\Models\ApplicantRepresentative;
use App\Models\ApplicationAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class FunctionsController extends Controller
{

    public function testsms(){
        return self::sendsms('0735998384','Ombi linashughulikiwa');
    }

    public static function sendsms($phone_number, $sms)
    {
        return Msdgapi::sendSMS($phone_number, $sms);
    }





    public function appeal_followup(Request $request)
    {
        $data = $request->validate([
            'phone_number' => ['required', 'string', 'max:30'],
            'appeal_number' => ['required', 'string', 'max:255'],
            'captcha' => ['required', 'string', 'max:32', 'captcha'],
        ]);

        $phone = $this->followupPhone($data['phone_number']);
        $appeals = AppealApplication::with('applicant')->where('appeal_number', $data['appeal_number'])->get();
        $appeal = $phone ? $appeals->first(function (AppealApplication $appeal) use ($phone) {
            if (!$appeal->applicant) {
                return false;
            }
            if ($this->followupPhone($appeal->applicant->phone_number) === $phone) {
                return true;
            }
            return $appeal->applicant_type === 'On Behalf Of Appellant'
                && ApplicantRepresentative::where('applicant_id', $appeal->applicant_id)->pluck('phone_number')
                    ->contains(fn ($number) => $this->followupPhone($number) === $phone);
        }) : null;

        if (!$appeal) {
            return response()->json(['success' => false]);
        }

        $decision = $appeal->stages === 'Decision Communicated'
            ? ApplicationAttachment::decisionLetterFor($appeal->id)->first()
            : null;
        $decisionUrl = $decision && Storage::disk('public')->exists('Attachments/' . basename($decision->path))
            ? URL::temporarySignedRoute('DownloadLetter', now()->addMinutes(15), ['id' => $appeal->id])
            : null;

        return response()->json([
            'success' => true,
            'response' => $appeal->stages,
            'id' => $appeal->id,
            'name' => trim($appeal->applicant->first_name . ' ' . $appeal->applicant->last_name),
            'wcc6_url' => route('wcc6_applicant', ['id' => $appeal->id]),
            'decision_url' => $decisionUrl,
        ])->header('Cache-Control', 'private, no-store');
    }

    private function followupPhone(?string $phone): ?string
    {
        $number = preg_replace('/[\s().-]/', '', $phone ?? '');
        if (!preg_match('/^(?:(?:\+|00)?255|0)?([0-9]{9})$/D', $number, $matches)) {
            return null;
        }

        return $matches[1];
    }
}
