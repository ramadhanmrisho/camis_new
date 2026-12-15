<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelectedSubjectMatter extends Model
{
    use HasFactory;




    public function benefitType(){
        return  $this->hasOne(BenefitType::class,'id');
    }
}
