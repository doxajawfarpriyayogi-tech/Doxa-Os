@extends('layouts.admin')

@section('title', 'Edit Role: ' . $role->name)

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding-bottom: 40px;">
    <!-- Top Header -->
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); border: 1px solid #C7D2FE; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">Edit Role: {{ $role->name }}</h1>
                    @if($role->is_system_role)
                    <span style="background: linear-gradient(135deg, #4338CA, #6366F1); color: #FFFFFF; font-size: 10.5px; font-weight: 800; padding: 3px 9px; border-radius: 6px; letter-spacing: 0.4px;">
                        PROTECTED SYSTEM ROLE
                    </span>
                    @endif
                </div>
                <p style="font-size: 12.5px; font-family: monospace; color: #64748B; margin: 2px 0 0 0;">{{ $role->slug }}</p>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
            <a href="{{ route('admin.roles.index') }}" style="background: #F1F5F9; color: #475569; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 18px; text-decoration: none; transition: all 0.15s ease;">
                Cancel
            </a>
            <button type="submit" form="editRoleForm" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 10px; padding: 10px 24px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3); transition: all 0.2s ease;">
                <i class="fa-solid fa-check"></i> Update Role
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

    <form id="editRoleForm" method="POST" action="{{ route('admin.roles.update', $role) }}">
        @csrf
        @method('PUT')

        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Card 1: Role Information (Full Width) -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; border-bottom: 1px solid #F1F5F9; padding-bottom: 14px; flex-wrap: wrap; gap: 8px;">
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-sliders" style="color: #6366F1;"></i> Role Information
                    </h3>
                    <div style="display: flex; align-items: center; gap: 14px; font-size: 12px; color: #64748B;">
                        <span><strong style="color: #0F172A;">Assigned Users:</strong> {{ $role->users()->count() }} Staff</span>
                        <span>&bull;</span>
                        <span><strong style="color: #0F172A;">Created:</strong> {{ $role->created_at->format('M d, Y') }}</span>
                    </div>
                </div>

                <!-- Row 1: Role Name & Slug -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; margin-bottom: 18px;">
                    <!-- Name -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Role Name <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $role->name) }}" required style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; background: #FAFAFA;">
                    </div>

                    <!-- Slug -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Slug Identifier
                        </label>
                        <input type="text" name="slug" value="{{ old('slug', $role->slug) }}" {{ $role->is_system_role ? 'readonly' : '' }} style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 12.5px; font-family: monospace; outline: none; background: {{ $role->is_system_role ? '#F1F5F9' : '#FAFAFA' }};">
                        @if($role->is_system_role)
                        <span style="font-size: 11px; color: #64748B; margin-top: 4px; display: block;">System role slugs cannot be modified.</span>
                        @endif
                    </div>
                </div>

                <!-- Row 2: Team Scope & Status -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; margin-bottom: 18px;">
                    <!-- Team -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Assigned Team Scope
                        </label>
                        <select name="team_id" style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; background: #FAFAFA;">
                            <option value="">-- Global / No Specific Team --</option>
                            @foreach($teams as $t)
                                <option value="{{ $t->id }}" {{ old('team_id', $role->team_id) == $t->id ? 'selected' : '' }}>
                                    {{ $t->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Status <span style="color: #EF4444;">*</span>
                        </label>
                        <select name="status" required style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; background: #FAFAFA;">
                            <option value="active" {{ old('status', $role->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $role->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Row 3: Description -->
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Description
                    </label>
                    <textarea name="description" rows="2" style="width: 100%; box-sizing: border-box; padding: 10px 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; resize: vertical; background: #FAFAFA;">{{ old('description', $role->description) }}</textarea>
                </div>
            </div>

            <!-- Card 2: Module Permissions Matrix (Full Width) -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.02);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 14px; border-bottom: 1px solid #F1F5F9; padding-bottom: 16px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                            <i class="fa-solid fa-key"></i>
                        </div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                                    Module Permissions Matrix
                                </h3>
                                <span id="selectedCountBadge" style="background: #EEF2FF; color: #4F46E5; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 9999px;">
                                    0 Selected
                                </span>
                            </div>
                            <p style="font-size: 12.5px; color: #64748B; margin: 3px 0 0 0;">Check individual actions or select entire modules for this role.</p>
                        </div>
                    </div>

                    @if($canAssignPermissions)
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <button type="button" onclick="toggleAllGlobal(true)" style="background: #EEF2FF; color: #4F46E5; font-size: 12px; font-weight: 700; border: 1px solid #C7D2FE; border-radius: 8px; padding: 8px 14px; cursor: pointer; display: inline-flex; align-items: gap: 6px; transition: all 0.15s ease;">
                            <i class="fa-solid fa-check-double"></i> Select All
                        </button>
                        <button type="button" onclick="toggleAllGlobal(false)" style="background: #F1F5F9; color: #64748B; font-size: 12px; font-weight: 700; border: 1px solid #E2E8F0; border-radius: 8px; padding: 8px 14px; cursor: pointer; display: inline-flex; align-items: gap: 6px; transition: all 0.15s ease;">
                            <i class="fa-solid fa-xmark"></i> Unselect All
                        </button>
                    </div>
                    @endif
                </div>

                @if(!$canAssignPermissions)
                <div style="background: #FEF3C7; border: 1px solid #FDE68A; border-radius: 10px; padding: 12px 16px; margin-bottom: 18px; color: #92400E; font-size: 12.5px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-shield-halved" style="font-size: 16px;"></i>
                    <span><strong>Security Note:</strong> You have permission to edit basic role information, but you lack <code>role.assign-permission</code> authority. Permission assignments are locked.</span>
                </div>
                @endif

                <!-- Filter -->
                <div style="margin-bottom: 22px; position: relative;">
                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 13px;"></i>
                    <input type="text" id="permissionFilterInput" placeholder="Filter permissions by module name or specific action..." onkeyup="filterPermissions(this.value)" style="width: 100%; box-sizing: border-box; padding: 10px 14px 10px 38px; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13px; outline: none; background: #FAFAFA; font-family: 'Plus Jakarta Sans', sans-serif;">
                </div>

                <!-- Grouped Modules Grid (Full Width Responsive) -->
                <div style="display: flex; flex-direction: column; gap: 18px;" id="permissionsGrid">
                    @foreach($permissionsByModule as $moduleName => $permissions)
                    <div class="permission-module-card" data-module="{{ strtolower($moduleName) }}" style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 14px; padding: 18px; transition: all 0.2s ease;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; border-bottom: 1px solid #E2E8F0; padding-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="background: #EEF2FF; color: #4F46E5; width: 28px; height: 28px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800;">
                                    {{ substr(strtoupper($moduleName), 0, 2) }}
                                </span>
                                <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 800; color: #0F172A; margin: 0; text-transform: uppercase; letter-spacing: 0.04em;">
                                    {{ $moduleName }}
                                </h4>
                                <span style="background: #E2E8F0; color: #475569; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 9999px;">
                                    {{ $permissions->count() }}
                                </span>
                            </div>

                            @if($canAssignPermissions)
                            <div style="display: flex; gap: 6px;">
                                <button type="button" onclick="toggleModule('{{ Str::slug($moduleName) }}', true)" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #4F46E5; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; cursor: pointer; transition: all 0.15s ease;">
                                    Select All
                                </button>
                                <button type="button" onclick="toggleModule('{{ Str::slug($moduleName) }}', false)" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #64748B; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; cursor: pointer; transition: all 0.15s ease;">
                                    Unselect
                                </button>
                            </div>
                            @endif
                        </div>

                        <!-- Checkboxes: 3-4 Column Fluid Grid across the full card width -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 10px;">
                            @foreach($permissions as $perm)
                            @php
                                $isChecked = is_array(old('permissions')) 
                                    ? in_array($perm->id, old('permissions')) 
                                    : in_array($perm->id, $rolePermissionIds);
                            @endphp
                            <label style="display: flex; align-items: flex-start; gap: 10px; padding: 9px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; cursor: {{ $canAssignPermissions ? 'pointer' : 'not-allowed' }}; user-select: none; transition: all 0.15s ease;" class="permission-item-label" onmouseover="this.style.borderColor='#818CF8'; this.style.background='#F5F3FF';" onmouseout="this.style.borderColor='#E2E8F0'; this.style.background='#FFFFFF';">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="perm-chk perm-chk-{{ Str::slug($moduleName) }}" {{ $isChecked ? 'checked' : '' }} {{ !$canAssignPermissions ? 'disabled' : '' }} style="margin-top: 3px; accent-color: #4F46E5; width: 16px; height: 16px;" onchange="updateSelectedCount()">
                                <div style="min-width: 0; flex: 1;">
                                    <div style="font-size: 12.5px; font-weight: 700; color: #1E293B; line-height: 1.3;">
                                        {{ $perm->name }}
                                    </div>
                                    <div style="font-size: 10.5px; font-family: monospace; color: #64748B; margin-top: 2px;">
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

            <!-- Sticky Bottom Action Footer -->
            <div style="position: sticky; bottom: 16px; z-index: 50; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(226, 232, 240, 0.9); border-radius: 14px; padding: 14px 24px; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 13px; font-weight: 700; color: #334155;">Role updates ready?</span>
                    <span id="footerSelectedBadge" style="background: #EEF2FF; color: #4F46E5; font-size: 11.5px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
                        0 Permissions Assigned
                    </span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <a href="{{ route('admin.roles.index') }}" style="background: #F1F5F9; color: #475569; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: 1px solid #E2E8F0; border-radius: 8px; padding: 9px 18px; text-decoration: none;">
                        Cancel
                    </a>
                    <button type="submit" form="editRoleForm" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 700; border: none; border-radius: 8px; padding: 9px 24px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);">
                        <i class="fa-solid fa-check"></i> Update Role
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function updateSelectedCount() {
    const total = document.querySelectorAll('.perm-chk:checked').length;
    const badge = document.getElementById('selectedCountBadge');
    const footerBadge = document.getElementById('footerSelectedBadge');
    if (badge) badge.innerText = total + ' Selected';
    if (footerBadge) footerBadge.innerText = total + ' Permissions Assigned';
}

function toggleModule(slug, state) {
    const chks = document.querySelectorAll('.perm-chk-' + slug);
    chks.forEach(c => { if (!c.disabled) c.checked = state; });
    updateSelectedCount();
}

function toggleAllGlobal(state) {
    const chks = document.querySelectorAll('.perm-chk');
    chks.forEach(c => { if (!c.disabled) c.checked = state; });
    updateSelectedCount();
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

document.addEventListener('DOMContentLoaded', function() {
    updateSelectedCount();
});
</script>
@endsection
