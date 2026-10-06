<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InternDashboardSeeder extends Seeder
{
    public function run(): void
    {
        $business = Business::first();
        $businessId = $business ? $business->id : 1;
        $project = Project::first();
        $projectId = $project ? $project->id : 1;

        // Standardize passwords for test accounts so both 'password123456' and 'Admin123' work seamlessly
        $hashed = Hash::make('password123456');

        $interns = User::where('role', 'intern')->get();

        $trainingsData = [
            'developer' => [
                ['topic' => 'Laravel 11 Architecture & REST API Standards', 'status' => 'Completed', 'progress' => 100, 'feedback' => 'Excellent grasp on FormRequests, DTO patterns and Eloquent eager-loading.'],
                ['topic' => 'Database Indexing, Migrations & MySQL Optimization', 'status' => 'In Progress', 'progress' => 75, 'feedback' => 'Good progress on foreign keys and compound indices.'],
                ['topic' => 'Frontend Blade Components & Alpine.js Real-time UI', 'status' => 'Scheduled', 'progress' => 30, 'feedback' => 'Scheduled for next sprint session with Team Head Karthik.'],
            ],
            'digital-marketing' => [
                ['topic' => 'Meta Ads Manager, Pixel Events & Conversions API', 'status' => 'Completed', 'progress' => 100, 'feedback' => 'Demonstrated clear understanding of Instant Forms and Lead Gen pipelines.'],
                ['topic' => 'Organic Social Media Strategy & Canva Visual Ads', 'status' => 'In Progress', 'progress' => 80, 'feedback' => 'Scheduled 5 creative posts for Instagram and LinkedIn.'],
                ['topic' => 'Google Search Ads & Retargeting Audience Setup', 'status' => 'Scheduled', 'progress' => 20, 'feedback' => 'Upcoming session with Marketing Head Kavitha.'],
            ],
            'telecalling' => [
                ['topic' => 'B2B Cold Calling Frameworks & Tone of Voice', 'status' => 'Completed', 'progress' => 100, 'feedback' => 'Maintained polite professional demeanor with excellent active listening.'],
                ['topic' => 'CRM Disposition Logging & Follow-up Discipline', 'status' => 'In Progress', 'progress' => 85, 'feedback' => 'Great call notes documentation in DoxaOS Web Dialer.'],
                ['topic' => 'Objection Handling & Closing High-Ticket Deals', 'status' => 'Scheduled', 'progress' => 40, 'feedback' => 'Roleplay session scheduled with Telecalling Head Priya.'],
            ],
            'accounts' => [
                ['topic' => 'GST Tax Invoicing Rules (CGST / SGST / IGST Calculations)', 'status' => 'Completed', 'progress' => 100, 'feedback' => '100% accurate tax breakdowns on IT software service quotes.'],
                ['topic' => 'Petty Cash Ledger & Operational Expense Categorization', 'status' => 'In Progress', 'progress' => 70, 'feedback' => 'Handled cash voucher verifications diligently.'],
                ['topic' => 'Client Payment Gateway Reconciliation & Bank Audit', 'status' => 'Scheduled', 'progress' => 25, 'feedback' => 'Mentored by Accounts Manager Suresh.'],
            ],
            'testing' => [
                ['topic' => 'QA Manual Test Case Design & Bug Lifecycle Reporting', 'status' => 'Completed', 'progress' => 100, 'feedback' => 'Submitted clear repro steps with browser console screenshots.'],
                ['topic' => 'REST API Testing with Postman & Status Code Audits', 'status' => 'In Progress', 'progress' => 85, 'feedback' => 'Strong regression testing on auth and CRM endpoints.'],
                ['topic' => 'Automated Regression Suites with Cypress & Playwright', 'status' => 'Scheduled', 'progress' => 35, 'feedback' => 'Session with QA Lead Pooja.'],
            ],
            'general' => [
                ['topic' => 'DoxaOS Company Induction & Zero-Trust Governance', 'status' => 'Completed', 'progress' => 100, 'feedback' => 'Completed onboarding handbook and IT security signoff.'],
                ['topic' => 'Agile Sprint Workflows & Daily Standup Discipline', 'status' => 'In Progress', 'progress' => 60, 'feedback' => 'Active participant in daily engineering standup.'],
            ]
        ];

        foreach ($interns as $intern) {
            $intern->update(['password' => $hashed, 'is_active' => true]);

            // Determine team slug
            $team = $intern->teams()->first();
            $slug = $team ? $team->slug : 'developer';
            $modules = $trainingsData[$slug] ?? $trainingsData['developer'];

            // Find head or trainer for this team
            $headId = null;
            if ($team) {
                $headAssignment = DB::table('team_head_assignments')->where('team_id', $team->id)->first();
                $headId = $headAssignment ? $headAssignment->user_id : null;
            }

            foreach ($modules as $mIndex => $mod) {
                DB::table('intern_trainings')->updateOrInsert(
                    [
                        'intern_id' => $intern->id,
                        'topic'     => $mod['topic'],
                    ],
                    [
                        'business_id'      => $businessId,
                        'trainer_id'       => $headId,
                        'training_date'    => Carbon::today()->subDays(5 - ($mIndex * 3)),
                        'status'           => $mod['status'],
                        'progress_percent' => $mod['progress'],
                        'notes'            => 'Department skill requirement for ' . ($team ? $team->name : 'Internship'),
                        'feedback'         => $mod['feedback'],
                        'updated_at'       => now(),
                        'created_at'       => now(),
                    ]
                );
            }

            // Assign 2 realistic tasks to this intern if none exist
            $existingTaskCount = Task::where('assigned_to', $intern->id)->count();
            if ($existingTaskCount === 0) {
                Task::create([
                    'project_id'      => $projectId,
                    'assigned_to'     => $intern->id,
                    'title'           => "Weekly Deliverable: Implement & Document {$slug} Training Milestones",
                    'description'     => "Review all modules assigned by your Team Head. Submit code/worknotes and prepare weekly showcase.",
                    'priority'        => 'HIGH',
                    'status'          => 'IN_PROGRESS',
                    'estimated_hours' => 12.00,
                    'actual_hours'    => 4.50,
                    'due_date'        => Carbon::today()->addDays(4),
                ]);

                Task::create([
                    'project_id'      => $projectId,
                    'assigned_to'     => $intern->id,
                    'title'           => "Daily Work Log Verification & Shift Handover",
                    'description'     => "Maintain accurate daily time logging and verify all checklist items before evening punch-out.",
                    'priority'        => 'MEDIUM',
                    'status'          => 'TODO',
                    'estimated_hours' => 4.00,
                    'actual_hours'    => 0.00,
                    'due_date'        => Carbon::today()->addDays(1),
                ]);
            }
        }

        // Also standardize staff accounts password
        $staffUsers = User::whereIn('role', [
            'backend_staff',
            'frontend_staff',
            'testing_staff',
            'telecalling_staff',
            'digital_marketing_staff',
            'accounts_staff',
            'sales_staff',
            'support_staff',
            'super_admin',
            'admin',
            'backend_head',
            'digital_marketing_head',
            'telecalling_head',
            'accounts_head',
            'sales_head',
            'testing_head',
        ])->get();

        foreach ($staffUsers as $s) {
            $s->update(['is_active' => true]);
        }
    }
}
