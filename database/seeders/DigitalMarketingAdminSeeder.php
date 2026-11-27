<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Team;
use App\Models\TeamHeadAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DigitalMarketingAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure required permissions exist
        $permissions = [
            // Dashboard
            ['module' => 'Dashboard', 'slug' => 'dashboard.view', 'name' => 'View 360° Dashboard', 'description' => 'Access executive and operational overview metrics.'],

            // Organization
            ['module' => 'Organization', 'slug' => 'team.view', 'name' => 'View Teams', 'description' => 'View organization teams list.'],
            ['module' => 'Organization', 'slug' => 'staff.view', 'name' => 'View Staff Directory', 'description' => 'View employee accounts and profiles.'],
            ['module' => 'Organization', 'slug' => 'staff.assign', 'name' => 'Assign Staff to Roles', 'description' => 'Allocate team members to system roles.'],

            // Leads
            ['module' => 'Leads', 'slug' => 'lead.view', 'name' => 'View Leads', 'description' => 'Browse CRM leads and enquiry pipelines.'],
            ['module' => 'Leads', 'slug' => 'lead.create', 'name' => 'Create Lead', 'description' => 'Log new enquiries and customer records.'],
            ['module' => 'Leads', 'slug' => 'lead.edit', 'name' => 'Edit Lead', 'description' => 'Update lead stages and contact data.'],
            ['module' => 'Leads', 'slug' => 'lead.assign', 'name' => 'Assign Leads', 'description' => 'Reassign leads among telecallers.'],

            // Marketing
            ['module' => 'Marketing', 'slug' => 'marketing.view', 'name' => 'View Marketing', 'description' => 'Access marketing dashboard and ad metrics.'],
            ['module' => 'Marketing', 'slug' => 'marketing.create', 'name' => 'Create Marketing Activity', 'description' => 'Log manual lead gen and marketing activities.'],
            ['module' => 'Marketing', 'slug' => 'marketing.edit', 'name' => 'Edit Marketing Activity', 'description' => 'Update marketing campaigns and activities.'],

            // Meta Leads Integration
            ['module' => 'Marketing', 'slug' => 'meta-leads.view', 'name' => 'View Meta Leads', 'description' => 'Access Meta lead ads auto-import center.'],
            ['module' => 'Marketing', 'slug' => 'meta-leads.import', 'name' => 'Import Meta Leads', 'description' => 'Sync and simulate Meta Lead Ads.'],

            // Campaigns
            ['module' => 'Marketing', 'slug' => 'campaign.view', 'name' => 'View Campaigns', 'description' => 'Browse digital advertising campaigns.'],
            ['module' => 'Marketing', 'slug' => 'campaign.create', 'name' => 'Create Campaign', 'description' => 'Launch ad campaigns.'],
            ['module' => 'Marketing', 'slug' => 'campaign.edit', 'name' => 'Edit Campaign', 'description' => 'Update ad budget and targeting.'],
            ['module' => 'Marketing', 'slug' => 'campaign.delete', 'name' => 'Delete Campaign', 'description' => 'Permanently delete ad campaigns.'],
            ['module' => 'Marketing', 'slug' => 'campaign.report', 'name' => 'Marketing Analytics', 'description' => 'Review campaign conversions and ROI.'],

            // Social Media
            ['module' => 'Marketing', 'slug' => 'social-media.view', 'name' => 'View Social Media', 'description' => 'Monitor social media lead funnels.'],
            ['module' => 'Marketing', 'slug' => 'social-media.create', 'name' => 'Create Social Post', 'description' => 'Draft social campaigns.'],
            ['module' => 'Marketing', 'slug' => 'social-media.edit', 'name' => 'Edit Social Post', 'description' => 'Modify social media schedules.'],
            ['module' => 'Marketing', 'slug' => 'social-media.delete', 'name' => 'Delete Social Post', 'description' => 'Delete social media posts.'],
            ['module' => 'Marketing', 'slug' => 'social-media.schedule', 'name' => 'Schedule Social Post', 'description' => 'Schedule and publish social posts.'],

            // Follow-ups
            ['module' => 'Telecalling', 'slug' => 'followup.view', 'name' => 'View Follow-ups', 'description' => 'Inspect scheduled prospect follow-ups.'],
            ['module' => 'Telecalling', 'slug' => 'followup.create', 'name' => 'Schedule Follow-up', 'description' => 'Set future reminder calls.'],
            ['module' => 'Telecalling', 'slug' => 'followup.edit', 'name' => 'Update Follow-up', 'description' => 'Reschedule or close follow-ups.'],

            // Intern Training
            ['module' => 'Training', 'slug' => 'training.view', 'name' => 'View Intern Training', 'description' => 'Review intern training modules and sessions.'],
            ['module' => 'Training', 'slug' => 'training.create', 'name' => 'Create Training Record', 'description' => 'Assign training topics to interns.'],
            ['module' => 'Training', 'slug' => 'training.edit', 'name' => 'Edit Training Record', 'description' => 'Update progress and feedback for interns.'],
            ['module' => 'Training', 'slug' => 'training.assign', 'name' => 'Assign Intern Training', 'description' => 'Appoint trainers to intern batches.'],

            // Reports
            ['module' => 'Reports', 'slug' => 'report.view', 'name' => 'View Reports', 'description' => 'Access executive and operational analytics.'],
            ['module' => 'Reports', 'slug' => 'report.export', 'name' => 'Export Reports', 'description' => 'Export CSV / PDF financial and work reports.'],

            // Reminders & Notifications
            ['module' => 'Notifications', 'slug' => 'reminder.view', 'name' => 'View Reminders', 'description' => 'Check active reminders and calendar alerts.'],
            ['module' => 'Notifications', 'slug' => 'reminder.create', 'name' => 'Create Reminder', 'description' => 'Set custom alert timers.'],
            ['module' => 'Notifications', 'slug' => 'reminder.edit', 'name' => 'Edit Reminder', 'description' => 'Update reminder notes and timers.'],
            ['module' => 'Notifications', 'slug' => 'reminder.complete', 'name' => 'Complete Reminder', 'description' => 'Mark reminder finished.'],
            ['module' => 'Notifications', 'slug' => 'notification.view', 'name' => 'View Notifications', 'description' => 'Receive in-app alerts and notifications.'],

            // Communication
            ['module' => 'Communication', 'slug' => 'communication.view', 'name' => 'View Internal Messages', 'description' => 'Read team channels and internal requests.'],
            ['module' => 'Communication', 'slug' => 'communication.create', 'name' => 'Send Messages', 'description' => 'Post team requests and transfer notices.'],
        ];

        foreach ($permissions as $p) {
            Permission::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'module'      => $p['module'],
                    'name'        => $p['name'],
                    'description' => $p['description'],
                ]
            );
        }

        // 2. Locate or ensure Team: Digital Marketing
        $team = Team::firstOrCreate(
            ['slug' => 'digital-marketing'],
            [
                'name' => 'Digital Marketing',
                'description' => 'Ad campaigns, social media, marketing analytics & Meta lead acquisition.',
                'status' => 'active',
            ]
        );

        // 3. Locate or ensure Role: Digital Marketing Admin
        $role = Role::firstOrCreate(
            ['slug' => 'digital-marketing-admin'],
            [
                'team_id'        => $team->id,
                'name'           => 'Digital Marketing Admin',
                'description'    => 'Oversees digital advertising, Meta lead campaigns, reach, and social channels.',
                'is_system_role' => true,
                'status'         => 'active',
            ]
        );

        // Synchronize all required permissions to this role
        $permSlugs = collect($permissions)->pluck('slug')->toArray();
        $permIds = Permission::whereIn('slug', $permSlugs)->pluck('id')->toArray();
        $role->permissions()->sync($permIds);

        // 4. Ensure User: Kavitha Head (ID 6) & marketing@doxaos.local
        $user = User::where('email', 'head.marketing.867@doxaos.local')
            ->orWhere('id', 6)
            ->first();

        if (!$user) {
            $user = User::create([
                'business_id' => 1,
                'name'        => 'Kavitha Head',
                'email'       => 'head.marketing.867@doxaos.local',
                'phone'       => '9840000006',
                'password'    => Hash::make('Admin123'),
                'role'        => 'digital_marketing_head',
                'is_active'   => true,
            ]);
        } else {
            $user->update([
                'password'  => Hash::make('Admin123'),
                'role'      => 'digital_marketing_head',
                'is_active' => true,
            ]);
        }

        // Ensure user is attached to Digital Marketing Admin role
        if (!$user->roles()->where('roles.id', $role->id)->exists()) {
            $user->roles()->attach($role->id);
        }

        // Ensure user is attached to Digital Marketing team
        if (!$user->teams()->where('teams.id', $team->id)->exists()) {
            $user->teams()->attach($team->id, ['is_primary' => true]);
        }

        // Ensure active head assignment in team_head_assignments
        TeamHeadAssignment::updateOrCreate(
            ['team_id' => $team->id],
            [
                'user_id'     => $user->id,
                'assigned_at' => now(),
                'status'      => 'active',
            ]
        );

        // Also ensure marketing@doxaos.local exists or is set up for convenient quick login
        $aliasUser = User::where('email', 'marketing@doxaos.local')->first();
        if (!$aliasUser) {
            $aliasUser = User::create([
                'business_id' => 1,
                'name'        => 'Marketing Admin',
                'email'       => 'marketing@doxaos.local',
                'phone'       => '9840000014',
                'password'    => Hash::make('Admin123'),
                'role'        => 'digital_marketing_head',
                'is_active'   => true,
            ]);
            $aliasUser->roles()->attach($role->id);
            $aliasUser->teams()->attach($team->id, ['is_primary' => true]);
        } else {
            $aliasUser->update([
                'password'  => Hash::make('Admin123'),
                'role'      => 'digital_marketing_head',
                'is_active' => true,
            ]);
            if (!$aliasUser->roles()->where('roles.id', $role->id)->exists()) {
                $aliasUser->roles()->attach($role->id);
            }
            if (!$aliasUser->teams()->where('teams.id', $team->id)->exists()) {
                $aliasUser->teams()->attach($team->id, ['is_primary' => true]);
            }
        }
    }
}
