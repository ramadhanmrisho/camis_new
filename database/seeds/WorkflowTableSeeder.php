<?php

//namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class WorkflowTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('workflow_levels')->insert([
            'id' => 1,
            'name' => 'Level 1',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('workflow_levels')->insert([
            'id' => 2,
            'name' => 'Level 2',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('workflow_levels')->insert([
            'id' => 3,
            'name' => 'Level 3',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('workflow_levels')->insert([
            'id' => 4,
            'name' => 'Level 4',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('workflow_levels')->insert([
            'id' => 5,
            'name' => 'Level 5',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('workflow_levels')->insert([
            'id' => 6,
            'name' => 'Level 6',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('workflow_levels')->insert([
            'id' => 7,
            'name' => 'Level 7',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('workflow_levels')->insert([
            'id' => 8,
            'name' => 'Level 8',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
