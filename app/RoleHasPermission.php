<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleHasPermission extends Model
{
    use HasFactory;
    protected $fillable = ['permission_id', 'role_id'];
    protected $guard_name = 'web';

    public function permission()
    {
        return $this->belongsTo(Permission::class, 'permission_id','id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id','id');
    }
}
