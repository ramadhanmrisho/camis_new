<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user=User::factory()->create([
            //'id' => 1,
            'first_name' => 'Johanes',
            'middle_name' => '',
            'last_name' => 'Kahwa',
            'email' => 'johanes.kahwa@kazi.go.tz',
            'role_id' => 1,
            'status' => 'Enabled',
            'department_id'=>1,
            'phone_number' => '0717455423',
            'check_number' => '111111',
            'picture' => '../material/img/faces/default-avatar.png'
        ]);

        $user->assignRole(1);

        $user=User::factory()->create([
            //'id' => 2,
            'first_name' => 'Pius',
            'middle_name' => '',
            'last_name' => 'Olima',
            'email' => 'pius.olima@kazi.go.tz',
            'role_id' => 1,
            'department_id'=>1,
            'status' => 'Enabled',
            'phone_number' => '0718087578',
            'check_number' => '111111',
            'picture' => '../material/img/faces/default-avatar.png'
        ]);
        $user->assignRole(1);

//        $user=User::factory()->create([
//            //'id' => 3,
//            'first_name' => 'PS',
//            'middle_name' => 'PS',
//            'last_name' => 'PS',
//            'email' => 'ps@wcf.go.tz',
//            'role_id' => 4,
//            'status' => 'Enabled',
//            'department_id'=>1,
//            'phone_number' => '0785998384',
//            'check_number' => '78787878',
//            'picture' => '../material/img/faces/default-avatar.png'
//        ]);
//
//        $user->assignRole(4);
//
//        $user=User::factory()->create([
//            //'id' => 3,
//            'first_name' => 'Minister',
//            'middle_name' => 'Minister',
//            'last_name' => 'Minister',
//            'email' => 'minister@wcf.go.tz',
//            'role_id' => 3,
//            'status' => 'Enabled',
//            'department_id'=>1,
//            'phone_number' => '0785998384',
//            'check_number' => '78787878',
//            'picture' => '../material/img/faces/default-avatar.png'
//        ]);
//
//        $user->assignRole(3);
//
//        $user=User::factory()->create([
//            //'id' => 3,
//            'first_name' => 'DSS',
//            'middle_name' => 'DSS',
//            'last_name' => 'DSS',
//            'email' => 'dss@wcf.go.tz',
//            'role_id' => 2,
//            'status' => 'Enabled',
//            'department_id'=>1,
//            'phone_number' => '0785998384',
//            'check_number' => '78787878',
//            'picture' => '../material/img/faces/default-avatar.png'
//        ]);
//        $user->assignRole(2);
//
//        $user=User::factory()->create([
//            //'id' => 3,
//            'first_name' => 'DSS OFFICER',
//            'middle_name' => 'OFFICER',
//            'last_name' => 'OFFICER',
//            'email' => 'officer@wcf.go.tz',
//            'role_id' => 5,
//            'status' => 'Enabled',
//            'department_id'=>1,
//            'phone_number' => '0785998384',
//            'check_number' => '78787878',
//            'picture' => '../material/img/faces/default-avatar.png'
//        ]);
//        $user->assignRole(5);
    }
}
