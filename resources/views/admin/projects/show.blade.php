@extends('layouts.admin')

@section('title', 'Project: ' . $project->name)

@section('content')
<!-- Top Action Bar -->
<div class="page-top-action-bar">
    <div class="action-bar-left">
        <a href="{{ route('admin.projects.index') }}" class="btn btn-back">
            <i class="fa-solid fa-arrow-left"></i> Back to Projects
        </a>
    </div>
    <div class="action-bar-right" style="display: flex; align-items: center; gap: 8px;">
        @if(!Auth::user()->isStaff() && !Auth::user()->isIntern())
        <button type="button" class="btn btn-secondary btn-sm" onclick="openEditProjectModal()" style="display: inline-flex; align-items: center; gap: 6px; font-weight: 700; padding: 6px 14px; border-radius: 8px;">
            <i class="fa-solid fa-pen-to-square"></i> Edit Project
        </button>
        @endif
        <span class="badge-custom badge-purple font-mono" style="font-size: 12px;">ID: #PRJ-{{ $project->id }}</span>
    </div>
</div>

<!-- Project Hero Glass Card -->
<div class="form-glass-card" style="margin-bottom: 22px; padding: 22px 26px;">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap;">
        <!-- Left: Project Info -->
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <div class="page-title-icon" style="background: #EEF2FF; color: #6366F1; border-color: #E0E7FF; width: 44px; height: 44px; font-size: 20px;">
                    <i class="fa-solid fa-folder-tree"></i>
                </div>
                <div>
                    <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">
                        {{ $project->name }}
                    </h1>
                </div>
            </div>

            <div style="display: flex; gap: 14px; font-size: 13px; color: #64748B; flex-wrap: wrap; align-items: center;">
                @if($project->project_type === 'product')
                    <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 6px; background: #FAF5FF; color: #7E22CE; border: 1px solid #E9D5FF;">
                        <i class="fa-solid fa-rocket"></i> Product-Based (In-House)
                    </span>
                @else
                    <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 6px; background: #F0F9FF; color: #0284C7; border: 1px solid #BAE6FD;">
                        <i class="fa-solid fa-briefcase"></i> Service-Based (Client)
                    </span>
                @endif

                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-user-tie" style="color: #6366F1;"></i> Client: <strong style="color: #0F172A;">{{ $project->client->name ?? 'Doxa In-House Products' }}</strong>
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-regular fa-calendar" style="color: #F59E0B;"></i> Deadline: <strong style="color: #0F172A;">{{ \Carbon\Carbon::parse($project->deadline)->format('M d, Y') }}</strong>
                </span>
                <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-circle-notch" style="color: #10B981;"></i> Status: 
                    <span class="badge-custom badge-green">{{ $project->status }}</span>
                </span>
                @if($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-size: 12px; font-weight: 700; color: #4F46E5; background: #EEF2FF; padding: 3px 10px; border-radius: 6px; border: 1px solid #C7D2FE;">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Visit Live URL
                    </a>
                @endif
            </div>
        </div>

        <!-- Right: Progress Gauge -->
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 14px 22px; border-radius: 14px; text-align: right; min-width: 180px;">
            <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748B; margin-bottom: 2px;">Milestone Progress</div>
            <div style="font-size: 24px; font-weight: 900; color: #10B981; font-family: 'JetBrains Mono', monospace;">{{ $project->progress_percent }}%</div>
            <div style="width: 100%; height: 7px; background: #E2E8F0; border-radius: 999px; overflow: hidden; margin-top: 6px;">
                <div style="width: {{ $project->progress_percent }}%; height: 100%; background: linear-gradient(90deg, #6366F1, #10B981); border-radius: 999px;"></div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div style="border-top: 1px solid rgba(226, 232, 240, 0.8); padding-top: 16px; margin-top: 18px; display: flex;">
        <div class="project-tab-switcher">
            <button type="button" class="project-tab-btn active" onclick="switchProjectTab('milestones')" id="tab-btn-milestones">
                <i class="fa-solid fa-flag-checkered"></i> 1. Phase Milestones ({{ $project->milestones->count() }})
            </button>
            <button type="button" class="project-tab-btn" onclick="switchProjectTab('tasks')" id="tab-btn-tasks">
                <i class="fa-solid fa-list-check"></i> 2. Sprint Tasks ({{ $project->tasks->count() }})
            </button>
            <button type="button" class="project-tab-btn" onclick="switchProjectTab('bugs')" id="tab-btn-bugs">
                <i class="fa-solid fa-bug"></i> 3. Bugs &amp; QA ({{ $project->bugs->count() }})
            </button>
            <button type="button" class="project-tab-btn" onclick="switchProjectTab('vault')" id="tab-btn-vault">
                <i class="fa-solid fa-key"></i> 4. Links &amp; Vault ({{ $project->credentials->count() }})
            </button>
        </div>
    </div>
</div>

<!-- TAB 1: MILESTONES & PHASE TRACKING -->
<div id="tab-milestones" class="project-tab-content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-timeline" style="color: #6366F1;"></i> IT Lifecycle Milestones &amp; Stage Releases
        </h3>
        @if(!Auth::user()->isStaff() && !Auth::user()->isIntern())
        <button type="button" class="btn btn-primary" onclick="document.getElementById('add-milestone-modal').style.display='flex'">
            <i class="fa-solid fa-plus"></i> Add Custom Milestone
        </button>
        @endif
    </div>

    <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 30px;">
        @forelse($project->milestones as $idx => $m)
        @php
            $isDone = in_array($m->status, ['completed', 'approved']);
            $isInProg = $m->status === 'in_progress';
        @endphp
        <div class="form-glass-card" style="padding: 18px 20px; display: grid; grid-template-columns: 48px 1fr auto; gap: 18px; align-items: center; border-left: 4px solid {{ $isDone ? '#10B981' : ($isInProg ? '#6366F1' : '#CBD5E1') }};">
            <!-- Phase Number Badge -->
            <div style="width: 44px; height: 44px; border-radius: 12px; background: {{ $isDone ? '#ECFDF5' : ($isInProg ? '#EEF2FF' : '#F1F5F9') }}; color: {{ $isDone ? '#10B981' : ($isInProg ? '#6366F1' : '#64748B') }}; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; border: 1px solid {{ $isDone ? '#A7F3D0' : ($isInProg ? '#C7D2FE' : '#E2E8F0') }};">
                @if($isDone)
                    <i class="fa-solid fa-check"></i>
                @else
                    {{ $m->phase_order }}
                @endif
            </div>

            <!-- Milestone Info -->
            <div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px; flex-wrap: wrap;">
                    <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 700; color: #0F172A; margin: 0;">{{ $m->name }}</h4>
                    @php
                        $statusBadges = [
                            'pending'     => ['label' => 'Pending', 'bg' => '#F1F5F9', 'color' => '#475569', 'border' => '#CBD5E1', 'icon' => 'fa-clock'],
                            'in_progress' => ['label' => 'In Progress', 'bg' => '#FAF5FF', 'color' => '#7E22CE', 'border' => '#E9D5FF', 'icon' => 'fa-spinner'],
                            'completed'   => ['label' => 'Completed', 'bg' => '#ECFDF5', 'color' => '#059669', 'border' => '#A7F3D0', 'icon' => 'fa-circle-check'],
                            'approved'    => ['label' => 'Client Approved', 'bg' => '#F0FDFA', 'color' => '#0D9488', 'border' => '#99F6E4', 'icon' => 'fa-award'],
                        ];
                        $badge = $statusBadges[$m->status] ?? $statusBadges['pending'];
                    @endphp
                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 2.5px 8.5px; border-radius: 6px; font-size: 11px; font-weight: 700; background: {{ $badge['bg'] }}; color: {{ $badge['color'] }}; border: 1px solid {{ $badge['border'] }};">
                        <i class="fa-solid {{ $badge['icon'] }}"></i> {{ $badge['label'] }}
                    </span>
                    @if($m->percentage_share > 0)
                    <span class="badge-custom badge-orange" style="font-size: 10.5px;">{{ $m->percentage_share }}% Weight</span>
                    @endif
                </div>
                <p style="font-size: 12.5px; color: #64748B; margin: 0 0 6px 0; line-height: 1.4;">{{ $m->description ?? 'No detailed description.' }}</p>
                
                <div style="display: flex; gap: 16px; font-size: 12px; color: #64748B; flex-wrap: wrap;">
                    @if($m->due_date)
                    <span><i class="fa-regular fa-calendar" style="color: #94A3B8;"></i> Due: <strong>{{ \Carbon\Carbon::parse($m->due_date)->format('M d, Y') }}</strong></span>
                    @endif
                    @if($m->payment_amount > 0)
                    <span style="color: #10B981; font-weight: 700;">
                        <i class="fa-solid fa-money-bill-wave"></i> Release: ₹{{ number_format($m->payment_amount, 2) }}
                        @if($m->is_payment_released)
                            <span style="color: #6366F1; font-weight: 600;">(Invoice #{{ $m->invoice_id ? 'INV-' . $m->invoice_id : 'Generated' }})</span>
                        @endif
                    </span>
                    @endif
                </div>
            </div>

            <!-- Action Controls (Standard Clean Square Buttons) -->
            <div style="display: inline-flex; gap: 6px; align-items: center;">
                @if(!Auth::user()->isStaff() && !Auth::user()->isIntern())
                <button type="button" 
                        class="btn-action-icon" 
                        onclick="openEditMilestoneModal({{ json_encode([
                            'id' => $m->id,
                            'name' => $m->name,
                            'phase_order' => $m->phase_order,
                            'status' => $m->status,
                            'percentage_share' => $m->percentage_share,
                            'payment_amount' => $m->payment_amount,
                            'due_date' => $m->due_date ? \Carbon\Carbon::parse($m->due_date)->format('Y-m-d') : '',
                            'description' => $m->description ?? '',
                            'is_payment_released' => (bool)$m->is_payment_released,
                            'has_invoice' => (bool)$m->invoice_id,
                            'update_url' => route('admin.projects.milestones.update', [$project, $m])
                        ]) }})" 
                        style="width: 34px; height: 34px; border-radius: 8px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" 
                        title="Edit Milestone Details &amp; Status">
                    <i class="fa-solid fa-pen-to-square" style="font-size: 13px;"></i>
                </button>

                <form method="POST" action="{{ route('admin.projects.milestones.destroy', [$project, $m]) }}" onsubmit="return confirm('Are you sure you want to permanently delete milestone \'{{ addslashes($m->name) }}\'?');" style="margin: 0; display: inline-flex;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-action-icon" style="width: 34px; height: 34px; border-radius: 8px; background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="Delete Milestone">
                        <i class="fa-solid fa-trash-can" style="font-size: 13px;"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="form-glass-card" style="text-align: center; padding: 40px 20px;">
            <div class="empty-icon-circle empty-icon-blue" style="margin: 0 auto 12px auto; width: 44px; height: 44px; font-size: 18px;">
                <i class="fa-solid fa-flag-checkered"></i>
            </div>
            <div class="empty-title">No milestones defined yet</div>
            <div class="empty-desc">Create phased delivery checkpoints and stage payment releases.</div>
            <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('add-milestone-modal').style.display='flex'">
                <i class="fa-solid fa-plus"></i> Add First Milestone
            </button>
        </div>
        @endforelse
    </div>
