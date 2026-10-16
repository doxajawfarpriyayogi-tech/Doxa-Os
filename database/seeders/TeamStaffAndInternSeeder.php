<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Role;
use App\Models\StaffProfile;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class TeamStaffAndInternSeeder extends Seeder
{
    public function run(): void
    {
        $doxa = Business::first();
        $businessId = $doxa ? $doxa->id : 1;
        $defaultPassword = Hash::make('password123456');

        $teamsData = [
            [
                'team_slug'  => 'super-admin',
                'role_slug'  => 'super-admin',
                'department' => 'Executive Leadership',
                'staff' => [
                    [
                        'name'          => 'Rajesh Kumar',
                        'email'         => 'rajesh.admin@doxaos.local',
                        'phone'         => '9840010101',
                        'role'          => 'admin',
                        'designation'   => 'Operations Administrator',
                        'employee_code' => 'EMP-ADM-002',
                        'salary'        => 45000.00,
                    ],
                    [
                        'name'          => 'Ananya Krishnan',
                        'email'         => 'ananya.admin@doxaos.local',
                        'phone'         => '9840010102',
                        'role'          => 'admin',
                        'designation'   => 'Compliance & Security Officer',
                        'employee_code' => 'EMP-ADM-003',
                        'salary'        => 42000.00,
                    ],
                    [
                        'name'          => 'Vikram Raman',
                        'email'         => 'vikram.admin@doxaos.local',
                        'phone'         => '9840010103',
                        'role'          => 'admin',
                        'designation'   => 'Systems & Governance Specialist',
                        'employee_code' => 'EMP-ADM-004',
                        'salary'        => 40000.00,
                    ],
                ],
                'interns' => [
                    [
                        'name'          => 'Dinesh Kumar',
                        'email'         => 'dinesh.admin.intern@doxaos.local',
                        'phone'         => '9840010104',
                        'designation'   => 'Operations Management Intern',
                        'employee_code' => 'INT-ADM-001',
                        'salary'        => 12000.00,
                    ],
                    [
                        'name'          => 'Meera Lakshmi',
                        'email'         => 'meera.admin.intern@doxaos.local',
                        'phone'         => '9840010105',
                        'designation'   => 'Executive Admin Intern',
                        'employee_code' => 'INT-ADM-002',
                        'salary'        => 12000.00,
                    ],
                    [
                        'name'          => 'Gautham Sundar',
                        'email'         => 'gautham.admin.intern@doxaos.local',
                        'phone'         => '9840010106',
                        'designation'   => 'Governance Trainee Intern',
                        'employee_code' => 'INT-ADM-003',
                        'salary'        => 12000.00,
                    ],
                ],
            ],
            [
                'team_slug'  => 'digital-marketing',
                'role_slug'  => 'digital-marketing-admin',
                'department' => 'Digital Marketing',
                'staff' => [
                    [
                        'name'          => 'Siddharth Menon',
                        'email'         => 'siddharth.mkt@doxaos.local',
                        'phone'         => '9840020101',
                        'role'          => 'digital_marketing_staff',
                        'designation'   => 'SEO & Performance Marketing Specialist',
                        'employee_code' => 'EMP-MKT-002',
                        'salary'        => 35000.00,
                    ],
                    [
                        'name'          => 'Keerthana Nair',
                        'email'         => 'keerthana.mkt@doxaos.local',
                        'phone'         => '9840020102',
                        'role'          => 'digital_marketing_staff',
                        'designation'   => 'Social Media & Content Strategist',
                        'employee_code' => 'EMP-MKT-003',
                        'salary'        => 32000.00,
                    ],
                    [
                        'name'          => 'Harish Balaji',
                        'email'         => 'harish.mkt@doxaos.local',
                        'phone'         => '9840020103',
                        'role'          => 'digital_marketing_staff',
                        'designation'   => 'Meta & Google Ads Campaign Specialist',
                        'employee_code' => 'EMP-MKT-004',
                        'salary'        => 34000.00,
                    ],
                ],
                'interns' => [
                    [
                        'name'          => 'Nivetha Shankar',
                        'email'         => 'nivetha.mkt.intern@doxaos.local',
                        'phone'         => '9840020104',
                        'designation'   => 'Digital Marketing Intern',
                        'employee_code' => 'INT-MKT-001',
                        'salary'        => 12000.00,
                    ],
                    [
                        'name'          => 'Pradeep Mohan',
                        'email'         => 'pradeep.mkt.intern@doxaos.local',
                        'phone'         => '9840020105',
                        'designation'   => 'SEO & Content Writing Intern',
                        'employee_code' => 'INT-MKT-002',
                        'salary'        => 12000.00,
                    ],
                    [
                        'name'          => 'Swathi Venkatesh',
                        'email'         => 'swathi.mkt.intern@doxaos.local',
                        'phone'         => '9840020106',
                        'designation'   => 'Social Media Marketing Intern',
                        'employee_code' => 'INT-MKT-003',
                        'salary'        => 12000.00,
                    ],
                ],
            ],
            [
                'team_slug'  => 'telecalling',
                'role_slug'  => 'telecalling-admin',
                'department' => 'Telecalling',
                'staff' => [
                    [
                        'name'          => 'Malarvizhi Selvan',
                        'email'         => 'malar.tele@doxaos.local',
                        'phone'         => '9840030101',
                        'role'          => 'telecalling_staff',
                        'designation'   => 'Senior Outbound Telecaller',
                        'employee_code' => 'EMP-TEL-002',
                        'salary'        => 28000.00,
                    ],
                    [
                        'name'          => 'Saravanan Pandian',
                        'email'         => 'saravanan.tele@doxaos.local',
                        'phone'         => '9840030102',
                        'role'          => 'telecalling_staff',
                        'designation'   => 'Inbound Call & Lead Qualifier',
                        'employee_code' => 'EMP-TEL-003',
                        'salary'        => 26000.00,
                    ],
                    [
                        'name'          => 'Divya Bharathi',
                        'email'         => 'divya.tele@doxaos.local',
                        'phone'         => '9840030103',
                        'role'          => 'telecalling_staff',
                        'designation'   => 'Client Engagement Telecaller',
                        'employee_code' => 'EMP-TEL-004',
                        'salary'        => 27000.00,
                    ],
                ],
                'interns' => [
                    [
                        'name'          => 'Aamina',
                        'email'         => 'ashwin.tele.intern@doxaos.local',
                        'phone'         => '9840030104',
                        'designation'   => 'Telecalling Intern',
                        'employee_code' => 'INT-TEL-001',
                        'salary'        => 10000.00,
                    ],
                    [
                        'name'          => 'Yasmine',
                        'email'         => 'janani.tele.intern@doxaos.local',
                        'phone'         => '9840030105',
                        'designation'   => 'Telecalling Intern',
                        'employee_code' => 'INT-TEL-002',
                        'salary'        => 10000.00,
                    ],
                    [
                        'name'          => 'Helsi',
                        'email'         => 'vijay.tele.intern@doxaos.local',
                        'phone'         => '9840030106',
                        'designation'   => 'Telecalling Intern',
                        'employee_code' => 'INT-TEL-003',
                        'salary'        => 10000.00,
                    ],
                ],
            ],
            [
                'team_slug'  => 'accounts',
                'role_slug'  => 'accounts-admin',
                'department' => 'Accounts & Finance',
                'staff' => [
                    [
                        'name'          => 'Ramesh Govindarajan',
                        'email'         => 'ramesh.acc@doxaos.local',
                        'phone'         => '9840040101',
                        'role'          => 'accounts_staff',
                        'designation'   => 'Senior Tax & Ledger Accountant',
                        'employee_code' => 'EMP-ACC-002',
                        'salary'        => 38000.00,
                    ],
                    [
                        'name'          => 'Bhavani Prasad',
                        'email'         => 'bhavani.acc@doxaos.local',
                        'phone'         => '9840040102',
                        'role'          => 'accounts_staff',
                        'designation'   => 'Invoicing & GST Billing Specialist',
                        'employee_code' => 'EMP-ACC-003',
                        'salary'        => 32000.00,
                    ],
                    [
                        'name'          => 'Kishore Raj',
                        'email'         => 'kishore.acc@doxaos.local',
                        'phone'         => '9840040103',
                        'role'          => 'accounts_staff',
                        'designation'   => 'Petty Cash & Audit Officer',
                        'employee_code' => 'EMP-ACC-004',
                        'salary'        => 30000.00,
                    ],
                ],
                'interns' => [
                    [
                        'name'          => 'Pavithra Chandran',
                        'email'         => 'pavithra.acc.intern@doxaos.local',
                        'phone'         => '9840040104',
                        'designation'   => 'Accounts & Billing Intern',
                        'employee_code' => 'INT-ACC-001',
                        'salary'        => 11000.00,
                    ],
                    [
                        'name'          => 'Madhan Varma',
                        'email'         => 'madhan.acc.intern@doxaos.local',
                        'phone'         => '9840040105',
                        'designation'   => 'Finance Audit Trainee Intern',
                        'employee_code' => 'INT-ACC-002',
                        'salary'        => 11000.00,
                    ],
                    [
                        'name'          => 'Deepika Sundaram',
                        'email'         => 'deepika.acc.intern@doxaos.local',
                        'phone'         => '9840040106',
                        'designation'   => 'Taxation & Invoicing Intern',
                        'employee_code' => 'INT-ACC-003',
                        'salary'        => 11000.00,
                    ],
                ],
            ],
            [
                'team_slug'  => 'developer',
                'role_slug'  => 'developer-admin',
                'department' => 'Backend Development',
                'staff' => [
                    [
                        'name'          => 'Swetha',
                        'email'         => 'naveen.dev@doxaos.local',
                        'phone'         => '9840050101',
                        'role'          => 'backend_staff',
                        'designation'   => 'Backend Developer Staff',
                        'employee_code' => 'EMP-DEV-002',
                        'salary'        => 42000.00,
                    ],
                    [
                        'name'          => 'Bavani',
                        'email'         => 'lavanya.dev@doxaos.local',
                        'phone'         => '9840050102',
                        'role'          => 'frontend_staff',
                        'designation'   => 'Frontend Developer Staff',
                        'employee_code' => 'EMP-DEV-003',
                        'salary'        => 38000.00,
                    ],
                    [
                        'name'          => 'Gokulnath Ravi',
                        'email'         => 'gokul.dev@doxaos.local',
                        'phone'         => '9840050103',
                        'role'          => 'backend_staff',
                        'designation'   => 'Backend API & Database Engineer',
                        'employee_code' => 'EMP-DEV-004',
                        'salary'        => 40000.00,
                    ],
                ],
                'interns' => [
                    [
                        'name'          => 'Priya',
                        'email'         => 'shalini.dev.intern@doxaos.local',
                        'phone'         => '9840050104',
                        'designation'   => 'Backend Intern',
                        'employee_code' => 'INT-DEV-001',
                        'salary'        => 15000.00,
                    ],
                    [
                        'name'          => 'Jawfar',
                        'email'         => 'ajith.dev.intern@doxaos.local',
                        'phone'         => '9840050105',
                        'designation'   => 'Backend Intern',
                        'employee_code' => 'INT-DEV-002',
                        'salary'        => 15000.00,
                    ],
                    [
                        'name'          => 'Sathya',
                        'email'         => 'sneha.dev.intern@doxaos.local',
                        'phone'         => '9840050106',
                        'designation'   => 'Frontend Intern',
                        'employee_code' => 'INT-DEV-003',
                        'salary'        => 15000.00,
                    ],
                    [
                        'name'          => 'Rinosa Shafrin',
                        'email'         => 'rinosa.dev.intern@doxaos.local',
                        'phone'         => '9840050107',
                        'designation'   => 'Frontend Intern',
                        'employee_code' => 'INT-DEV-004',
                        'salary'        => 15000.00,
                    ],
                ],
            ],
            [
                'team_slug'  => 'testing',
                'role_slug'  => 'testing-admin',
                'department' => 'QA & Testing',
                'staff' => [
                    [
                        'name'          => 'Vigneshwaran Thangavel',
                        'email'         => 'vignesh.qa@doxaos.local',
                        'phone'         => '9840060101',
                        'role'          => 'testing_staff',
                        'designation'   => 'QA Automation & Selenium Engineer',
                        'employee_code' => 'EMP-QA-002',
                        'salary'        => 36000.00,
                    ],
                    [
                        'name'          => 'Gayathri Natarajan',
                        'email'         => 'gayathri.qa@doxaos.local',
                        'phone'         => '9840060102',
                        'role'          => 'testing_staff',
                        'designation'   => 'Manual & Regression QA Specialist',
                        'employee_code' => 'EMP-QA-003',
                        'salary'        => 30000.00,
                    ],
                    [
                        'name'          => 'Karthikeyan Srinivasan',
                        'email'         => 'karthi.qa@doxaos.local',
                        'phone'         => '9840060103',
                        'role'          => 'testing_staff',
                        'designation'   => 'API & Performance Testing Specialist',
                        'employee_code' => 'EMP-QA-004',
                        'salary'        => 34000.00,
                    ],
                ],
                'interns' => [
                    [
                        'name'          => 'Rohit Chandrasekar',
                        'email'         => 'rohit.qa.intern@doxaos.local',
                        'phone'         => '9840060104',
                        'designation'   => 'QA Testing Intern',
                        'employee_code' => 'INT-QA-001',
                        'salary'        => 12000.00,
                    ],
                    [
                        'name'          => 'Sandhya Subramaniam',
                        'email'         => 'sandhya.qa.intern@doxaos.local',
                        'phone'         => '9840060105',
                        'designation'   => 'Software Quality Trainee Intern',
                        'employee_code' => 'INT-QA-002',
                        'salary'        => 12000.00,
                    ],
                    [
                        'name'          => 'Aravind Gunasekaran',
                        'email'         => 'aravind.qa.intern@doxaos.local',
                        'phone'         => '9840060106',
                        'designation'   => 'Automation QA Intern',
                        'employee_code' => 'INT-QA-003',
                        'salary'        => 12000.00,
                    ],
                ],
            ],
            [
                'team_slug'  => 'product-sales',
                'role_slug'  => 'product-sales-admin',
                'department' => 'Sales',
                'staff' => [
                    [
                        'name'          => 'Sanjay Krishnamoorthy',
                        'email'         => 'sanjay.sales@doxaos.local',
                        'phone'         => '9840070101',
                        'role'          => 'sales_staff',
                        'designation'   => 'Senior Corporate Sales Executive',
                        'employee_code' => 'EMP-SAL-002',
                        'salary'        => 35000.00,
                    ],
                    [
                        'name'          => 'Archana Thirumalai',
                        'email'         => 'archana.sales@doxaos.local',
                        'phone'         => '9840070102',
                        'role'          => 'sales_staff',
                        'designation'   => 'Product Solution Consultant',
                        'employee_code' => 'EMP-SAL-003',
                        'salary'        => 33000.00,
                    ],
                    [
                        'name'          => 'Balaji Vijayakumar',
                        'email'         => 'balaji.sales@doxaos.local',
                        'phone'         => '9840070103',
                        'role'          => 'sales_staff',
                        'designation'   => 'B2B Client Relationship Manager',
                        'employee_code' => 'EMP-SAL-004',
                        'salary'        => 34000.00,
                    ],
                ],
                'interns' => [
                    [
                        'name'          => 'Surya Prakash',
                        'email'         => 'surya.sales.intern@doxaos.local',
                        'phone'         => '9840070104',
                        'designation'   => 'Product Sales Intern',
                        'employee_code' => 'INT-SAL-001',
                        'salary'        => 11000.00,
                    ],
                    [
                        'name'          => 'Monisha Senthil',
                        'email'         => 'monisha.sales.intern@doxaos.local',
                        'phone'         => '9840070105',
                        'designation'   => 'Business Development Trainee Intern',
                        'employee_code' => 'INT-SAL-002',
                        'salary'        => 11000.00,
                    ],
                    [
                        'name'          => 'Kamalesh Durairaj',
                        'email'         => 'kamalesh.sales.intern@doxaos.local',
                        'phone'         => '9840070106',
                        'designation'   => 'Sales Prospecting Intern',
                        'employee_code' => 'INT-SAL-003',
                        'salary'        => 11000.00,
                    ],
                ],
            ],
            [
                'team_slug'  => 'support',
                'role_slug'  => 'support-admin',
                'department' => 'Customer Support',
                'staff' => [
                    [
                        'name'          => 'Mohan Raj',
                        'email'         => 'mohan.support@doxaos.local',
                        'phone'         => '9840080101',
                        'role'          => 'support_staff',
                        'designation'   => 'Tier-2 Technical Support Specialist',
                        'employee_code' => 'EMP-SUP-002',
                        'salary'        => 30000.00,
                    ],
                    [
                        'name'          => 'Yamini Jayaraman',
                        'email'         => 'yamini.support@doxaos.local',
                        'phone'         => '9840080102',
                        'role'          => 'support_staff',
                        'designation'   => 'Helpdesk & Ticket SLA Coordinator',
                        'employee_code' => 'EMP-SUP-003',
                        'salary'        => 28000.00,
                    ],
                    [
                        'name'          => 'Praveen Kumaravel',
                        'email'         => 'praveen.support@doxaos.local',
                        'phone'         => '9840080103',
                        'role'          => 'support_staff',
                        'designation'   => 'Client Care Escalation Specialist',
                        'employee_code' => 'EMP-SUP-004',
                        'salary'        => 29000.00,
                    ],
                ],
                'interns' => [
                    [
                        'name'          => 'Abinaya Rajendran',
                        'email'         => 'abinaya.support.intern@doxaos.local',
                        'phone'         => '9840080104',
                        'designation'   => 'Customer Support Intern',
                        'employee_code' => 'INT-SUP-001',
                        'salary'        => 10000.00,
                    ],
                    [
                        'name'          => 'Hariharan Annamalai',
                        'email'         => 'hari.support.intern@doxaos.local',
                        'phone'         => '9840080105',
                        'designation'   => 'Helpdesk Support Trainee Intern',
                        'employee_code' => 'INT-SUP-002',
                        'salary'        => 10000.00,
                    ],
                    [
                        'name'          => 'Kavya Elangovan',
                        'email'         => 'kavya.support.intern@doxaos.local',
                        'phone'         => '9840080106',
                        'designation'   => 'Client Care Intern',
                        'employee_code' => 'INT-SUP-003',
                        'salary'        => 10000.00,
                    ],
                ],
            ],
        ];

        foreach ($teamsData as $data) {
            $team = Team::where('slug', $data['team_slug'])->first();
            $role = Role::where('slug', $data['role_slug'])->first();

            if (!$team) {
                continue;
            }

            // 1. Seed 3 Staff
            foreach ($data['staff'] as $staff) {
                $user = User::updateOrCreate(
                    ['email' => $staff['email']],
                    [
                        'business_id' => $businessId,
                        'name'        => $staff['name'],
                        'phone'       => $staff['phone'],
                        'password'    => $defaultPassword,
                        'role'        => $staff['role'],
                        'is_active'   => true,
                    ]
                );

                if ($role) {
                    $user->roles()->syncWithoutDetaching([$role->id]);
                }

                $user->teams()->syncWithoutDetaching([$team->id => ['is_primary' => true]]);

                StaffProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'employee_code' => $staff['employee_code'],
                        'department'    => $data['department'],
                        'designation'   => $staff['designation'],
                        'joining_date'  => Carbon::parse('2025-06-01'),
                        'base_salary'   => $staff['salary'],
                    ]
                );
            }

            // 2. Seed 3 Interns
            foreach ($data['interns'] as $intern) {
                $user = User::updateOrCreate(
                    ['email' => $intern['email']],
                    [
                        'business_id' => $businessId,
                        'name'        => $intern['name'],
                        'phone'       => $intern['phone'],
                        'password'    => $defaultPassword,
                        'role'        => 'intern',
                        'is_active'   => true,
                    ]
                );

                if ($role) {
                    $user->roles()->syncWithoutDetaching([$role->id]);
                }

                $user->teams()->syncWithoutDetaching([$team->id => ['is_primary' => true]]);

                StaffProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'employee_code' => $intern['employee_code'],
                        'department'    => $data['department'],
                        'designation'   => $intern['designation'],
                        'joining_date'  => Carbon::parse('2026-01-15'),
                        'base_salary'   => $intern['salary'],
                    ]
                );
            }
        }
    }
}
