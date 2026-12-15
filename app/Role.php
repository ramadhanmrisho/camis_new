<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['id','guard_name','name', 'description'];
    protected $guard_name = 'web';
    /**
     * Get the users for the role
     *
     * @return void
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function permission()
    {
        return $this->hasMany(Permission::class);
    }

    public function role_permission()
    {
        return $this->hasMany(RoleHasPermission::class);
    }
}
