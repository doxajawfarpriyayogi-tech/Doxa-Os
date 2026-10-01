<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            [
                'name'        => 'Super Admin',
                'slug'        => 'super-admin',
                'description' => 'Executive system ownership, zero-trust security & global governance.',
                'status'      => 'active',
            ],
            [
                'name'        => 'Digital Marketing',
                'slug'        => 'digital-marketing',
                'description' => 'Ad campaigns, social media, marketing analytics & Meta lead acquisition.',
                'status'      => 'active',
            ],
            [
                'name'        => 'Telecalling',
                'slug'        => 'telecalling',
                'description' => 'Web dialer, prospect follow-ups, calling queue & telecaller operations.',
                'status'      => 'active',
            ],
            [
                'name'        => 'Accounts',
                'slug'        => 'accounts',
                'description' => 'GST tax invoices, client payments, petty cash, net profit & financial audits.',
                'status'      => 'active',
            ],
            [
                'name'        => 'Developer',
                'slug'        => 'developer',
                'description' => 'Software engineering, sprint delivery, technical tasks & feature sheets.',
                'status'      => 'active',
            ],
            [
                'name'        => 'Testing',
                'slug'        => 'testing',
                'description' => 'Quality assurance, test suite runs, defect tracking & bug verification.',
                'status'      => 'active',
            ],
            [
                'name'        => 'Product Sales',
                'slug'        => 'product-sales',
                'description' => 'Product packaging, software solution proposals & direct sales orders.',
                'status'      => 'active',
            ],
            [
                'name'        => 'Support',
                'slug'        => 'support',
                'description' => '2-tier client ticketing, helpdesk SLAs, bug escalations & client care.',
                'status'      => 'active',
            ],
        ];

        foreach ($teams as $t) {
            Team::updateOrCreate(
                ['slug' => $t['slug']],
                [
                    'name'        => $t['name'],
                    'description' => $t['description'],
                    'status'      => $t['status'],
                ]
            );
        }
    }
}
