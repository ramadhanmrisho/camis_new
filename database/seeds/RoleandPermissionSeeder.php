<?php



use App\Role;
use Illuminate\Database\Seeder;

class RoleandPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminRole = Role::where('name','Administrator')->first();
        $adminRole->givePermissionTo([
            'user-management',
            'system-settings',
            'role-management',

        ]);


    }
}
