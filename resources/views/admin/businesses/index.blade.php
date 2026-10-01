@extends('layouts.admin')

@section('title', 'Multi-Business Entities')

@section('content')
<!-- Page Header -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 2px 8px rgba(99, 102, 241, 0.15);">
            <i class="fa-solid fa-building-circle-check"></i>
        </div>
        <div>
            <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                Multi-Business Master Profiles
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                Manage enterprise legal entities, tax settings, and document prefixes across DoxaOS
            </p>
        </div>
    </div>

    <!-- Add New Business Action Button -->
    <button type="button" onclick="openCreateBusinessModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFFFFF; border: none; padding: 10px 20px; font-size: 13px; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.28); transition: all 0.2s ease;">
        <i class="fa-solid fa-plus"></i> Add New Business
    </button>
</div>

<!-- Active Businesses Full-Width Table -->
<div class="doxa-table-container" style="margin-bottom: 24px;">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-building" style="color: #6366F1;"></i> Active Business Profiles
            </h3>
            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                {{ $businesses->total() ?? count($businesses) }} Total
            </span>
        </div>
        <div style="font-size: 12px; color: #64748B;">
            Each profile manages separate invoice/quote sequences and tax compliance
        </div>
    </div>

    <div class="table-responsive-wrapper" style="overflow-x: auto;">
        <table class="doxa-table" style="table-layout: fixed; width: 100%;">
            <thead>
                <tr>
                    <th style="width: 28%;">BUSINESS ENTITY</th>
                    <th style="width: 20%;">TAX MODE &amp; GSTIN</th>
                    <th style="width: 20%;">DOCUMENT PREFIXES</th>
                    <th style="width: 16%;">STAFF &amp; STATS</th>
                    <th style="width: 8%; text-align: center;">STATUS</th>
                    <th style="width: 8%; text-align: right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($businesses as $b)
                <tr>
                    <td>
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; display: block;">{{ $b->name }}</strong>
                        @if(!empty($b->legal_name) && $b->legal_name !== $b->name)
                            <div style="font-size: 11.5px; color: #64748B; font-weight: 500; margin-top: 1px;">
                                Legal: {{ $b->legal_name }}
                            </div>
                        @endif
                        <div style="font-size: 12px; color: #64748B; margin-top: 3px; display: flex; align-items: center; gap: 6px;">
                            <span><i class="fa-regular fa-envelope" style="font-size: 11px;"></i> {{ $b->email }}</span>
                            <span style="color: #CBD5E1;">&bull;</span>
                            <span><i class="fa-solid fa-phone" style="font-size: 10px;"></i> {{ $b->phone }}</span>
                        </div>
                    </td>
                    <td>
                        @if($b->gst_mode === 'GST_REGISTERED')
                            <span class="badge-pill badge-pill-green" style="font-size: 10.5px; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-check-circle" style="font-size: 10px;"></i> GST Registered
                            </span>
                            @if($b->gstin)
                                <div style="font-size: 11px; font-family: 'JetBrains Mono', monospace; color: #475569; margin-top: 4px; font-weight: 600;">
                                    GSTIN: {{ $b->gstin }}
                                </div>
                            @endif
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 10.5px;">Non-GST Entity</span>
                        @endif
                        <div style="font-size: 11.5px; color: #64748B; margin-top: 3px;">
                            {{ $b->city ?? 'Chennai' }} (State Code: {{ $b->state_code ?? '33' }})
                        </div>
                    </td>
                    <td>
                        <div style="font-family: 'JetBrains Mono', monospace; font-size: 11.5px; color: #1E293B; line-height: 1.5;">
                            <div><span style="color: #64748B; font-size: 10.5px;">Inv:</span> <strong>{{ $b->invoice_prefix }}</strong></div>
                            <div><span style="color: #64748B; font-size: 10.5px;">Qt:</span> <strong>{{ $b->quotation_prefix }}</strong></div>
                        </div>
                    </td>
                    <td>
                        <div style="display: flex; flex-direction: column; gap: 3px; font-size: 12px; color: #475569;">
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-users" style="color: #6366F1; font-size: 11px;"></i>
                                <span style="font-weight: 600; color: #0F172A;">{{ $b->users_count }}</span> Staff Assigned
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-file-invoice" style="color: #10B981; font-size: 11px;"></i>
                                <span style="font-weight: 600; color: #0F172A;">{{ $b->invoices_count ?? 0 }}</span> Invoices
                            </div>
                        </div>
                    </td>
                    <td style="text-align: center;">
                        <form method="POST" action="{{ route('admin.businesses.toggleStatus', $b) }}" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;" title="Click to toggle Active/Inactive">
                                @if($b->is_active)
                                <span style="background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #16A34A;"></span> Active
                                </span>
                                @else
                                <span style="background: #FEE2E2; color: #DC2626; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; transition: all 0.15s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #DC2626;"></span> Inactive
                                </span>
                                @endif
                            </button>
                        </form>
                    </td>
                    <td style="text-align: right;">
                        <button type="button" onclick="openEditBusinessModal({{ json_encode([
                            'id' => $b->id,
                            'name' => $b->name,
                            'legal_name' => $b->legal_name ?? '',
                            'email' => $b->email,
                            'phone' => $b->phone,
                            'city' => $b->city,
                            'state_code' => $b->state_code,
                            'gst_mode' => $b->gst_mode,
                            'gstin' => $b->gstin ?? '',
                            'invoice_prefix' => $b->invoice_prefix ?? '',
                            'quotation_prefix' => $b->quotation_prefix ?? '',
                            'update_url' => route('admin.businesses.update', $b)
                        ]) }})" style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;" title="Edit Business">
                            <i class="fa-solid fa-pen-to-square" style="font-size: 12px;"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty-row" style="text-align: center; padding: 40px; color: #94A3B8;">
                        <i class="fa-regular fa-building" style="font-size: 32px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No business profiles configured yet. Click <strong>Add New Business</strong> to create your first profile.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($businesses, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $businesses->links() }}
