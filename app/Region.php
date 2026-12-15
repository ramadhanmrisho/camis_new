<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
     use HasFactory;
     protected $table   =  "regions";
     protected $guarded =  ['id'];
    protected $fillable = [
        'name', 'status','user_id'
    ];
	  /*public static $rules = [
	   "name" => "required |min:3|max:15",
	   "status" => "required"
	  ];*/


}
