@extends('layouts.admin')

@section('title', 'Create New Role')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Top Header -->
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">Create New Role</h1>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
            <a href="{{ route('admin.roles.index') }}" style="background: #F1F5F9; color: #475569; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 18px; text-decoration: none;">
                Cancel
            </a>
            <button type="submit" form="createRoleForm" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 10px; padding: 10px 24px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);">
                <i class="fa-solid fa-check"></i> Save Role
            </button>
        </div>
    </div>

    @if($errors->any())
    <div style="background: #FEF2F2; border: 1px solid #FCA5A5; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; color: #991B1B;">
        <div style="font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-triangle-exclamation"></i> Please fix the following errors:
        </div>
        <ul style="margin: 0; padding-left: 20px; font-size: 13px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form id="createRoleForm" method="POST" action="{{ route('admin.roles.store') }}">
        @csrf

        <div style="display: grid; grid-template-columns: 360px 1fr; gap: 24px; align-items: start;">
            <!-- Left Column: Role Details -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-sliders" style="color: #6366F1;"></i> Role Information
                </h3>

                <!-- Name -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Role Name <span style="color: #EF4444;">*</span>
                    </label>
                    <input type="text" id="role_name" name="name" value="{{ old('name') }}" required placeholder="e.g. Senior Billing Executive" style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none;" oninput="updateSlugPreview(this.value)">
                </div>

                <!-- Slug -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Slug Identifier
                    </label>
                    <input type="text" id="role_slug" name="slug" value="{{ old('slug') }}" placeholder="auto-generated-from-name" style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; font-family: monospace; outline: none; background: #F8FAFC;">
                    <span style="font-size: 11px; color: #94A3B8; margin-top: 4px; display: block;">Leave blank to auto-slugify.</span>
                </div>

                <!-- Team -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Assigned Team Scope
                    </label>
                    <select name="team_id" style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; background: #FFFFFF;">
                        <option value="">-- Global / No Specific Team --</option>
                        @foreach($teams as $t)
                            <option value="{{ $t->id }}" {{ old('team_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Status <span style="color: #EF4444;">*</span>
                    </label>
                    <select name="status" required style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; background: #FFFFFF;">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Description -->
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Description
                    </label>
                    <textarea name="description" rows="3" placeholder="Briefly describe the responsibilities of this role..." style="width: 100%; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; resize: vertical;">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Right Column: Permission Matrix -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-key" style="color: #6366F1;"></i> Module Permissions Matrix
                        </h3>
                        <p style="font-size: 12.5px; color: #64748B; margin: 3px 0 0 0;">Check individual actions or select entire modules.</p>
                    </div>

                    @if($canAssignPermissions)
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <button type="button" onclick="toggleAllGlobal(true)" style="background: #EEF2FF; color: #4F46E5; font-size: 11.5px; font-weight: 700; border: 1px solid #C7D2FE; border-radius: 6px; padding: 6px 12px; cursor: pointer;">
                            Select All
                        </button>
                        <button type="button" onclick="toggleAllGlobal(false)" style="background: #F1F5F9; color: #64748B; font-size: 11.5px; font-weight: 700; border: 1px solid #E2E8F0; border-radius: 6px; padding: 6px 12px; cursor: pointer;">
                            Unselect All
                        </button>
                    </div>
                    @endif
                </div>

                @if(!$canAssignPermissions)
                <div style="background: #FEF3C7; border: 1px solid #FDE68A; border-radius: 10px; padding: 12px 16px; margin-bottom: 18px; color: #92400E; font-size: 12.5px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-shield-halved" style="font-size: 16px;"></i>
                    <span><strong>Security Note:</strong> You have permission to create the role record, but you lack <code>role.assign-permission</code> authority. Permission assignments are locked.</span>
                </div>
                @endif

                <!-- Real-time Filter -->
                <div style="margin-bottom: 20px; position: relative;">
                    <i class="fa-solid fa-filter" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 12px;"></i>
                    <input type="text" id="permissionFilterInput" placeholder="Filter permissions by module or action name..." onkeyup="filterPermissions(this.value)" style="width: 100%; padding: 8px 14px 8px 34px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; outline: none; background: #FAFAFA;">
                </div>

                <!-- Grouped Modules Grid -->
                <div style="display: flex; flex-direction: column; gap: 16px;" id="permissionsGrid">
                    @foreach($permissionsByModule as $moduleName => $permissions)
                    <div class="permission-module-card" data-module="{{ strtolower($moduleName) }}" style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; transition: all 0.2s ease;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; border-bottom: 1px solid #E2E8F0; padding-bottom: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="background: #EEF2FF; color: #4F46E5; width: 26px; height: 26px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;">
                                    {{ substr(strtoupper($moduleName), 0, 2) }}
                                </span>
                                <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 800; color: #0F172A; margin: 0; text-transform: uppercase; letter-spacing: 0.04em;">
                                    {{ $moduleName }}
                                </h4>
                                <span style="background: #E2E8F0; color: #475569; font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 9999px;">
                                    {{ $permissions->count() }}
                                </span>
                            </div>

                            @if($canAssignPermissions)
                            <div style="display: flex; gap: 6px;">
                                <button type="button" onclick="toggleModule('{{ Str::slug($moduleName) }}', true)" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #4F46E5; font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 4px; cursor: pointer;">
                                    Select All
                                </button>
                                <button type="button" onclick="toggleModule('{{ Str::slug($moduleName) }}', false)" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #64748B; font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 4px; cursor: pointer;">
                                    Unselect
                                </button>
                            </div>
                            @endif
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 10px;">
                            @foreach($permissions as $perm)
                            <label style="display: flex; align-items: flex-start; gap: 8px; padding: 6px 8px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; cursor: {{ $canAssignPermissions ? 'pointer' : 'not-allowed' }}; user-select: none; transition: border-color 0.15s;" class="permission-item-label">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="perm-chk perm-chk-{{ Str::slug($moduleName) }}" {{ (is_array(old('permissions')) && in_array($perm->id, old('permissions'))) ? 'checked' : '' }} {{ !$canAssignPermissions ? 'disabled' : '' }} style="margin-top: 3px; accent-color: #4F46E5; width: 15px; height: 15px;">
                                <div>
                                    <div style="font-size: 12px; font-weight: 700; color: #1E293B; line-height: 1.3;">
                                        {{ $perm->name }}
                                    </div>
                                    <div style="font-size: 10.5px; font-family: monospace; color: #64748B;">
                                        {{ $perm->slug }}
                                    </div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function updateSlugPreview(val) {
    const slugInput = document.getElementById('role_slug');
    if (!slugInput.dataset.touched) {
        slugInput.value = val.toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
}

document.getElementById('role_slug').addEventListener('input', function() {
    this.dataset.touched = 'true';
});

function toggleModule(slug, state) {
    const chks = document.querySelectorAll('.perm-chk-' + slug);
    chks.forEach(c => { if (!c.disabled) c.checked = state; });
}

function toggleAllGlobal(state) {
    const chks = document.querySelectorAll('.perm-chk');
    chks.forEach(c => { if (!c.disabled) c.checked = state; });
}

function filterPermissions(query) {
    const q = query.toLowerCase().trim();
    const cards = document.querySelectorAll('.permission-module-card');

    cards.forEach(card => {
        const labels = card.querySelectorAll('.permission-item-label');
        let moduleMatch = card.dataset.module.includes(q);
        let anyItemMatch = false;

        labels.forEach(label => {
            const text = label.innerText.toLowerCase();
            if (q === '' || text.includes(q) || moduleMatch) {
                label.style.display = 'flex';
                anyItemMatch = true;
            } else {
                label.style.display = 'none';
            }
        });

        card.style.display = (q === '' || moduleMatch || anyItemMatch) ? 'block' : 'none';
    });
}
</script>
@endsection