</div>

<!-- TAB 2: SPRINT TASKS -->
<div id="tab-tasks" class="project-tab-content" style="display: none;">
    @if(!Auth::user()->isStaff() && !Auth::user()->isIntern())
    <!-- Task Creation Form Card -->
    <div class="form-glass-card" style="margin-bottom: 22px;">
        <div class="form-card-header">
            <div class="form-card-icon" style="background: #EEF2FF; color: #6366F1;">
                <i class="fa-solid fa-plus"></i>
            </div>
            <h3 class="form-card-title">Add Task to Developer Sprint</h3>
        </div>
        <div class="form-card-body">
            <form method="POST" action="{{ route('admin.projects.tasks.store', $project) }}">
                @csrf
                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Task Title <span class="required-star">*</span></label>
                        <div class="input-with-icon-wrap">
                            <i class="fa-solid fa-list-check input-icon-left"></i>
                            <input type="text" name="title" class="form-control-custom" placeholder="e.g. Build Payment Gateway Webhook" required>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Assign Staff / Developer / Intern <span class="required-star">*</span></label>
                        <div class="select-with-icon-wrap">
                            <i class="fa-solid fa-user-ninja input-icon-left"></i>
                            <select name="assigned_to" class="form-select-custom" required>
                                <option value="">-- Choose Assigned Person --</option>
                                @if(isset($heads) && $heads->count())
                                    <optgroup label="👑 Department Heads">
                                        @foreach($heads as $h)
                                            <option value="{{ $h->id }}">{{ $h->name }} ({{ ucwords(str_replace('_', ' ', $h->role)) }})</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if(isset($staffList) && $staffList->count())
                                    <optgroup label="💼 Staff Members">
                                        @foreach($staffList as $st)
                                            <option value="{{ $st->id }}">{{ $st->name }} ({{ ucwords(str_replace('_', ' ', $st->role)) }})</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if(isset($internList) && $internList->count())
                                    <optgroup label="🎓 Interns">
                                        @foreach($internList as $in)
                                            <option value="{{ $in->id }}">{{ $in->name }} (Intern)</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                                @if(isset($adminList) && $adminList->count())
                                    <optgroup label="⚡ Management & Admin">
                                        @foreach($adminList as $adm)
                                            <option value="{{ $adm->id }}">{{ $adm->name }} ({{ ucwords(str_replace('_', ' ', $adm->role)) }})</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                            <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Priority</label>
                        <div class="select-with-icon-wrap">
                            <i class="fa-solid fa-flag input-icon-left"></i>
                            <select name="priority" class="form-select-custom">
                                <option value="LOW">Low</option>
                                <option value="MEDIUM" selected>Medium</option>
                                <option value="HIGH">High</option>
                                <option value="URGENT">Urgent</option>
                            </select>
                            <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Due Date</label>
                        <div class="input-with-icon-wrap">
                            <i class="fa-regular fa-calendar input-icon-left"></i>
                            <input type="date" name="due_date" class="form-control-custom font-mono" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i> Create Sprint Task
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Tasks Table -->
    <div class="doxa-table-container">
        <div class="table-responsive-wrapper">
            <table class="doxa-table">
                <thead>
                    <tr>
                        <th>Task Title</th>
                        <th>Developer</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Est. Hours</th>
                        <th>Due Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->tasks as $t)
                    <tr>
                        <td><strong style="color: #0F172A;">{{ $t->title }}</strong></td>
                        <td>
                            <span style="color: #2563EB; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-user-ninja mr-1"></i> {{ $t->assignedUser->name ?? 'Unassigned' }}
                                @if($t->assignedUser)
                                    <span class="badge-pill badge-pill-slate" style="font-size: 10px; font-weight: 600; padding: 2px 7px;">
                                        {{ ucwords(str_replace('_', ' ', $t->assignedUser->role)) }}
                                    </span>
                                @endif
                            </span>
                        </td>
                        <td>
                            @if($t->priority === 'URGENT') <span class="badge-custom badge-red">URGENT</span>
                            @elseif($t->priority === 'HIGH') <span class="badge-custom badge-orange">HIGH</span>
                            @else <span class="badge-custom badge-purple">{{ $t->priority }}</span> @endif
                        </td>
                        <td><span class="badge-custom badge-green">{{ $t->status }}</span></td>
                        <td class="font-mono" style="color: #64748B;">{{ $t->estimated_hours }}h</td>
                        <td class="font-mono" style="font-size: 12px; color: #475569;">{{ \Carbon\Carbon::parse($t->due_date)->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="table-empty-row">
                            <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                            No sprint tasks created yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TAB 3: BUGS & DEFECTS -->
<div id="tab-bugs" class="project-tab-content" style="display: none;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-bug" style="color: #EF4444;"></i> Quality Assurance &amp; Client Defect Log
        </h3>
        <a href="{{ route('admin.bugs.create', ['project_id' => $project->id]) }}" class="btn btn-danger">
            <i class="fa-solid fa-plus"></i> Report New Bug
        </a>
    </div>

    <div class="doxa-table-container">
        <div class="table-responsive-wrapper">
            <table class="doxa-table">
                <thead>
                    <tr>
                        <th>Bug Title</th>
                        <th>Severity</th>
                        <th>Environment</th>
                        <th>Reported By</th>
                        <th>Assignee</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->bugs as $bug)
                    <tr>
                        <td>
                            <a href="{{ route('admin.bugs.show', $bug) }}" class="table-user-name">
                                #BUG-{{ $bug->id }}: {{ $bug->title }}
                            </a>
                        </td>
                        <td>
                            @if($bug->severity === 'critical') <span class="badge-custom badge-red">CRITICAL</span>
                            @elseif($bug->severity === 'major') <span class="badge-custom badge-orange">MAJOR</span>
                            @else <span class="badge-custom badge-purple">{{ strtoupper($bug->severity) }}</span> @endif
                        </td>
                        <td><span class="stage-pill-custom">{{ strtoupper($bug->environment) }}</span></td>
                        <td style="font-size: 12px; color: #64748B;">{{ $bug->reporter->name ?? 'QA' }}</td>
                        <td style="font-size: 12px; color: #2563EB; font-weight: 600;">{{ $bug->assignee->name ?? 'Unassigned' }}</td>
                        <td><span class="badge-custom badge-green">{{ strtoupper(str_replace('_', ' ', $bug->status)) }}</span></td>
                        <td>
                            <a href="{{ route('admin.bugs.show', $bug) }}" class="btn-table-dial" style="text-decoration: none !important;">View &amp; Fix</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="table-empty-row">
                            <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                            Zero bugs logged! All systems green.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TAB 4: CREDENTIALS & LINKS VAULT -->
<div id="tab-vault" class="project-tab-content" style="display: none;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <div>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-vault" style="color: #F59E0B;"></i> Project Links &amp; Encrypted Credentials Vault
            </h3>
            <p style="font-size: 12.5px; color: #64748B; margin: 2px 0 0 0;">
                Figma URLs, GitHub repos, Staging demo links, APK builds, and encrypted server logins.
            </p>
        </div>
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('add-cred-modal').style.display='flex'">
            <i class="fa-solid fa-plus"></i> Add Entry to Vault
        </button>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px; margin-bottom: 24px;">
        @forelse($project->credentials as $cred)
        <div class="form-glass-card" style="padding: 16px 18px; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                <div>
                    <span class="badge-custom badge-purple" style="font-size: 10px; margin-bottom: 4px;">
                        {{ $cred->category }}
                    </span>
                    <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14.5px; font-weight: 700; color: #0F172A; margin: 0;">{{ $cred->title }}</h4>
                </div>
                <form method="POST" action="{{ route('admin.projects.credentials.destroy', [$project, $cred]) }}" onsubmit="return confirm('Delete this credential entry?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #EF4444; cursor: pointer; font-size: 13px;" title="Delete"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>

            @if($cred->url_or_host)
            <div style="margin-bottom: 8px;">
                <a href="{{ $cred->url_or_host }}" target="_blank" style="color: #2563EB; font-size: 12px; word-break: break-all; display: inline-flex; align-items: center; gap: 4px; text-decoration: none;">
                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i> {{ $cred->url_or_host }}
                </a>
            </div>
            @endif

            @if($cred->username_or_key)
            <div style="font-size: 12px; color: #64748B; margin-bottom: 4px;">
                Username / ID: <strong style="color: #0F172A; font-family: 'JetBrains Mono', monospace;">{{ $cred->username_or_key }}</strong>
                <button type="button" onclick="navigator.clipboard.writeText('{{ $cred->username_or_key }}'); alert('Copied Username!')" style="background: none; border: none; color: #94A3B8; cursor: pointer; margin-left: 4px;"><i class="fa-regular fa-copy"></i></button>
            </div>
            @endif

            @if($cred->encrypted_password_or_token)
            <div style="font-size: 12px; color: #64748B; margin-bottom: 4px;">
                Password / Key: 
                <span style="font-family: 'JetBrains Mono', monospace; color: #10B981; font-weight: 700;" id="pass-{{ $cred->id }}">••••••••••••</span>
                <button type="button" onclick="togglePass('{{ $cred->id }}', '{{ addslashes($cred->decrypted_password) }}')" style="background: none; border: none; color: #94A3B8; cursor: pointer; margin-left: 4px;" title="Show/Hide"><i class="fa-solid fa-eye"></i></button>
                <button type="button" onclick="navigator.clipboard.writeText('{{ addslashes($cred->decrypted_password) }}'); alert('Copied Password!')" style="background: none; border: none; color: #94A3B8; cursor: pointer; margin-left: 2px;" title="Copy"><i class="fa-regular fa-copy"></i></button>
            </div>
            @endif

            @if($cred->notes)
            <div style="font-size: 11.5px; color: #64748B; background: #F8FAFC; border: 1px solid #E2E8F0; padding: 6px 10px; border-radius: 8px; margin-top: 8px;">
                {{ $cred->notes }}
            </div>
            @endif
        </div>
        @empty
        <div class="form-glass-card" style="grid-column: 1 / -1; text-align: center; padding: 40px 20px;">
            <div class="empty-icon-circle empty-icon-orange" style="margin: 0 auto 12px auto; width: 44px; height: 44px; font-size: 18px;">
                <i class="fa-solid fa-vault"></i>
            </div>
            <div class="empty-title">No credentials or links added to Vault</div>
            <div class="empty-desc">Safely store encrypted tokens, Figma boards, and GitHub repos.</div>
        </div>
        @endforelse
    </div>
</div>

<!-- Add Milestone Modal -->
<div id="add-milestone-modal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); z-index: 999; align-items: center; justify-content: center; backdrop-filter: blur(6px);">
    <div class="form-glass-card" style="width: 500px; padding: 24px; box-shadow: 0 20px 45px rgba(0,0,0,0.15);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 12px;">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 700; color: #0F172A; margin: 0;">Add Project Milestone</h3>
            <button type="button" onclick="document.getElementById('add-milestone-modal').style.display='none'" style="background: none; border: none; color: #94A3B8; font-size: 20px; cursor: pointer;">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.projects.milestones.store', $project) }}" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            <div class="form-group-custom">
                <label class="form-label-custom">Milestone Name <span class="required-star">*</span></label>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-flag-checkered input-icon-left"></i>
                    <input type="text" name="name" class="form-control-custom" placeholder="e.g. Phase 2: Core Architecture &amp; Database" required>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Phase Order #</label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">#</span>
                        <input type="number" name="phase_order" class="form-control-custom font-mono" value="{{ ($project->milestones->max('phase_order') ?? 0) + 1 }}" required>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Payment Amount (₹)</label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                        <input type="number" step="0.01" name="payment_amount" class="form-control-custom font-mono" value="0">
                    </div>
                </div>
            </div>
            <div class="form-group-custom">
                <label class="form-label-custom">Target Due Date</label>
                <div class="input-with-icon-wrap">
                    <i class="fa-regular fa-calendar input-icon-left"></i>
                    <input type="date" name="due_date" class="form-control-custom font-mono">
                </div>
            </div>
            <div class="form-group-custom">
                <label class="form-label-custom">Description</label>
                <textarea name="description" class="form-textarea-custom" rows="2" placeholder="Key deliverables and scope..."></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('add-milestone-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Milestone</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Credential Modal -->
<div id="add-cred-modal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); z-index: 999; align-items: center; justify-content: center; backdrop-filter: blur(6px);">
    <div class="form-glass-card" style="width: 520px; padding: 24px; box-shadow: 0 20px 45px rgba(0,0,0,0.15);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 12px;">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 700; color: #0F172A; margin: 0;">Add to Encrypted Vault</h3>
            <button type="button" onclick="document.getElementById('add-cred-modal').style.display='none'" style="background: none; border: none; color: #94A3B8; font-size: 20px; cursor: pointer;">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.projects.credentials.store', $project) }}" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Title <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-key input-icon-left"></i>
                        <input type="text" name="title" class="form-control-custom" placeholder="e.g. Figma UI, GitHub, AWS" required>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Category</label>
                    <div class="select-with-icon-wrap">
                        <select name="category" class="form-select-custom no-icon">
                            <option value="design">Design (Figma)</option>
                            <option value="repository">Git Repo</option>
                            <option value="staging">Staging Demo</option>
                            <option value="production">Production</option>
                            <option value="credentials">Credentials / DB</option>
                            <option value="build_files">APK / Builds</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
            </div>
            <div class="form-group-custom">
                <label class="form-label-custom">URL / Host</label>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-link input-icon-left"></i>
                    <input type="text" name="url_or_host" class="form-control-custom font-mono" placeholder="https://figma.com/... or https://github.com/...">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Username / API Key</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-user input-icon-left"></i>
                        <input type="text" name="username_or_key" class="form-control-custom font-mono" placeholder="admin@domain.com">
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Password / Secret</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-solid fa-lock input-icon-left"></i>
                        <input type="text" name="password_or_token" class="form-control-custom font-mono" placeholder="Secret / Token">
                    </div>
                </div>
            </div>
            <div class="form-group-custom">
                <label class="form-label-custom">Notes</label>
                <textarea name="notes" class="form-textarea-custom" rows="2" placeholder="Access instructions..."></textarea>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('add-cred-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #F59E0B, #D97706); border-color: #D97706;">Encrypt &amp; Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Milestone Modal -->
<div id="edit-milestone-modal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); z-index: 999; align-items: center; justify-content: center; backdrop-filter: blur(6px);">
    <div class="form-glass-card" style="width: 520px; max-width: 95vw; max-height: 90vh; overflow-y: auto; padding: 24px; box-shadow: 0 20px 45px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 34px; height: 34px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 700; color: #0F172A; margin: 0;">Edit Milestone Details &amp; Status</h3>
            </div>
            <button type="button" onclick="document.getElementById('edit-milestone-modal').style.display='none'" style="background: none; border: none; color: #94A3B8; font-size: 22px; cursor: pointer; line-height: 1;">&times;</button>
        </div>
        <form id="edit-milestone-form" method="POST" action="" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            @method('PATCH')
            <div class="form-group-custom">
                <label class="form-label-custom">Milestone Name <span class="required-star">*</span></label>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-flag-checkered input-icon-left"></i>
                    <input type="text" id="edit-m-name" name="name" class="form-control-custom" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Status <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <select id="edit-m-status" name="status" class="form-select-custom no-icon" required>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="approved">Client Approved</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Phase Order #</label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">#</span>
                        <input type="number" id="edit-m-phase-order" name="phase_order" class="form-control-custom font-mono" required>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Weight Percentage (%)</label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">%</span>
                        <input type="number" step="0.01" id="edit-m-weight" name="percentage_share" class="form-control-custom font-mono">
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Payment Amount (₹)</label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">₹</span>
                        <input type="number" step="0.01" id="edit-m-amount" name="payment_amount" class="form-control-custom font-mono">
                    </div>
                </div>
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom">Target Due Date</label>
                <div class="input-with-icon-wrap">
                    <i class="fa-regular fa-calendar input-icon-left"></i>
                    <input type="date" id="edit-m-due-date" name="due_date" class="form-control-custom font-mono">
                </div>
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom">Description</label>
                <textarea id="edit-m-desc" name="description" class="form-textarea-custom" rows="2" placeholder="Key deliverables..."></textarea>
            </div>

            @if($project->client_id)
            <div id="edit-m-invoice-wrap" style="display: none; padding: 10px 14px; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 8px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: #065F46; cursor: pointer; margin: 0; font-weight: 600;">
                    <input type="checkbox" name="create_invoice" value="1" style="accent-color: #10B981; width: 16px; height: 16px;">
                    <span>Auto-generate and release client Tax Invoice upon completion</span>
                </label>
            </div>
            @endif

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px; border-top: 1px solid #E2E8F0; padding-top: 12px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('edit-milestone-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background: #4F46E5; border-color: #4F46E5;">
                    <i class="fa-solid fa-check"></i> Update Milestone
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Project Modal -->
<div id="edit-project-modal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); z-index: 999; align-items: center; justify-content: center; backdrop-filter: blur(6px);">
    <div class="form-glass-card" style="width: 580px; max-width: 95vw; max-height: 90vh; overflow-y: auto; padding: 24px; box-shadow: 0 20px 45px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 34px; height: 34px; border-radius: 8px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="fa-solid fa-folder-tree"></i>
                </div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 700; color: #0F172A; margin: 0;">Edit Project: {{ $project->name }}</h3>
            </div>
            <button type="button" onclick="document.getElementById('edit-project-modal').style.display='none'" style="background: none; border: none; color: #94A3B8; font-size: 22px; cursor: pointer; line-height: 1;">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.projects.update', $project) }}" style="display: flex; flex-direction: column; gap: 14px;">
            @csrf
            @method('PUT')
            <div class="form-group-custom">
                <label class="form-label-custom">Project Name <span class="required-star">*</span></label>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-folder-tree input-icon-left"></i>
                    <input type="text" name="name" class="form-control-custom" value="{{ $project->name }}" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Project Type <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <select name="project_type" class="form-select-custom no-icon" required>
                            <option value="service" {{ $project->project_type === 'service' ? 'selected' : '' }}>Service-Based (Client)</option>
                            <option value="product" {{ $project->project_type === 'product' ? 'selected' : '' }}>Product-Based (In-House)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Platform Type</label>
                    <div class="select-with-icon-wrap">
                        <select name="platform_type" class="form-select-custom no-icon">
                            <option value="web" {{ $project->platform_type === 'web' ? 'selected' : '' }}>Web App</option>
                            <option value="mobile_app" {{ $project->platform_type === 'mobile_app' ? 'selected' : '' }}>Mobile App</option>
                            <option value="ecosystem" {{ $project->platform_type === 'ecosystem' ? 'selected' : '' }}>Ecosystem</option>
                            <option value="saas" {{ $project->platform_type === 'saas' ? 'selected' : '' }}>SaaS Software</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom">Client / Organization</label>
                <div class="select-with-icon-wrap">
                    <select name="client_id" class="form-select-custom no-icon">
                        <option value="">-- Internal / Doxa In-House --</option>
                        @if(isset($clients))
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}" {{ $project->client_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        @endif
                    </select>
                    <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Start Date</label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar input-icon-left"></i>
                        <input type="date" name="start_date" class="form-control-custom font-mono" value="{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '' }}" required>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Deadline <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-calendar-check input-icon-left"></i>
                        <input type="date" name="deadline" class="form-control-custom font-mono" value="{{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('Y-m-d') : '' }}" required>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Project Status</label>
                    <div class="select-with-icon-wrap">
                        <select name="status" class="form-select-custom no-icon">
                            <option value="IN_PROGRESS" {{ $project->status === 'IN_PROGRESS' ? 'selected' : '' }}>IN PROGRESS</option>
                            <option value="COMPLETED" {{ $project->status === 'COMPLETED' ? 'selected' : '' }}>COMPLETED</option>
                            <option value="ON_HOLD" {{ $project->status === 'ON_HOLD' ? 'selected' : '' }}>ON HOLD</option>
                            <option value="CANCELLED" {{ $project->status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-custom">Progress Percent (%)</label>
                    <div class="input-with-icon-wrap">
                        <span class="input-icon-left font-mono" style="font-weight: 700;">%</span>
                        <input type="number" min="0" max="100" name="progress_percent" class="form-control-custom font-mono" value="{{ $project->progress_percent }}">
                    </div>
                </div>
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom">Live Website / App URL</label>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-link input-icon-left"></i>
                    <input type="url" name="live_url" class="form-control-custom font-mono" placeholder="https://example.com" value="{{ $project->live_url }}">
                </div>
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom">Description</label>
                <textarea name="description" class="form-textarea-custom" rows="3" placeholder="Project overview, client requirements...">{{ $project->description }}</textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px; border-top: 1px solid #E2E8F0; padding-top: 12px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('edit-project-modal').style.display='none'">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background: #4F46E5; border-color: #4F46E5;">
                    <i class="fa-solid fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchProjectTab(tabName) {
        document.querySelectorAll('.project-tab-content').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.project-tab-btn').forEach(btn => btn.classList.remove('active'));

        const target = document.getElementById('tab-' + tabName);
        const btn = document.getElementById('tab-btn-' + tabName);
        if (target) target.style.display = 'block';
        if (btn) btn.classList.add('active');
    }

    function togglePass(id, decrypted) {
        const el = document.getElementById('pass-' + id);
        if (el.innerText === '••••••••••••') {
            el.innerText = decrypted;
        } else {
            el.innerText = '••••••••••••';
        }
    }
    function openEditMilestoneModal(data) {
        document.getElementById('edit-milestone-form').action = data.update_url;
        document.getElementById('edit-m-name').value = data.name || '';
        document.getElementById('edit-m-status').value = data.status || 'pending';
        document.getElementById('edit-m-phase-order').value = data.phase_order || '1';
        document.getElementById('edit-m-weight').value = data.percentage_share || '0';
        document.getElementById('edit-m-amount').value = data.payment_amount || '0';
        document.getElementById('edit-m-due-date').value = data.due_date || '';
        document.getElementById('edit-m-desc').value = data.description || '';

        const invWrap = document.getElementById('edit-m-invoice-wrap');
        if (invWrap) {
            if (parseFloat(data.payment_amount) > 0 && !data.is_payment_released) {
                invWrap.style.display = 'block';
            } else {
                invWrap.style.display = 'none';
            }
        }

        document.getElementById('edit-milestone-modal').style.display = 'flex';
    }

    function openEditProjectModal() {
        document.getElementById('edit-project-modal').style.display = 'flex';
    }

    // Close modals on escape key or clicking backdrop
    window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const m1 = document.getElementById('edit-milestone-modal');
            const m2 = document.getElementById('edit-project-modal');
            const m3 = document.getElementById('add-milestone-modal');
            const m4 = document.getElementById('add-cred-modal');
            if (m1) m1.style.display = 'none';
            if (m2) m2.style.display = 'none';
            if (m3) m3.style.display = 'none';
            if (m4) m4.style.display = 'none';
        }
    });

    ['edit-milestone-modal', 'edit-project-modal', 'add-milestone-modal', 'add-cred-modal'].forEach(function(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });
        }
    });
</script>
@endsection
