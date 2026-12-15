<?php

namespace App\Http\Controllers;

//use App\Role;
use App\Permission;
use Spatie\Permission\Models\Role;
use App\RoleHasPermission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    protected $guard_name = 'web';
    public function index()
    {
        //
    }

    public function assign_permission(Request $request){
       // dd($request);
        if($request!=null){
            $permission = $request['permission'];
            $role_selector = $request['role'];
            $role = Role::where('name',$role_selector)->first();
                $role->syncPermissions($permission);
            //}
            return redirect()->route('role.index')->withStatus(__('Permission set successfully.'));
        }
    }

    public function setting_permission($role_id){

        $rolename = Role::where('id',$role_id)->first();
        $permissions = Permission::all();
        $role_permissions = RoleHasPermission::where('role_id',$role_id)->get();
        //dd($role_permissions->permission_id);

        return view('system.roles.permission',['permissions'=>$permissions,
            'role_permissions'=>$role_permissions,
            'role_name'=>$rolename->name,
            ]);
}
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
