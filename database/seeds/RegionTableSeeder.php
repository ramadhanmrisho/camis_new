<?php

//namespace Database\Seeders;

use App\Region;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Constants\Constants;
class RegionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            DB::table('regions')->truncate();
            $regions = [
                 ['name'=>'Arusha','user_id'=>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Dar es Salaam','user_id'=>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Dodoma', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Geita', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Iringa', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Kagera', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Katavi', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Kigoma', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Kilimanjaro', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Lindi', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Manyara', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Mara', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Mbeya', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Morogoro', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Mtwara', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Mwanza', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Njombe', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Pwani', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Rukwa', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Ruvuma', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Shinyanga','user_id' =>'1' ,'status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Simiyu', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Singida', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Songwe', 'user_id' =>'1' ,'status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Tabora', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE],
                 ['name'=>'Tanga', 'user_id' =>'1','status' => Constants::STATUS_ACTIVE]
            ];

            foreach ($regions as $key => $value) {
                 Region::create($value);
            }
    }
}

