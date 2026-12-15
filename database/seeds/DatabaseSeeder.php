<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
       // DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('roles')->truncate();
        DB::table('users')->truncate();
//        DB::table('tags')->truncate();
//        DB::table('item_tag')->truncate();
//        DB::table('categories')->truncate();
//        DB::table('items')->truncate();

        $this->call([PermissionsTableSeeder::class,RolesTableSeeder::class, UsersTableSeeder::class,
            RegionTableSeeder::class,
            WorkflowTableSeeder::class,
            BenefitTypesTableSeeder::class,SubjectMattersTableSeeder::class,DepartmentTableSeeder::class,
            DistrictTableSeeder::class,
            //ClaimsReviewTableSeeder::class,
            AttachmentTypesTableSeeder::class,
            DGmailTableSeeder::class,WorkflowAssignmentSeeder::class,
            //RoleandPermissionSeeder::class,

        ]);

    //    DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
