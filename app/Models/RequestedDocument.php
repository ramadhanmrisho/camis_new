<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestedDocument extends Model
{
    use HasFactory;


    public function appealApplication(){

        return  $this->hasOne(AppealApplication::class,'id');
}

    public function requester()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
