<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Role;
use App\Models\StaffProfile;
use App\Models\Team;
use App\Models\TeamHeadAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class QuickLoginRolesUsersSeeder extends Seeder
{
    public function run(): void
    {
        $doxa = Business::first();
        $businessId = $doxa ? $doxa->id : 1;

        $accounts = [
            [
                'email'           => 'swethamary22022005@gmail.com',
                'name'            => 'Doxa Owner',
                'phone'           => '9840000001',
                'role'            => 'super_admin',
                'role_slug'       => 'super-admin',
                'team_slug'       => 'super-admin',
                'designation'     => 'Executive System Owner',
                'department'      => 'Executive Leadership',
                'employee_code'   => 'EMP-ADM-001',
                'is_head'         => true,
            ],
            [
                'email'           => 'head.marketing.867@doxaos.local',
                'name'            => 'Saranya',
                'phone'           => '9840000006',
                'role'            => 'digital_marketing_head',
                'role_slug'       => 'digital-marketing-admin',
                'team_slug'       => 'digital-marketing',
                'designation'     => 'Digital Marketing Head',
                'department'      => 'Digital Marketing',
                'employee_code'   => 'EMP-MKT-001',
                'is_head'         => true,
            ],
            [
                'email'           => 'developer@doxaos.local',
                'name'            => 'Selva kumar',
                'phone'           => '9840000002',
                'role'            => 'backend_head',
                'role_slug'       => 'developer-admin',
                'team_slug'       => 'developer',
                'designation'     => 'Backend Developer Head',
                'department'      => 'Backend Development',
                'employee_code'   => 'EMP-DEV-001',
                'is_head'         => true,
            ],
            [
                'email'           => 'frontend.head@doxaos.local',
                'name'            => 'Santhosh',
                'phone'           => '9840000009',
                'role'            => 'frontend_head',
                'role_slug'       => 'developer-admin',
                'team_slug'       => 'developer',
                'designation'     => 'Frontend Developer Head',
                'department'      => 'Frontend Development',
                'employee_code'   => 'EMP-FED-001',
                'is_head'         => true,
            ],
            [
                'email'           => 'telecaller@doxaos.local',
                'name'            => 'Yogeshwari',
                'phone'           => '9840000003',
                'role'            => 'telecalling_head',
                'role_slug'       => 'telecalling-admin',
                'team_slug'       => 'telecalling',
                'designation'     => 'Telecalling Head',
                'department'      => 'Sales & CRM',
                'employee_code'   => 'EMP-TEL-001',
                'is_head'         => true,
            ],
            [
                'email'           => 'accounts@doxaos.local',
                'name'            => 'Santhiya',
                'phone'           => '9840000004',
                'role'            => 'accounts_head',
                'role_slug'       => 'accounts-admin',
                'team_slug'       => 'accounts',
                'designation'     => 'Accounts Head',
                'department'      => 'Finance',
                'employee_code'   => 'EMP-ACC-001',
                'is_head'         => true,
            ],
            [
                'email'           => 'sales@doxaos.local',
                'name'            => 'Manoj Sales Head',
                'phone'           => '9840000010',
                'role'            => 'sales_head',
                'role_slug'       => 'product-sales-admin',
                'team_slug'       => 'product-sales',
                'designation'     => 'Product Sales Manager',
                'department'      => 'Product Sales',
                'employee_code'   => 'EMP-SAL-001',
                'is_head'         => true,
            ],
            [
                'email'           => 'testing@doxaos.local',
                'name'            => 'Sathya',
                'phone'           => '9840000008',
                'role'            => 'testing_head',
                'role_slug'       => 'testing-admin',
                'team_slug'       => 'testing',
                'designation'     => 'Testing Head',
                'department'      => 'Quality Assurance',
                'employee_code'   => 'EMP-QA-001',
                'is_head'         => true,
            ],
            [
                'email'           => 'support@doxaos.local',
                'name'            => 'Karthik',
                'phone'           => '9840000007',
                'role'            => 'support_head',
                'role_slug'       => 'support-admin',
                'team_slug'       => 'support',
                'designation'     => 'Customer Support Head',
                'department'      => 'Customer Support',
                'employee_code'   => 'EMP-SUP-001',
                'is_head'         => true,
            ],
        ];

        foreach ($accounts as $acc) {
            $user = User::where('email', $acc['email'])->first();

            if (!$user) {
                $user = User::create([
                    'business_id' => $businessId,
                    'name'        => $acc['name'],
                    'email'       => $acc['email'],
                    'phone'       => $acc['phone'],
                    'password'    => Hash::make('Admin123'),
                    'role'        => $acc['role'],
                    'is_active'   => true,
                ]);
            } else {
                $user->update([
                    'password'  => Hash::make('Admin123'),
                    'role'      => $acc['role'],
                    'is_active' => true,
                ]);
            }

            // Link StaffProfile
            StaffProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_code' => $acc['employee_code'],
                    'department'    => $acc['department'],
                    'designation'   => $acc['designation'],
                    'joining_date'  => Carbon::parse('2025-01-01'),
                    'base_salary'   => 40000.00,
                ]
            );

            // Link Role
            $role = Role::where('slug', $acc['role_slug'])->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            // Link Team
            $team = Team::where('slug', $acc['team_slug'])->first();
            if ($team) {
                $user->teams()->syncWithoutDetaching([$team->id => ['is_primary' => true]]);

                if ($acc['is_head']) {
                    TeamHeadAssignment::updateOrCreate(
                        ['team_id' => $team->id],
                        [
                            'user_id'     => $user->id,
                            'assigned_at' => Carbon::now(),
                            'status'      => 'active',
                        ]
                    );
                }
            }
        }
    }
}
