<?php

//namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DGmailTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('dg_mail')->insert([
            'id' => 1,
            'mail' => 'rama.mrisho72@gmail.com',
            'status' => 'Active',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
