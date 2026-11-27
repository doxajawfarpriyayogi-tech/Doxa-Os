<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $allPermissions = Permission::all();
        $allPermissionIds = $allPermissions->pluck('id')->toArray();
        $permissionMap = $allPermissions->pluck('id', 'slug')->toArray();

        $teams = Team::all()->pluck('id', 'slug')->toArray();

        // 1. Define the 8 Default Admin Roles
        $defaultRoles = [
            [
                'name'           => 'Super Admin',
                'slug'           => 'super-admin',
                'team_slug'      => 'super-admin',
                'description'    => 'Unrestricted 360° global master access to all DoxaOS modules and settings.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => 'ALL',
            ],
            [
                'name'           => 'Digital Marketing Admin',
                'slug'           => 'digital-marketing-admin',
                'team_slug'      => 'digital-marketing',
                'description'    => 'Oversees digital advertising, Meta lead campaigns, reach, and social channels.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view', 'team.view', 'staff.view', 'staff.assign',
                    'lead.view', 'lead.create', 'lead.edit', 'lead.assign',
                    'marketing.view', 'campaign.view', 'campaign.create', 'campaign.edit', 'campaign.delete', 'campaign.report',
                    'social-media.view', 'social-media.create', 'social-media.edit', 'social-media.delete', 'social-media.schedule',
                    'meta-leads.view', 'meta-leads.import',
                    'report.view', 'report.export',
                    'reminder.view', 'reminder.create', 'notification.view',
                ],
            ],
            [
                'name'           => 'Digital Marketing Staff',
                'slug'           => 'digital-marketing-staff',
                'team_slug'      => 'digital-marketing',
                'description'    => 'Executes ad campaigns, creative drafting, SEO optimizations, and social content.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view', 'team.view', 'staff.view',
                    'lead.view', 'lead.create',
                    'marketing.view', 'campaign.view', 'campaign.create', 'campaign.edit',
                    'social-media.view', 'social-media.create', 'social-media.edit',
                    'reminder.view', 'reminder.create', 'notification.view',
                ],
            ],
            [
                'name'           => 'Digital Marketing Intern',
                'slug'           => 'digital-marketing-intern',
                'team_slug'      => 'digital-marketing',
                'description'    => 'Assists with social posts, creative copywriting, ad designs, and training modules.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view',
                    'marketing.view', 'campaign.view',
                    'social-media.view', 'social-media.create',
                    'training.view',
                    'reminder.view', 'notification.view',
                ],
            ],
            [
                'name'           => 'Telecalling Admin',
                'slug'           => 'telecalling-admin',
                'team_slug'      => 'telecalling',
                'description'    => 'Manages outbound/inbound caller pipelines, lead assignments, and dialer follow-ups.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view', 'team.view', 'staff.view', 'staff.assign',
                    'lead.view', 'lead.create', 'lead.edit', 'lead.assign',
                    'client.view',
                    'followup.view', 'followup.create', 'followup.edit',
                    'telecalling.view', 'telecalling.report',
                    'call.view', 'call.create', 'call.update',
                    'training.view', 'training.create', 'training.edit', 'training.assign',
                    'staff-tracking.view',
                    'report.view', 'report.export',
                    'reminder.view', 'reminder.create', 'reminder.edit', 'reminder.complete', 'notification.view',
                ],
            ],
            [
                'name'           => 'Telecalling Staff',
                'slug'           => 'telecalling-staff',
                'team_slug'      => 'telecalling',
                'description'    => 'Conducts outbound prospect calls, logs conversations, manages callbacks, and qualifies leads.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view',
                    'lead.view', 'lead.edit',
                    'client.view',
                    'followup.view', 'followup.create', 'followup.edit',
                    'telecalling.view',
                    'call.view', 'call.create', 'call.update',
                    'staff-tracking.view',
                    'reminder.view', 'reminder.create', 'reminder.edit', 'reminder.complete', 'notification.view',
                ],
            ],
            [
                'name'           => 'Telecalling Intern',
                'slug'           => 'telecalling-intern',
                'team_slug'      => 'telecalling',
                'description'    => 'Assists with dialer queues, customer notes, call logs, and intern training modules.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view',
                    'lead.view',
                    'followup.view', 'followup.create',
                    'telecalling.view',
                    'call.view', 'call.create',
                    'training.view',
                    'reminder.view', 'reminder.create', 'reminder.complete', 'notification.view',
                ],
            ],
            [
                'name'           => 'Accounts Admin',
                'slug'           => 'accounts-admin',
                'team_slug'      => 'accounts',
                'description'    => 'Full authority over tax invoicing, partial payment verification, expenses, and financial reports.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view', 'team.view', 'staff.view',
                    'accounts.view',
                    'client.view',
                    'invoice.view', 'invoice.create', 'invoice.edit', 'invoice.send',
                    'payment.view', 'payment.create', 'payment.verify',
                    'expense.view', 'expense.create', 'expense.edit',
                    'income.view',
                    'project.view', 'project.payment',
                    'report.view', 'report.export',
                    'renewal.view', 'renewal.edit',
                    'reminder.view', 'notification.view',
                ],
            ],
            [
                'name'           => 'Developer Admin',
                'slug'           => 'developer-admin',
                'team_slug'      => 'developer',
                'description'    => 'Manages software projects, milestones, task sprints, credentials, and feature sheets.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view', 'team.view', 'staff.view', 'staff.assign',
                    'project.view', 'project.create', 'project.edit', 'project.assign', 'project.progress',
                    'task.view', 'task.create', 'task.edit', 'task.assign',
                    'feature-sheet.view', 'feature-sheet.create', 'feature-sheet.edit',
                    'report.view', 'report.export',
                    'reminder.view', 'notification.view',
                ],
            ],
            [
                'name'           => 'Testing Admin',
                'slug'           => 'testing-admin',
                'team_slug'      => 'testing',
                'description'    => 'Directs QA test execution, defect assignments, regression cycles, and QA reports.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view', 'team.view', 'staff.view', 'staff.assign',
                    'project.view',
                    'testing.view', 'testing.create', 'testing.update',
                    'bug.view', 'bug.create', 'bug.assign', 'bug.update',
                    'report.view', 'report.export',
                    'reminder.view', 'notification.view',
                ],
            ],
            [
                'name'           => 'Product Sales Admin',
                'slug'           => 'product-sales-admin',
                'team_slug'      => 'product-sales',
                'description'    => 'Controls product catalogs, solution packaging, sales follow-ups, and booked client orders.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view', 'team.view', 'staff.view', 'staff.assign',
                    'product.view', 'product.create', 'product.edit',
                    'package.view', 'package.create', 'package.edit',
                    'sales.view', 'sales.create', 'sales.edit',
                    'followup.view', 'followup.create', 'followup.edit',
                    'report.view', 'report.export',
                    'reminder.view', 'notification.view',
                ],
            ],
            [
                'name'           => 'Support Admin',
                'slug'           => 'support-admin',
                'team_slug'      => 'support',
                'description'    => 'Leads helpdesk operations, customer complaints, ticket routing, and SLA compliance.',
                'is_system_role' => true,
                'status'         => 'active',
                'permissions'    => [
                    'dashboard.view', 'team.view', 'staff.view', 'staff.assign',
                    'client.view',
                    'support.view', 'support.create', 'support.assign', 'support.update',
                    'bug.view', 'bug.create',
                    'report.view', 'report.export',
                    'reminder.view', 'notification.view',
                ],
            ],
        ];

        foreach ($defaultRoles as $rData) {
            $teamId = $teams[$rData['team_slug']] ?? null;

            $role = Role::updateOrCreate(
                ['slug' => $rData['slug']],
                [
                    'team_id'        => $teamId,
                    'name'           => $rData['name'],
                    'description'    => $rData['description'],
                    'is_system_role' => $rData['is_system_role'],
                    'status'         => $rData['status'],
                ]
            );

            if ($rData['permissions'] === 'ALL') {
                $role->permissions()->sync($allPermissionIds);
            } elseif (is_array($rData['permissions'])) {
                $ids = [];
                foreach ($rData['permissions'] as $permSlug) {
                    if (isset($permissionMap[$permSlug])) {
                        $ids[] = $permissionMap[$permSlug];
                    }
                }
                $role->permissions()->sync($ids);
            }
        }

        // 2. Associate existing Super Admin Users
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        $superAdminTeamId = $teams['super-admin'] ?? null;

        $superAdmins = User::where('role', 'super_admin')->orWhere('email', 'like', '%owner%')->get();
        foreach ($superAdmins as $sa) {
            if ($superAdminRole && !$sa->roles()->where('role_id', $superAdminRole->id)->exists()) {
                $sa->roles()->attach($superAdminRole->id);
            }

            if ($superAdminTeamId && !$sa->teams()->where('team_id', $superAdminTeamId)->exists()) {
                $sa->teams()->attach($superAdminTeamId, ['is_primary' => true]);
            }
        }

        // 3. Associate other existing users to default roles
        $developerRole = Role::where('slug', 'developer-admin')->first();
        $developerTeamId = $teams['developer'] ?? null;
        if ($developerRole) {
            $developers = User::whereIn('role', ['developer', 'backend_staff', 'frontend_staff', 'backend_head', 'frontend_head'])->get();
            foreach ($developers as $dev) {
                if (!$dev->roles()->where('role_id', $developerRole->id)->exists()) {
                    $dev->roles()->attach($developerRole->id);
                }
                if ($developerTeamId && !$dev->teams()->where('team_id', $developerTeamId)->exists()) {
                    $dev->teams()->attach($developerTeamId, ['is_primary' => true]);
                }
            }
        }

        // 4. Associate Telecalling Users
        $telecallingAdminRole = Role::where('slug', 'telecalling-admin')->first();
        $telecallingStaffRole = Role::where('slug', 'telecalling-staff')->first();
        $telecallingInternRole = Role::where('slug', 'telecalling-intern')->first();
        $telecallingTeamId = $teams['telecalling'] ?? null;

        if ($telecallingAdminRole) {
            $heads = User::where('role', 'telecalling_head')->get();
            foreach ($heads as $h) {
                $h->roles()->sync([$telecallingAdminRole->id]);
                if ($telecallingTeamId && !$h->teams()->where('team_id', $telecallingTeamId)->exists()) {
                    $h->teams()->attach($telecallingTeamId, ['is_primary' => true]);
                }
            }
        }

        if ($telecallingStaffRole) {
            $staff = User::where('role', 'telecalling_staff')
                ->orWhere(function ($q) {
                    $q->whereHas('teams', fn($t) => $t->where('slug', 'telecalling'))
                      ->where('role', '!=', 'telecalling_head')
                      ->where('role', '!=', 'intern');
                })->get();
            foreach ($staff as $s) {
                $s->roles()->sync([$telecallingStaffRole->id]);
                if ($telecallingTeamId && !$s->teams()->where('team_id', $telecallingTeamId)->exists()) {
                    $s->teams()->attach($telecallingTeamId, ['is_primary' => true]);
                }
            }
        }

        if ($telecallingInternRole) {
            $interns = User::where('role', 'intern')
                ->whereHas('teams', fn($t) => $t->where('slug', 'telecalling'))
                ->get();
            foreach ($interns as $i) {
                $i->roles()->sync([$telecallingInternRole->id]);
                if ($telecallingTeamId && !$i->teams()->where('team_id', $telecallingTeamId)->exists()) {
                    $i->teams()->attach($telecallingTeamId, ['is_primary' => true]);
                }
            }
        }
    }
}
