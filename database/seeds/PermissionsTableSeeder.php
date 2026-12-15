<?php

//namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
//use DB;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('permissions')->insert([
           // 'id' => 1,
            'name' => 'user-management',
            'description' => 'User Management',
            'guard_name' => 'web',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('permissions')->insert([
          //  'id' => 2,
            'name' => 'role-management',
            'description' => 'Role Management',
            'guard_name' => 'web',
            'created_at' => now(),
            'updated_at' => now()
        ]);


        DB::table('permissions')->insert([
            //'id' => 3,
            'name' => 'workflow-access',
            'description' => 'Workflow Access',
            'guard_name' => 'web',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('permissions')->insert([
            //  'id' => 2,
            'name' => 'system-settings',
            'description' => 'System Settings',
            'guard_name' => 'web',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('permissions')->insert([
            //  'id' => 2,
            'name' => 'registry',
            'description' => 'Registry',
            'guard_name' => 'web',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('permissions')->insert([
            //  'id' => 2,
            'name' => 'wcf-access',
            'description' => 'Wcf Access',
            'guard_name' => 'web',
            'created_at' => now(),
            'updated_at' => now()
        ]);


    }
}
