<?php
/*

=========================================================
* Argon Dashboard PRO - v1.0.0
=========================================================

* Product Page: https://www.creative-tim.com/product/argon-dashboard-pro-laravel
* Copyright 2018 Creative Tim (https://www.creative-tim.com) & UPDIVISION (https://www.updivision.com)

* Coded by www.creative-tim.com & www.updivision.com

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.

*/
namespace App\Http\Controllers;

use App\Permission;
use App\Role;
use App\RoleHasPermission;
use App\User;
use App\Http\Requests\RoleRequest;
//use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        //$this->authorizeResource(Role::class);
        $this->middleware('role_or_permission:user-management');
        /*$this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index','store']]);
        $this->middleware('permission:role-create', ['only' => ['create','store']]);
        $this->middleware('permission:role-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:role-delete', ['only' => ['destroy']]);*/
    }

    /**
     * Display a listing of the roles
     *
     * @param \App\Role  $model
     * @return \Illuminate\View\View
     */
    public function index(Role $model)
    {
        $this->authorize('manage-users', User::class);

        $permissions = Permission::all();
        $role_permission = RoleHasPermission::with('permission')->get();
        return view('system.roles.index', ['roles' => $model->all(),
            'permissions'=>$permissions,
            'role_permission'=>$role_permission,
        ]);
    }

    /**
     * Show the form for creating a new role
     *
     * @return \Illuminate\View\View
     */
     public function create()
     {
         return view('system.roles.create');
     }

    /**
     * Store a newly created role in storage
     *
     * @param  \App\Http\Requests\RoleRequest  $request
     * @param  \App\Role  $model
     * @return \Illuminate\Http\RedirectResponse
     */
     public function store(RoleRequest $request, Role $model)
     {
         $model->create($request->all());

         return redirect()->route('role.index')->withStatus(__('Role successfully created.'));
     }

    /**
     * Show the form for editing the specified role
     *
     * @param  \App\Role  $role
     * @return \Illuminate\View\View
     */
    public function edit(Role $role)
    {
        return view('system.roles.edit', compact('role'));
    }

    /**
     * Update the specified role in storage
     *
     * @param  \App\Http\Requests\RoleRequest  $request
     * @param  \App\Role  $role
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(RoleRequest $request, Role $role)
    {
        $role->update($request->all());

        return redirect()->route('role.index')->withStatus(__('Role successfully updated.'));
    }
}
