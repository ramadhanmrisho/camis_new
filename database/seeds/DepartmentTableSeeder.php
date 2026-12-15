<?php



use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('districts')->truncate();
        $districts = [
            ['name'=>'Administration','user_id'=>'1','description'=>'Administration Department'],
            ['name'=>'ICT','user_id'=>'1','description'=>'ICT Department'],
            ['name'=>'DSS','user_id'=>'1','description'=>'DSS Department'],

        ];

        foreach ($districts as $key => $value) {
            Department::create($value);
        }
    }
}
