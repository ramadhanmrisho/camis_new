<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppealApplication extends Model
{
    use HasFactory;
    protected $guarded =  ['id'];
    protected $table ="appeal_applications";


    protected $fillable =[
        'applicant_type',
        'letter_reference_number',
        'claim_review_decision_date',
        'receipt_date',
        'summary_of_decision_agreed',
        'reasons_for_appeal',
        'source',
        'stages',
        'status',
        'applicant_id',
        'appeal_number',
    ];


    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
    public function latestRecommendation()
    {
        return $this->hasOne(AppealRecommendation::class, 'appeal_application_id')->latestOfMany();
    }
}
