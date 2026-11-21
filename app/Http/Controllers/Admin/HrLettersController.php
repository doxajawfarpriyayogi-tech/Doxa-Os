<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\HrInternCertificate;
use App\Models\HrOfferLetter;
use App\Models\HrResignation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class HrLettersController extends Controller
{
    /**
     * Display the Central HR Letters & Employee Lifecycle Desk.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasAnyPermission(['staff.view', 'staff.edit']), 403, 'Zero-Trust RBAC: Access Denied to HR Desk.');

        $authUser = auth()->user();
        $isSuperAdmin = $authUser->isSuperAdmin();

        $tab = $request->query('tab', 'all');
        $search = $request->query('search');

        if ($isSuperAdmin) {
            // Fetch all raw collections (Company-wide for Super Admin only)
            $allOffers = HrOfferLetter::with(['issuer', 'user'])->latest()->get();
            $allResignations = HrResignation::with(['user.staffProfile', 'reviewer'])->latest()->get();
            $allCertificates = HrInternCertificate::with(['internUser', 'issuer'])->latest()->get();
        } else {
            // Strict Zero-Trust Data Isolation: Staff, Team Heads, and Interns ONLY see their own records!
            $allOffers = HrOfferLetter::with(['issuer', 'user'])
                ->where(function($q) use ($authUser) {
                    $q->where('candidate_email', $authUser->email)
                      ->orWhere('user_id', $authUser->id);
                    if (!empty($authUser->phone)) {
                        $q->orWhere('candidate_phone', $authUser->phone);
                    }
                })
                ->latest()
                ->get();

            $allResignations = HrResignation::with(['user.staffProfile', 'reviewer'])
                ->where('user_id', $authUser->id)
                ->latest()
                ->get();

            $allCertificates = HrInternCertificate::with(['internUser', 'issuer'])
                ->where(function($q) use ($authUser) {
                    $q->where('intern_user_id', $authUser->id)
                      ->orWhere('intern_email', $authUser->email);
                })
                ->latest()
                ->get();
        }

        // 1. Build Unified Records Collection (Combining all 3 into one table)
        $unifiedRecords = collect();

        foreach ($allOffers as $item) {
            $unifiedRecords->push((object)[
                'id' => $item->id,
                'raw_type' => 'offer',
                'type_category' => 'offer',
                'type_label' => 'Offer Letter (' . ($item->candidate_type === 'intern' ? 'Intern' : 'Staff') . ')',
                'candidate_type' => $item->candidate_type,
                'reference_no' => $item->reference_no,
                'name' => $item->candidate_name,
                'email' => $item->candidate_email,
                'phone' => $item->candidate_phone,
                'role_or_dept' => $item->designation . ' • ' . $item->department,
                'highlight_info' => '₹' . number_format($item->salary_or_stipend, 2) . ' (' . str_replace('_', ' ', $item->salary_period) . ')',
                'key_date' => $item->joining_date,
                'key_date_label' => 'Joining Date',
                'status' => $item->status,
                'created_at' => $item->created_at,
                'print_url' => route('admin.hr-letters.offers.print', $item->id),
                'delete_url' => route('admin.hr-letters.offers.destroy', $item->id),
                'model' => $item,
            ]);
        }

        foreach ($allResignations as $item) {
            $unifiedRecords->push((object)[
                'id' => $item->id,
                'raw_type' => 'resignation',
                'type_category' => 'resignation',
                'type_label' => 'Staff Resignation',
                'candidate_type' => 'staff',
                'reference_no' => $item->reference_no,
                'name' => $item->user->name ?? 'Staff Member',
                'email' => $item->user->email ?? 'N/A',
                'phone' => $item->user->phone ?? 'N/A',
                'role_or_dept' => ($item->user->designation ?? 'Team Member') . ' • ' . ($item->user->department ?? 'Operations'),
                'highlight_info' => 'Reason: ' . str_replace('_', ' ', $item->reason_category),
                'key_date' => $item->approved_last_working_date ?? $item->requested_last_working_date,
                'key_date_label' => 'Last Working Day',
                'status' => $item->status,
                'created_at' => $item->created_at,
                'print_url' => route('admin.hr-letters.resignations.print', $item->id),
                'delete_url' => route('admin.hr-letters.resignations.destroy', $item->id),
                'model' => $item,
            ]);
        }

        foreach ($allCertificates as $item) {
            $unifiedRecords->push((object)[
                'id' => $item->id,
                'raw_type' => 'certificate',
                'type_category' => 'certificate',
                'type_label' => 'Intern Course Certificate',
                'candidate_type' => 'intern',
                'reference_no' => $item->certificate_no,
                'name' => $item->intern_name,
                'email' => $item->intern_email,
                'phone' => $item->intern_phone,
                'role_or_dept' => $item->course_or_track . ' (' . ($item->duration_weeks ?? 12) . ' Wks)',
                'highlight_info' => 'Grade: ' . ($item->performance_grade ?? 'A') . ($item->project_title ? ' | Proj: ' . $item->project_title : ''),
                'key_date' => $item->end_date ?? $item->issued_at,
                'key_date_label' => 'Completion Date',
                'status' => $item->status,
                'created_at' => $item->created_at,
                'print_url' => route('admin.hr-letters.intern-certificates.print', $item->id),
                'delete_url' => route('admin.hr-letters.intern-certificates.destroy', $item->id),
                'model' => $item,
            ]);
        }

        // Sort newest first
        $unifiedRecords = $unifiedRecords->sortByDesc('created_at')->values();

        // Optional server-side search filter
        if (!empty($search)) {
            $searchLower = strtolower($search);
            $unifiedRecords = $unifiedRecords->filter(function ($item) use ($searchLower) {
                return str_contains(strtolower($item->name ?? ''), $searchLower)
                    || str_contains(strtolower($item->reference_no ?? ''), $searchLower)
                    || str_contains(strtolower($item->email ?? ''), $searchLower)
                    || str_contains(strtolower($item->role_or_dept ?? ''), $searchLower);
            })->values();
        }

        // 2. Paginated individual queries for legacy or individual views if needed
        $offers = HrOfferLetter::with(['issuer', 'user'])->latest()->paginate(15, ['*'], 'offers_page')->withQueryString();
        $resignations = HrResignation::with(['user.staffProfile', 'reviewer'])->latest()->paginate(15, ['*'], 'resigns_page')->withQueryString();
        $certificates = HrInternCertificate::with(['internUser', 'issuer'])->latest()->paginate(15, ['*'], 'certs_page')->withQueryString();

        // 3. Executive KPI Counters
        if ($isSuperAdmin) {
            $totalOffers = HrOfferLetter::count();
            $activeOffers = HrOfferLetter::whereIn('status', ['ISSUED', 'ACCEPTED'])->count();
            $joinedOffers = HrOfferLetter::where('status', 'JOINED')->count();

            $totalResignations = HrResignation::count();
            $pendingResignations = HrResignation::whereIn('status', ['SUBMITTED', 'UNDER_REVIEW'])->count();
            $relievedCount = HrResignation::where('status', 'RELIEVED')->count();

            $issuedCertificatesCount = HrInternCertificate::count();
            $totalInterns = User::where('role', 'like', '%intern%')->count();
        } else {
            $totalOffers = $allOffers->count();
            $activeOffers = $allOffers->whereIn('status', ['ISSUED', 'ACCEPTED'])->count();
            $joinedOffers = $allOffers->where('status', 'JOINED')->count();

            $totalResignations = $allResignations->count();
            $pendingResignations = $allResignations->whereIn('status', ['SUBMITTED', 'UNDER_REVIEW'])->count();
            $relievedCount = $allResignations->where('status', 'RELIEVED')->count();

            $issuedCertificatesCount = $allCertificates->count();
            $totalInterns = $authUser->isIntern() ? 1 : 0;
        }

        // Dropdown Data
        $staffUsers = $isSuperAdmin ? User::where('is_active', true)->orderBy('name')->get() : collect([$authUser]);
        $internUsers = $isSuperAdmin ? User::where('role', 'like', '%intern%')->orderBy('name')->get() : ($authUser->isIntern() ? collect([$authUser]) : collect());

        $departments = array_values(array_unique(array_merge(
            \App\Models\Team::where('status', 'active')->orderBy('name')->pluck('name')->toArray(),
            [
                'Software Development',
                'Full Stack Web',
                'Digital Marketing & Meta Ads',
                'Telecalling & Sales',
                'Accounts & Finance',
                'Quality Assurance & Testing',
                'UI/UX & Product Design',
                'Human Resources'
            ]
        )));
        sort($departments);

        return view('admin.hr-letters.index', compact(
            'tab',
            'search',
            'unifiedRecords',
            'offers',
            'resignations',
            'certificates',
            'totalOffers',
            'activeOffers',
            'joinedOffers',
            'totalResignations',
            'pendingResignations',
            'relievedCount',
            'issuedCertificatesCount',
            'totalInterns',
            'staffUsers',
            'internUsers',
            'departments',
            'isSuperAdmin'
        ));
    }

    // =========================================================================
    // OFFER LETTERS ACTIONS
    // =========================================================================

    public function storeOffer(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Only Super Admin has authority to issue employment offer letters.');

        $validated = $request->validate([
            'candidate_name'           => 'required|string|max:191',
            'candidate_email'          => 'required|email|max:191',
            'candidate_phone'          => 'required|string|max:30',
            'candidate_type'           => 'required|in:staff,intern',
            'designation'              => 'required|string|max:100',
            'department'               => 'required|string|max:100',
            'joining_date'             => 'required|date',
            'salary_or_stipend'        => 'required|numeric|min:0',
            'salary_period'            => 'required|in:per_month,per_annum,fixed_stipend',
            'probation_period_months'  => 'nullable|integer|min:0|max:12',
            'work_location'            => 'nullable|string|max:191',
            'terms_conditions'         => 'nullable|string',
        ]);

        $refNo = 'DOXA-OFF-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        HrOfferLetter::create([
            'reference_no'            => $refNo,
            'candidate_name'          => $validated['candidate_name'],
            'candidate_email'         => $validated['candidate_email'],
            'candidate_phone'         => $validated['candidate_phone'],
            'candidate_type'          => $validated['candidate_type'],
            'designation'             => $validated['designation'],
            'department'              => $validated['department'],
            'joining_date'            => $validated['joining_date'],
            'salary_or_stipend'       => $validated['salary_or_stipend'],
            'salary_period'           => $validated['salary_period'],
            'probation_period_months' => $validated['probation_period_months'] ?? 3,
            'work_location'           => $validated['work_location'] ?? 'Coimbatore Main HQ / Hybrid',
            'terms_conditions'        => $validated['terms_conditions'] ?? null,
            'status'                  => 'ISSUED',
            'issued_by'               => auth()->id(),
        ]);

        return redirect()->route('admin.hr-letters.index', ['tab' => 'offers'])
            ->with('success', "Offer Letter {$refNo} generated successfully for {$validated['candidate_name']}.");
    }

    public function updateOfferStatus(Request $request, HrOfferLetter $offer): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Only Super Admin can update offer letter status.');

        $validated = $request->validate([
            'status' => 'required|in:DRAFT,ISSUED,ACCEPTED,JOINED,DECLINED',
        ]);

        $offer->status = $validated['status'];
        $offer->save();

        return back()->with('success', "Offer letter {$offer->reference_no} status changed to {$offer->status}.");
    }

    public function printOffer(HrOfferLetter $offer): View
    {
        $authUser = auth()->user();
        if (!$authUser->isSuperAdmin()) {
            abort_unless(
                $offer->candidate_email === $authUser->email ||
                $offer->user_id === $authUser->id ||
                (!empty($authUser->phone) && $offer->candidate_phone === $authUser->phone),
                403,
                'Zero-Trust RBAC: Access Denied to view this offer letter.'
            );
        }

        $business = Business::find(session('active_business_id', auth()->user()->business_id ?? 1))
            ?? Business::first()
            ?? (object)[
                'name' => 'DOXA INFOTECH PVT LTD',
                'address_line1' => 'Coimbatore Tech Park',
                'city' => 'Coimbatore',
                'state' => 'Tamil Nadu',
                'pincode' => '641001',
                'phone' => '+91 9876543210',
                'email' => 'hr@doxainfotech.com',
                'gstin' => '33AAAAA0000A1Z5'
            ];

        return view('admin.hr-letters.print-offer', compact('offer', 'business'));
    }

    public function destroyOffer(HrOfferLetter $offer): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Only Super Admin can delete offer letters.');

        $offer->delete();
        return back()->with('success', "Offer Letter {$offer->reference_no} deleted.");
    }

    // =========================================================================
    // RESIGNATIONS & RELIEVING ACTIONS
    // =========================================================================

    public function storeResignation(Request $request): RedirectResponse
    {
        $isSuperAdmin = auth()->user()->isSuperAdmin();

        $validated = $request->validate([
            'user_id'                     => $isSuperAdmin ? 'required|exists:users,id' : 'nullable',
            'resignation_date'            => 'required|date',
            'requested_last_working_date' => 'required|date|after_or_equal:resignation_date',
            'notice_period_days'          => 'nullable|integer|min:0',
            'reason_category'             => 'required|string|max:100',
            'reason_details'              => 'nullable|string',
            'handover_notes'              => 'nullable|string',
        ]);

        $refNo = 'DOXA-RES-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $targetUserId = $isSuperAdmin ? ($validated['user_id'] ?? auth()->id()) : auth()->id();

        HrResignation::create([
            'reference_no'                => $refNo,
            'user_id'                     => $targetUserId,
            'resignation_date'            => $validated['resignation_date'],
            'requested_last_working_date' => $validated['requested_last_working_date'],
            'notice_period_days'          => $validated['notice_period_days'] ?? 30,
            'reason_category'             => $validated['reason_category'],
            'reason_details'              => $validated['reason_details'],
            'handover_notes'              => $validated['handover_notes'],
            'status'                      => 'SUBMITTED',
            'reviewed_by'                 => $isSuperAdmin ? auth()->id() : null,
        ]);

        return redirect()->route('admin.hr-letters.index', ['tab' => 'resignations'])
            ->with('success', "Resignation application {$refNo} registered successfully.");
    }

    public function updateResignationStatus(Request $request, HrResignation $resignation): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Only Super Admin can review or update resignation status.');

        $validated = $request->validate([
            'status'                     => 'required|in:SUBMITTED,UNDER_REVIEW,APPROVED,RELIEVED,WITHDRAWN,REJECTED',
            'approved_last_working_date' => 'nullable|date',
            'admin_remarks'              => 'nullable|string',
            'deactivate_user'            => 'nullable|boolean',
        ]);

        $resignation->status = $validated['status'];
        if (!empty($validated['approved_last_working_date'])) {
            $resignation->approved_last_working_date = $validated['approved_last_working_date'];
        }
        $resignation->admin_remarks = $validated['admin_remarks'] ?? $resignation->admin_remarks;
        $resignation->reviewed_by = auth()->id();

        if ($validated['status'] === 'RELIEVED' && empty($resignation->relieving_letter_issued_at)) {
            $resignation->relieving_letter_issued_at = now();

            if (!empty($validated['deactivate_user']) && $resignation->user) {
                $resignation->user->update(['is_active' => false]);
            }
        }

        $resignation->save();

        return back()->with('success', "Resignation {$resignation->reference_no} updated to {$resignation->status}.");
    }

    public function printRelieving(HrResignation $resignation): View
    {
        $authUser = auth()->user();
        if (!$authUser->isSuperAdmin()) {
            abort_unless($resignation->user_id === $authUser->id, 403, 'Zero-Trust RBAC: Access Denied to view this relieving letter.');
        }

        $business = Business::find(session('active_business_id', auth()->user()->business_id ?? 1))
            ?? Business::first()
            ?? (object)[
                'name' => 'DOXA INFOTECH PVT LTD',
                'address_line1' => 'Coimbatore Tech Park',
                'city' => 'Coimbatore',
                'state' => 'Tamil Nadu',
                'pincode' => '641001',
                'phone' => '+91 9876543210',
                'email' => 'hr@doxainfotech.com',
                'gstin' => '33AAAAA0000A1Z5'
            ];

        return view('admin.hr-letters.print-relieving', compact('resignation', 'business'));
    }

    public function destroyResignation(HrResignation $resignation): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Only Super Admin can delete resignation records.');

        $resignation->delete();
        return back()->with('success', "Resignation record {$resignation->reference_no} deleted.");
    }

    // =========================================================================
    // INTERN COURSE COMPLETION CERTIFICATES ACTIONS
    // =========================================================================

    public function storeCertificate(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Only Super Admin has authority to issue intern course completion certificates.');

        $validated = $request->validate([
            'intern_user_id'    => 'nullable|exists:users,id',
            'intern_name'       => 'required|string|max:191',
            'intern_email'      => 'nullable|email|max:191',
            'intern_phone'      => 'nullable|string|max:30',
            'course_or_track'   => 'required|string|max:191',
            'start_date'        => 'required|date',
            'end_date'          => 'required|date|after_or_equal:start_date',
            'duration_weeks'    => 'nullable|integer|min:1',
            'performance_grade' => 'nullable|string|max:50',
            'project_title'     => 'nullable|string|max:255',
            'remarks'           => 'nullable|string',
        ]);

        $certNo = 'DOXA-INT-' . date('Y') . '-' . strtoupper(substr(uniqid(), -5));

        HrInternCertificate::create([
            'certificate_no'    => $certNo,
            'intern_user_id'    => $validated['intern_user_id'] ?? null,
            'intern_name'       => $validated['intern_name'],
            'intern_email'      => $validated['intern_email'] ?? null,
            'intern_phone'      => $validated['intern_phone'] ?? null,
            'course_or_track'   => $validated['course_or_track'],
            'start_date'        => $validated['start_date'],
            'end_date'          => $validated['end_date'],
            'duration_weeks'    => $validated['duration_weeks'] ?? 12,
            'performance_grade' => $validated['performance_grade'] ?? 'A (Excellent)',
            'project_title'     => $validated['project_title'] ?? null,
            'remarks'           => $validated['remarks'] ?? null,
            'status'            => 'CERTIFICATE_ISSUED',
            'issued_by'         => auth()->id(),
            'issued_at'         => now(),
        ]);

        return redirect()->route('admin.hr-letters.index', ['tab' => 'certificates'])
            ->with('success', "Intern Course Completion Certificate {$certNo} issued for {$validated['intern_name']}.");
    }

    public function printCertificate(HrInternCertificate $certificate): View
    {
        $authUser = auth()->user();
        if (!$authUser->isSuperAdmin()) {
            abort_unless($certificate->intern_user_id === $authUser->id || $certificate->intern_email === $authUser->email, 403, 'Zero-Trust RBAC: Access Denied to view this certificate.');
        }

        $business = Business::find(session('active_business_id', auth()->user()->business_id ?? 1))
            ?? Business::first()
            ?? (object)[
                'name' => 'DOXA INFOTECH PVT LTD',
                'address_line1' => 'Coimbatore Tech Park',
                'city' => 'Coimbatore',
                'state' => 'Tamil Nadu',
                'pincode' => '641001',
                'phone' => '+91 9876543210',
                'email' => 'hr@doxainfotech.com',
                'gstin' => '33AAAAA0000A1Z5'
            ];

        return view('admin.hr-letters.print-certificate', compact('certificate', 'business'));
    }

    public function destroyCertificate(HrInternCertificate $certificate): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Only Super Admin can delete intern certificates.');

        $certificate->delete();
        return back()->with('success', "Intern Certificate {$certificate->certificate_no} deleted.");
    }
}
