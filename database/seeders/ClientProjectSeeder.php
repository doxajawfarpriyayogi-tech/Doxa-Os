<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectMilestone;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ClientProjectSeeder extends Seeder
{
    public function run(): void
    {
        $business = Business::first();
        $businessId = $business ? $business->id : 1;

        // 1. Client: App Hakkim (KM Fly Taxi Booking App)
        $clientHakkim = Client::firstOrCreate(
            ['name' => 'App Hakkim'],
            [
                'business_id' => $businessId,
                'client_code' => 'CLI-HAKKIM-001',
                'company_name' => 'KM Fly',
                'contact_person' => 'App Hakkim',
                'phone' => '9842100001',
                'email' => 'hakkim@kmfly.com',
                'city' => 'Chennai',
                'state' => 'Tamil Nadu',
                'state_code' => '33',
                'is_active' => true,
            ]
        );

        $projectHakkim = Project::firstOrCreate(
            ['name' => 'KM Fly Taxi Booking App'],
            [
                'business_id' => $businessId,
                'client_id' => $clientHakkim->id,
                'description' => 'On-demand taxi booking application with driver & passenger mobile apps, real-time GPS tracking, automated fare calculation, and UPI/Card payment gateway.',
                'start_date' => Carbon::today()->toDateString(),
                'deadline' => Carbon::today()->addDays(45)->toDateString(),
                'progress_percent' => 20,
                'status' => 'IN_PROGRESS',
            ]
        );

        $this->createDefaultMilestones($projectHakkim->id);

        // 2. Client: App Tamil (Tamil Builders)
        $clientTamil = Client::firstOrCreate(
            ['name' => 'App Tamil'],
            [
                'business_id' => $businessId,
                'client_code' => 'CLI-TAMIL-002',
                'company_name' => 'Tamil Builders',
                'contact_person' => 'App Tamil',
                'phone' => '9842100002',
                'email' => 'contact@tamilbuilders.com',
                'city' => 'Madurai',
                'state' => 'Tamil Nadu',
                'state_code' => '33',
                'is_active' => true,
            ]
        );

        $projectTamil = Project::firstOrCreate(
            ['name' => 'Tamil Builders Multi-Service Platform'],
            [
                'business_id' => $businessId,
                'client_id' => $clientTamil->id,
                'description' => 'Multi-service business & construction portal featuring Property Sale, Building Material Sales, Contractor Services, and Customer Booking Management.',
                'start_date' => Carbon::today()->toDateString(),
                'deadline' => Carbon::today()->addDays(60)->toDateString(),
                'progress_percent' => 15,
                'status' => 'IN_PROGRESS',
            ]
        );

        $this->createDefaultMilestones($projectTamil->id);
    }

    private function createDefaultMilestones(int $projectId): void
    {
        if (ProjectMilestone::where('project_id', $projectId)->exists()) {
            return;
        }

        $defaultMilestones = [
            ['name' => '1. UI/UX Wireframe & Figma Prototype', 'phase_order' => 1, 'percentage_share' => 20, 'description' => 'User experience flows, wireframes, visual design & interactive client prototype.'],
            ['name' => '2. Backend Architecture & REST API', 'phase_order' => 2, 'percentage_share' => 30, 'description' => 'Database schema, authentication, core API logic, payment gateway & 3rd party webhooks.'],
            ['name' => '3. Frontend / Mobile App Integration', 'phase_order' => 3, 'percentage_share' => 30, 'description' => 'Mobile screen layouts, state management, API data binding & push notifications.'],
            ['name' => '4. QA Testing, Bug Fixing & UAT', 'phase_order' => 4, 'percentage_share' => 10, 'description' => 'Functional QA, regression tests, edge cases fix & Client User Acceptance Testing.'],
            ['name' => '5. Cloud Deployment & App Store Launch', 'phase_order' => 5, 'percentage_share' => 10, 'description' => 'Production server launch, SSL, Domain setup, Google Play / App Store submission & Handover.']
        ];

        foreach ($defaultMilestones as $m) {
            ProjectMilestone::create([
                'project_id' => $projectId,
                'name' => $m['name'],
                'phase_order' => $m['phase_order'],
                'percentage_share' => $m['percentage_share'],
                'description' => $m['description'],
                'status' => $m['phase_order'] === 1 ? 'in_progress' : 'pending',
            ]);
        }
    }
}
