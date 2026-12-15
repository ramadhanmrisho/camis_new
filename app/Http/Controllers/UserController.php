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

use App\Http\Requests\UserRequest;
use App\Models\Department;
use App\Role;
use App\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class UserController extends Controller

{
    public function __construct()
    {

        //$this->authorizeResource(User::class);
       // $this->authorizeResource(User::class);
        $this->middleware('role_or_permission:user-management');
    }

    /**
     * Display a listing of the users
     *
     * @param  \App\User  $model
     * @return \Illuminate\View\View
     */
    public function index(User $model)
    {

        // $this->authorize('manage-users', User::class);
        //$test= Auth::user()->hasRole('role-name');
        //$test= User::with('permissions')->get();
        //$user = User::first();

        //$user->assignRole('Administrator');
       // $role = Role::where('id',1)->get();
      // $model= $role->hasPermissionTo('user-management');
        //$role=Auth::user()->can('user-management');
       // $role = User::with('permissions')->get();
        /*$model->hasRole('Administrator');*/
        //dd($role);
        //dd($model->can('user-management'));
        return view('system.user-management.index', ['users' => $model->with('role')->get()]);
    }

    /**
     * Show the form for creating a new user
     *
     * @param  \App\Role  $model
     * @return \Illuminate\View\View
     */
    public function create(Role $model,Department $m)
    {
        return view('system.user-management.create', [
            'roles' => $model->get(['id', 'name']),
            'departments' => $m->get(['id', 'name']),
        ]);
    }

    /**
     * Store a newly created user in storage
     *
     * @param  \App\Http\Requests\UserRequest  $request
     * @param  \App\User  $model
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(UserRequest $request, User $model)
    {
        $data = $request->validated();

        try {
            [$user, $token] = DB::transaction(function () use ($data, $model) {
                $model->fill($data);
                $model->password = Hash::make(Str::random(64));
                $model->picture = '../material/img/faces/default-avatar.png';
                $model->save();
                $model->assignRole((int) $data['role_id']);

                return [$model, Password::broker()->createToken($model)];
            });
        } catch (QueryException $exception) {
            report($exception);
            return back()->withInput()->withErrors(['user' => __('The user could not be created. Please try again.')]);
        }

        app()->terminating(function () use ($user, $token) {
            try {
                $user->WelcomeNotification([
                    'name' => $user->first_name . ' ' . $user->last_name,
                    'token' => $token,
                ]);
            } catch (\Throwable $exception) {
                report($exception);
            }
        });

        return redirect()->route('user.index')->with('user_created', __('User successfully created.'));
    }


    /**
     * Show the form for editing the specified user
     *
     * @param  \App\User  $user
     * @param  \App\Role  $model
     * @return \Illuminate\View\View
     */
    public function edit(User $user, Role $model, Department $m)
    {
        return view('system.user-management.edit', ['user' => $user->load('role'),
            'roles' => $model->get(['id', 'name']),
            'departments' => $m->get(['id', 'name']),
        ]);
    }

    /**
     * Update the specified user in storage
     *
     * @param  \App\Http\Requests\UserRequest  $request
     * @param  \App\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UserRequest $request, User $user)
    {
        $hasPassword = $request->get('password');
        $user->update(
            $request->merge([
                'picture' => $request->photo ? $request->photo->store('profile', 'public') : $user->picture,
                'password' => Hash::make($request->get('password'))
            ])->except([$hasPassword ? '' : 'password'])
        );

        $user->assignRole($request['role_id']);

        return redirect()->route('user.index')->withStatus(__('User successfully updated.'));
    }



    /**
     * Remove the specified user from storage
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('user.index')->withStatus(__('User successfully deleted.'));
    }
}
