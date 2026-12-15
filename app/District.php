<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
      use HasFactory;
    protected $table   =  "districts";
     protected $guarded =  ['id'];
     
	  /*public static $rules = [
	   "name" => "required |min:3|max:15",
	   "status" => "required",
	   "region_id" => "required"
	  ];*/
    protected $fillable = [
        'name', 'status','user_id','region_id'
    ];
	   public function region() {
        return $this->belongsTo('App\Region','region_id','id');
    } 
}
