@extends('layouts.admin')

@section('title', 'Raise Support Ticket')

@section('content')
<!-- Page Header -->
<div class="form-page-header">
    <div class="form-header-left">
        <div class="page-title-icon">
            <i class="fa-solid fa-ticket"></i>
        </div>
        <div class="form-title-wrap">
            <h1 class="form-main-title">Raise Client Support &amp; Maintenance Ticket</h1>
        </div>
    </div>
    <div class="form-header-actions">
        <a href="{{ route('admin.tickets.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-xmark"></i> Cancel
        </a>
        <button type="button" class="btn-form-submit" onclick="document.getElementById('ticketCreateForm').submit()">
            <i class="fa-solid fa-paper-plane"></i> Submit Ticket
        </button>
    </div>
</div>

<form action="{{ route('admin.tickets.store') }}" method="POST" enctype="multipart/form-data" id="ticketCreateForm">
    @csrf

    <!-- 3-Column Top Grid -->
    <div class="form-3col-grid">
        <!-- Column 1: Client & Project Context -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-regular fa-building"></i>
                </div>
                <h3 class="form-card-title">Entity &amp; Project Mapping</h3>
            </div>
            <div class="form-card-body">
                <!-- Client -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="client_id">Client Profile (Optional)</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-regular fa-user input-icon-left"></i>
                        <select name="client_id" id="client_id" class="form-select-custom">
                            <option value="">-- Choose Client --</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->company_name ?? $c->client_code }})</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Associated Project -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="project_id">Associated Project</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-diagram-project input-icon-left"></i>
                        <select name="project_id" id="project_id" class="form-select-custom">
                            <option value="">-- Select Project (If Applicable) --</option>
                            @foreach($projects as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <div class="form-info-card-blue">
                    <i class="fa-solid fa-circle-info form-info-icon-blue"></i>
                    <div class="form-info-content-blue">
                        Linking a client or project ensures SLA resolution metrics appear on client reports.
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2: Classification & SLA Priority -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <h3 class="form-card-title">Classification &amp; SLA</h3>
            </div>
            <div class="form-card-body">
                <!-- Category -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="category">Ticket Category <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-layer-group input-icon-left"></i>
                        <select name="category" id="category" class="form-select-custom" required>
                            <option value="server_issue">Server / Cloud Infrastructure Issue</option>
                            <option value="bug">Software Bug / Glitch</option>
                            <option value="change_request">Feature / Change Request</option>
                            <option value="payment">Payment / Invoicing Question</option>
                            <option value="question" selected>General Inquiry</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Priority -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="priority">Priority &amp; SLA Target <span class="required-star">*</span></label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-solid fa-fire input-icon-left" style="color: #EF4444;"></i>
                        <select name="priority" id="priority" class="form-select-custom" required>
                            <option value="urgent">🔥 Urgent (4 Hours SLA)</option>
                            <option value="high">⚡ High (24 Hours SLA)</option>
                            <option value="medium" selected>⚠️ Medium (48 Hours SLA)</option>
                            <option value="low">❄️ Low (72 Hours SLA)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>

                <!-- Assign Staff / Engineer -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="assigned_to_id">Assign Support Engineer</label>
                    <div class="select-with-icon-wrap">
                        <i class="fa-regular fa-user-gear input-icon-left"></i>
                        <select name="assigned_to_id" id="assigned_to_id" class="form-select-custom">
                            <option value="">-- Unassigned (Open Queue) --</option>
                            @foreach($developers as $dev)
                                <option value="{{ $dev->id }}" {{ old('assigned_to_id') == $dev->id ? 'selected' : '' }}>
                                    {{ $dev->name }} ({{ $dev->role_display_name }})
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 3: Attachment & SLA Summary -->
        <div class="form-glass-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fa-solid fa-paperclip"></i>
                </div>
                <h3 class="form-card-title">Attachment &amp; Logs</h3>
            </div>
            <div class="form-card-body">
                <!-- File Upload -->
                <div class="form-group-custom">
                    <label class="form-label-custom" for="attachment">Attachment (Screenshot / Log file)</label>
                    <input type="file" name="attachment" id="attachment" class="form-control-custom no-icon">
                </div>

                <div class="form-info-card-blue" style="margin-top: 10px;">
                    <i class="fa-solid fa-shield-halved form-info-icon-blue"></i>
                    <div class="form-info-content-blue">
                        <strong>Live SLA Guarantee</strong><br>
                        Once submitted, automated escalation notifications will ping the assigned engineer via Discord / Telegram / WhatsApp.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width Card: Subject & Description Details -->
    <div class="form-glass-card form-full-card">
        <div class="form-card-header">
            <div class="form-card-icon">
                <i class="fa-regular fa-comment-dots"></i>
            </div>
            <h3 class="form-card-title">Ticket Subject &amp; Detailed Inquiry</h3>
        </div>
        <div class="form-card-body">
            <!-- Ticket Subject -->
            <div class="form-group-custom">
                <label class="form-label-custom" for="subject">Ticket Subject / Summary <span class="required-star">*</span></label>
                <div class="input-with-icon-wrap">
                    <i class="fa-solid fa-heading input-icon-left"></i>
                    <input type="text" name="subject" id="subject" class="form-control-custom" placeholder="e.g. Server storage 90% full, need AWS EBS volume expansion" required>
                </div>
            </div>

            <!-- Description -->
            <div class="form-group-custom" style="margin-top: 12px;">
                <label class="form-label-custom" for="description">Issue Details &amp; Request Description <span class="required-star">*</span></label>
                <div class="textarea-counter-wrap">
                    <textarea name="description" id="description" class="form-textarea-custom" rows="5" placeholder="Provide complete details of the issue, error logs, or request..." maxlength="1000" oninput="document.getElementById('descCharCount').innerText = this.value.length + ' / 1000'" required></textarea>
                    <span class="char-counter-text" id="descCharCount">0 / 1000</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="form-bottom-actions">
        <a href="{{ route('admin.tickets.index') }}" class="btn-form-cancel">
            <i class="fa-solid fa-arrow-left"></i> Cancel &amp; Back
        </a>
        <button type="submit" class="btn-form-submit">
            <i class="fa-solid fa-ticket"></i> Submit Ticket
        </button>
    </div>
</form>
@endsection