</div>
@endif

<!-- ============================================================ -->
<!-- CREATE BUSINESS MODAL                                        -->
<!-- ============================================================ -->
<div id="createBusinessModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 600px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; animation: modalFadeIn 0.2s ease;">
        <!-- Modal Header -->
        <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; background: #FFFFFF;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-building-circle-plus"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Add New Business Entity</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Create a new master profile for invoicing, quotes &amp; taxation</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateBusinessModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Form -->
        <form method="POST" action="{{ route('admin.businesses.store') }}" style="padding: 24px; max-height: 80vh; overflow-y: auto;">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Brand Name <span class="required-star">*</span></label>
                    <input type="text" name="name" class="form-control-custom no-icon" placeholder="e.g. Doxa Infotech / Synzo..." required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Legal Registered Name</label>
                    <input type="text" name="legal_name" class="form-control-custom no-icon" placeholder="e.g. Doxa Infotech Private Limited">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Official Email <span class="required-star">*</span></label>
                        <input type="email" name="email" class="form-control-custom no-icon" placeholder="billing@yourbrand.com" required>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Support Phone <span class="required-star">*</span></label>
                        <input type="text" name="phone" class="form-control-custom no-icon font-mono" placeholder="+91 98400 12345" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">City <span class="required-star">*</span></label>
                        <input type="text" name="city" class="form-control-custom no-icon" placeholder="Chennai" required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">State Code <span class="required-star">*</span></label>
                        <input type="text" name="state_code" class="form-control-custom no-icon font-mono" value="33" required>
                        <input type="hidden" name="state" value="Tamil Nadu">
                        <input type="hidden" name="pincode" value="600002">
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">GST Tax Mode <span class="required-star">*</span></label>
                    <select name="gst_mode" class="form-select-custom">
                        <option value="GST_REGISTERED">GST Registered (CGST + SGST / IGST)</option>
                        <option value="NON_GST">Non-GST Business Entity</option>
                    </select>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">GSTIN (If Registered)</label>
                    <input type="text" name="gstin" class="form-control-custom no-icon font-mono" placeholder="33AABCD1234E1Z5">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Invoice Prefix</label>
                        <input type="text" name="invoice_prefix" class="form-control-custom no-icon font-mono" value="DOXA/INV/26-27/">
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Quote Prefix</label>
                        <input type="text" name="quotation_prefix" class="form-control-custom no-icon font-mono" value="DOXA/QT/26-27/">
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 16px; border-top: 1px solid #F1F5F9;">
                <button type="button" onclick="closeCreateBusinessModal()" style="padding: 10px 18px; border-radius: 10px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" class="btn-form-submit" style="padding: 10px 22px;">
                    <i class="fa-solid fa-plus"></i> Save Business Profile
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================ -->
<!-- EDIT BUSINESS MODAL                                          -->
<!-- ============================================================ -->
<div id="editBusinessModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 600px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; animation: modalFadeIn 0.2s ease;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; background: #FFFFFF;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #EEF2FF; color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Edit Business Profile</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Update business entity configuration and prefixes</p>
                </div>
            </div>
            <button type="button" onclick="closeEditBusinessModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editBusinessForm" method="POST" action="" style="padding: 24px; max-height: 80vh; overflow-y: auto;">
            @csrf
            @method('PUT')

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Brand Name <span class="required-star">*</span></label>
                    <input type="text" id="edit_b_name" name="name" class="form-control-custom no-icon" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Legal Registered Name</label>
                    <input type="text" id="edit_b_legal_name" name="legal_name" class="form-control-custom no-icon">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Official Email <span class="required-star">*</span></label>
                        <input type="email" id="edit_b_email" name="email" class="form-control-custom no-icon" required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Support Phone <span class="required-star">*</span></label>
                        <input type="text" id="edit_b_phone" name="phone" class="form-control-custom no-icon font-mono" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">City <span class="required-star">*</span></label>
                        <input type="text" id="edit_b_city" name="city" class="form-control-custom no-icon" required>
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">State Code <span class="required-star">*</span></label>
                        <input type="text" id="edit_b_state_code" name="state_code" class="form-control-custom no-icon font-mono" required>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">GST Tax Mode</label>
                    <select id="edit_b_gst_mode" name="gst_mode" class="form-select-custom">
                        <option value="GST_REGISTERED">GST Registered (CGST + SGST / IGST)</option>
                        <option value="NON_GST">Non-GST Business Entity</option>
                    </select>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">GSTIN (If Registered)</label>
                    <input type="text" id="edit_b_gstin" name="gstin" class="form-control-custom no-icon font-mono">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Invoice Prefix</label>
                        <input type="text" id="edit_b_invoice_prefix" name="invoice_prefix" class="form-control-custom no-icon font-mono">
                    </div>
                    <div class="form-group-custom">
                        <label class="form-label-custom">Quote Prefix</label>
                        <input type="text" id="edit_b_quotation_prefix" name="quotation_prefix" class="form-control-custom no-icon font-mono">
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 16px; border-top: 1px solid #F1F5F9;">
                <button type="button" onclick="closeEditBusinessModal()" style="padding: 10px 18px; border-radius: 10px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" class="btn-form-submit" style="padding: 10px 22px;">
                    <i class="fa-solid fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateBusinessModal() {
    const modal = document.getElementById('createBusinessModal');
    if (modal) {
        modal.style.display = 'flex';
    }
}

