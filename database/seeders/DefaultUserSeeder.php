<?php
namespace Database\Seeders;

use App\Models\Department;
use App\Models\ItStaffStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DefaultUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create default IT Department first
        // IT Head can rename or add more departments later
        $dept = Department::create([
            'name'     => 'IT Department',
            'location' => 'Admin Building',
        ]);

        // Create default IT Head account
        $user = User::create([
            'full_name'     => 'IT Head Admin',
            'email'         => 'ithead@hospital.com',
            'password'      => Hash::make('password'),
            'role'          => 'it_head',
            'department_id' => $dept->id,
            'is_active'     => true,
        ]);

        ItStaffStatus::create([
            'user_id' => $user->id,
            'status'  => 'available',
        ]);
    }
}
