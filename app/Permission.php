<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;
    protected $fillable = ['id','name', 'description'];
    protected $guard_name = 'web';

    public function rolehaspermission() {
        return $this->hasMany(RoleHasPermission::class, 'permission_id', 'id');
    }



}
