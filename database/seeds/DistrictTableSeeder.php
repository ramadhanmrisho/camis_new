<?php

//namespace Database\Seeders;


use App\District;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Constants\Constants;
class DistrictTableSeeder extends Seeder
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
                  ['name'=>'Arumeru','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '1'],
				  ['name'=>'Arusha','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '1'],
				  ['name'=>'Karatu','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '1'],
				  ['name'=>'Longido','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '1'],
				  ['name'=>'Monduli','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '1'],
				  ['name'=>'Ngorongoro','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '1'],
				  ['name'=>'Ilala','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '2'],
				  ['name'=>'Kigamboni','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '2'],
				  ['name'=>'Kinondoni','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '2'],
				  ['name'=>'Temeke','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '2'],
				  ['name'=>'Ubungo','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '2'],

				  ['name'=>'Bahi','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '3'],
				  ['name'=>'Chamwino','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '3'],
				  ['name'=>'Chemba','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '3'],
				  ['name'=>'Dodoma','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '3'],
				  ['name'=>'Kondoa','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '3'],
				  ['name'=>'Kongwa','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '3'],
				  ['name'=>'Mpwapwa','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '3'],

				  ['name'=>'Bukombe','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '4'],
				  ['name'=>'Chato','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '4'],
				  ['name'=>'Geita','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '4'],
				  ['name'=>'Mbogwe','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '4'],
				  ['name'=>'Kilolo','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '5'],
				  ['name'=>'Mufindi','user_id'=>'1','status' => Constants::STATUS_ACTIVE, 'region_id' => '5']
            ];

            foreach ($districts as $key => $value) {
                 District::create($value);
            }
    }
}

