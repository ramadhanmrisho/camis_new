<?php

namespace App\Http\Controllers;

use App\Models\WorkFlowAssignment;
use App\Models\WorkflowLevel;
use App\Role;
use App\RoleHasPermission;
use Illuminate\Http\Request;

class WorkflowController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $roles = RoleHasPermission::where('permission_id',3)->with('role')->get();
       // $permissions = Permission::all();
        $workflow_assignment = WorkFlowAssignment::with('workflow')->get();
        return view('system.workflow.index', ['roles' => $roles,
            //'permissions'=>$permissions,
            'workflow_assignment'=>$workflow_assignment,
        ]);
    }

    public function assign_workflow(Request $request){
        // dd($request);
        if($request!=null){
            $workflow = $request['assignment'];
            $role_selector = $request['role'];
            $role = Role::where('name',$role_selector)->first();

           // dd($role->WorkflowAssignment->syncWithPivotValues( $role['id']), ['workflow_id'=> $workflow]);
            foreach($workflow as $item) {
                    WorkFlowAssignment::create([
                        'role_id' => $role['id'],
                        'workflow_id' => $item,
                    ]);

            }
            //$role->syncPermissions($permission);
            //}
            return redirect()->route('workflow.index')->withStatus(__('Workflow set successfully.'));
        }
    }

    public function setting_assignment($role_id){
        $rolename = Role::where('id',$role_id)->first();
        $workflow_levels = WorkflowLevel::all();
        $workflow_assignment = WorkFlowAssignment::where('role_id',$role_id)->get();
        //dd($role_permissions->permission_id);

        return view('system.workflow.assignment',['workflow_levels'=>$workflow_levels,
            'workflow_assignment'=>$workflow_assignment,
            'role_name'=>$rolename->name,
        ]);
    }

    public function clear_assignment($role){
        $post = WorkFlowAssignment::find($role);
        $post->delete();
        return redirect('/');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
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
