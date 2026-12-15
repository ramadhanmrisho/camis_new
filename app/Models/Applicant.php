<?php

namespace App\Models;

use App\Region;
use App\District;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use HasFactory;
    protected $guarded =  ['id'];


    public function region(){
        return  $this->hasOne(Region::class,'id');
    }

    public function district(){
        return  $this->hasOne(District::class,'id');
    }
}