function closeCreateBusinessModal() {
    const modal = document.getElementById('createBusinessModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function openEditBusinessModal(data) {
    const modal = document.getElementById('editBusinessModal');
    const form = document.getElementById('editBusinessForm');
    form.action = data.update_url;

    document.getElementById('edit_b_name').value = data.name || '';
    document.getElementById('edit_b_legal_name').value = data.legal_name || '';
    document.getElementById('edit_b_email').value = data.email || '';
    document.getElementById('edit_b_phone').value = data.phone || '';
    document.getElementById('edit_b_city').value = data.city || '';
    document.getElementById('edit_b_state_code').value = data.state_code || '';
    document.getElementById('edit_b_gst_mode').value = data.gst_mode || 'GST_REGISTERED';
    document.getElementById('edit_b_gstin').value = data.gstin || '';
    document.getElementById('edit_b_invoice_prefix').value = data.invoice_prefix || '';
    document.getElementById('edit_b_quotation_prefix').value = data.quotation_prefix || '';

    modal.style.display = 'flex';
}

function closeEditBusinessModal() {
    const modal = document.getElementById('editBusinessModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// Close modals when clicking outside
window.addEventListener('click', function(e) {
    const createModal = document.getElementById('createBusinessModal');
    const editModal = document.getElementById('editBusinessModal');
    if (e.target === createModal) {
        closeCreateBusinessModal();
    }
    if (e.target === editModal) {
        closeEditBusinessModal();
    }
});

// Close modals on Escape key
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCreateBusinessModal();
        closeEditBusinessModal();
    }
});
</script>
@endsection
