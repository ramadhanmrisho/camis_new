<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
//use App\Role;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $roles = [
            [
                'name' => 'Administrator',
                'description' => 'This is the administrator role',
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now()
            ], [
                'name' => 'DSS',
                'description' => 'This is the Director role',
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now()
            ], [
                'name' => 'Minister',
                'guard_name' => 'web',
                'description' => 'This is the Minister role',
                'created_at' => now(),
                'updated_at' => now()
            ], [
                'name' => 'Permanent Secretary',
                'guard_name' => 'web',
                'description' => 'This is the PS role',
                'created_at' => now(),
                'updated_at' => now()
            ], [
                'name' => 'Officer',
                'guard_name' => 'web',
                'description' => 'This is the Officer role',
                'created_at' => now(),
                'updated_at' => now()
            ], [
                'name' => 'Registry',
                'guard_name' => 'web',
                'description' => 'This is the Registry Officer role',
                'created_at' => now(),
                'updated_at' => now()
            ], [
                'name' => 'Wcf Officer',
                'guard_name' => 'web',
                'description' => 'This is the WCF Officer role',
                'created_at' => now(),
                'updated_at' => now()
            ]

        ];
        foreach ($roles as $key => $value) {
            $role = Role::create($value);
            if($value['name']=='Administrator'){
                $role->givePermissionTo([
                    'user-management',
                    'system-settings',
                    'role-management',
                ]);
            }elseif(($value['name']=='Registry')){
                $role->givePermissionTo([
                    'registry',
                ]);
            }elseif(($value['name']=='Wcf Officer')){
                $role->givePermissionTo([
                    'wcf-access',
                ]);
        }else{
                $role->givePermissionTo([
                    'workflow-access',
                ]);
            }
        }


    }
}
