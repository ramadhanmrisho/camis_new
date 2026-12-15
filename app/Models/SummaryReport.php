<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SummaryReport extends Model
{
    use HasFactory;
    protected $table="summary_report";

    public function application(){
        return  $this->hasOne(AppealApplication::class,'id');
    }
}
