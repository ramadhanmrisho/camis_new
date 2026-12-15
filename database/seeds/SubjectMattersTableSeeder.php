<?php




use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\SubjectMatter;

class SubjectMattersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('subject_matters')->truncate();
        $benefit_types = [
            ['name'=>'Medical Aid Expenses Refunded','name_swa'=>'Gharama za Matibabu Zilizorudishwa','benefit_type_id'=>'1','created_by'=>'1','status' =>'Active'],
            ['name'=>'Medical Aid Service','name_swa'=>'Huduma ya Matibabu','benefit_type_id'=>'1','created_by'=>'1','status' =>'Active'],
            ['name'=>'Maximum Medical Improvement date (MMI)','name_swa'=>'Tarehe ya Ukomo wa Matibabu','benefit_type_id'=>'1','created_by'=>'1','status' =>'Active'],

            ['name'=>'Gross Monthly Earning(GME)','name_swa'=>'Mapato Ghafi ya Mwezi (Mshahara)','benefit_type_id'=>'2','created_by'=>'1','status' =>'Active'],
            ['name'=>'Days Exempted from Duty(ED)','name_swa'=>'Mapumziko Kamili (ED)','benefit_type_id'=>'2','created_by'=>'1','status' =>'Active'],
            ['name'=>'Days spent on light Duties(LD)','name_swa'=>'Mapumziko ya Kiasi (LD)','benefit_type_id'=>'2','created_by'=>'1','status' =>'Active'],

            ['name'=>'Gross Monthly Earning(GME)','name_swa'=>'Mapato Ghafi ya Mwezi (Mshahara)','benefit_type_id'=>'3','created_by'=>'1','status' =>'Active'],
            ['name'=>'Disability rate','name_swa'=>'Kiwango cha Ulemavu','benefit_type_id'=>'3','created_by'=>'1','status' =>'Active'],
            ['name'=>'Maximum Medical Improvement date(MMI)','name_swa'=>'Tarehe ya Ukomo wa Matibabu','benefit_type_id'=>'3','created_by'=>'1','status' =>'Active'],

            ['name'=>'Rehabilitation Services','name_swa'=>'Huduma za Utengemao','benefit_type_id'=>'4','created_by'=>'1','status' =>'Active'],

            ['name'=>'Gross Monthly Earning(GME)','name_swa'=>'Mapato Ghafi ya Mwezi (Mshahara)','benefit_type_id'=>'5','created_by'=>'1','status' =>'Active'],
            ['name'=>'Constant Care Service','name_swa'=>'Malipo kwa Anayemhudumia Mgonjwa','benefit_type_id'=>'5','created_by'=>'1','status' =>'Active'],

            ['name'=>'Distribution of Funeral Grants','name_swa'=>'Mgawanyo wa Msaada wa Mazishi','benefit_type_id'=>'6','created_by'=>'1','status' =>'Active'],


            ['name'=>'Gross Monthly Earning(GME)','name_swa'=>'Mapato Ghafi ya Mwezi (Mshahara)','benefit_type_id'=>'7','created_by'=>'1','status' =>'Active'],
            ['name'=>'Exclusion of dependant ','name_swa'=>'Kutojumuishwa Mtegemezi','benefit_type_id'=>'7','created_by'=>'1','status' =>'Active'],
            ['name'=>'Inclusion of unqualified dependant','name_swa'=>'Kujumuishwa Mtegemezi Asiyekuwa na Sifa','benefit_type_id'=>'7','created_by'=>'1','status' =>'Active'],
            ['name'=>'Removed from Pensioner’s Payroll','name_swa'=>'Kuondolewa kwa Penshena kwenye Orodha ya Malipo ya Mwezi','benefit_type_id'=>'7','created_by'=>'1','status' =>'Active'],


            ['name'=>'Rejection not Work related','name_swa'=>'Madai Yaliyokataliwa Sababu Hayatokani na Kazi','benefit_type_id'=>'8','created_by'=>'1','status' =>'Active'],
            ['name'=>'Rejection out of time','name_swa'=>'Madai Yaliyokataliwa Sababu yapo Nje ya Muda','benefit_type_id'=>'8','created_by'=>'1','status' =>'Active'],

        ];
        foreach ($benefit_types as $key => $value) {
            SubjectMatter::create($value);
        }
    }
}
