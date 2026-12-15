<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DGMail extends Model
{
    use HasFactory;

    protected $table="dg_mail";

    protected $fillable = [
        'id','mail', 'status'
    ];

}
