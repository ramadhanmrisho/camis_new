<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectMatter extends Model
{
    use HasFactory;
    protected $fillable = ['id','name','name_swa','benefit_type_id','status','created_by'];

    public function benefit_type()
    {
        return $this->belongsTo(BenefitType::class,'benefit_type_id','id');
    }
}
