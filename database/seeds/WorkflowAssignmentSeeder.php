<?php


use App\Models\WorkFlowAssignment;
use Illuminate\Database\Seeder;

class WorkflowAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        WorkFlowAssignment::create([
            'role_id' => 3,
            'workflow_id' => 1,
            'created_at' => now(),
        ]);
        WorkFlowAssignment::create([
            'role_id' => 3,
            'workflow_id' => 8,
            'created_at' => now(),
        ]);

        WorkFlowAssignment::create([
            'role_id' => 4,
            'workflow_id' => 2,
            'created_at' => now(),
        ]);
        WorkFlowAssignment::create([
            'role_id' => 4,
            'workflow_id' => 7,
            'created_at' => now(),
        ]);

        WorkFlowAssignment::create([
            'role_id' => 2,
            'workflow_id' => 3,
            'created_at' => now(),
        ]);
        WorkFlowAssignment::create([
            'role_id' => 2,
            'workflow_id' => 6,
            'created_at' => now(),
        ]);

        WorkFlowAssignment::create([
            'role_id' => 5,
            'workflow_id' => 4,
            'created_at' => now(),
        ]);
        WorkFlowAssignment::create([
            'role_id' => 5,
            'workflow_id' => 5,
            'created_at' => now(),
        ]);


    }
}
