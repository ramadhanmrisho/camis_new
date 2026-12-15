<?php


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\BenefitType;

class BenefitTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('benefit_types')->truncate();
        $benefit_types = [
            ['name'=>'Medical Aid','name_swa'=>'Huduma ya Matibabu','selection_type'=>'Single Selection','created_by'=>'1','status' =>'Active'],
            ['name'=>'Temporary Disablement','name_swa'=>'Fidia ya Ulemavu wa Muda','selection_type'=>'Multiple Selection','created_by'=>'1','status' =>'Active'],
            ['name'=>'Permanent Disablement','name_swa'=>'Fidia ya Ulemavu wa Kudumu','selection_type'=>'Multiple Selection','created_by'=>'1','status' =>'Active'],
            ['name'=>'Rehabilitation Services','name_swa'=>'Huduma za Utengemao','selection_type'=>'Single Selection','created_by'=>'1','status' =>'Active'],
            ['name'=>'Constant Care Service ','name_swa'=>'Malipo kwa Anayemhudumia Mgonjwa','selection_type'=>'Multiple Selection','created_by'=>'1','status' =>'Active'],
            ['name'=>'Funeral Grants','name_swa'=>'Msaada wa Mazishi','selection_type'=>'Single Selection','created_by'=>'1','status' =>'Active'],
            ['name'=>'Survivor Benefits','name_swa'=>'Malipo kwa Wategemezi','selection_type'=>'Multiple Selection','created_by'=>'1','status' =>'Active'],
            ['name'=>'Rejection','name_swa'=>'Madai Yaliyokataliwa','selection_type'=>'Single Selection','created_by'=>'1','status' =>'Active'],
        ];
        foreach ($benefit_types as $key => $value) {
            BenefitType::create($value);
        }
    }
}
