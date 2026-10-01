@extends('layouts.admin')

@section('title', 'Digital Partners & Commissions')

@section('content')
<!-- Page Header -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; width: 100%; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #F5F3FF; color: #8B5CF6; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 2px 8px rgba(139, 92, 246, 0.15); flex-shrink: 0;">
            <i class="fa-solid fa-handshake"></i>
        </div>
        <div>
            <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                Digital Partner Network &amp; Commission Split
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                Manage channel partners, affiliate commission splits, and automated ledger disbursements
            </p>
        </div>
    </div>

    <!-- Onboard Partner Action Button -->
    <button type="button" onclick="openCreatePartnerModal()" class="btn-dark-pill" style="background: linear-gradient(135deg, #8B5CF6, #6D28D9); color: #FFFFFF; border: none; padding: 10px 20px; font-size: 13px; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(139, 92, 246, 0.3); transition: all 0.2s ease; flex-shrink: 0; white-space: nowrap;">
        <i class="fa-solid fa-user-plus"></i> Onboard New Partner
    </button>
</div>

<!-- Partner Network Ledger Full-Width Table -->
<div class="doxa-table-container" style="width: 100%; margin-bottom: 24px;">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-users" style="color: #6366F1;"></i> Partner Network Ledger
            </h3>
            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                {{ $partners->total() ?? count($partners) }} Partners
            </span>
        </div>
        <div style="font-size: 12px; color: #64748B;">
            Channel partners and referral commission agreements
        </div>
    </div>
    <div class="table-responsive-wrapper" style="overflow-x: auto; width: 100%;">
        <table class="doxa-table" style="width: 100%; min-width: 900px; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 22%;">PARTNER</th>
                    <th style="width: 13%;">CODE</th>
                    <th style="width: 13%;">COMMISSION</th>
                    <th style="width: 14%;">TOTAL EARNED</th>
                    <th style="width: 13%;">PAID OUT</th>
                    <th style="width: 13%;">PENDING BALANCE</th>
                    <th style="width: 6%; text-align: center;">STATUS</th>
                    <th style="width: 6%; text-align: right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($partners as $prt)
                <tr>
                    <td>
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; display: block;">{{ $prt->user->name }}</strong>
                        <div style="font-size: 11.5px; color: #64748B; margin-top: 2px;">
                            <i class="fa-solid fa-phone" style="font-size: 10px; margin-right: 4px;"></i>{{ $prt->user->phone }}
                        </div>
                    </td>
                    <td>
                        <span class="badge-custom badge-purple font-mono" style="font-size: 11.5px; padding: 4px 8px;">{{ $prt->partner_code }}</span>
                    </td>
                    <td>
                        <span class="font-mono" style="font-weight: 700; color: #4338CA; font-size: 13px;">{{ $prt->commission_rate }}{{ $prt->commission_type === 'PERCENTAGE' ? '%' : ' ₹' }}</span>
                    </td>
                    <td class="font-mono" style="color: #10B981; font-weight: 700; font-size: 13px;">₹{{ number_format($prt->total_earned, 2) }}</td>
                    <td class="font-mono" style="color: #64748B; font-weight: 600; font-size: 13px;">₹{{ number_format($prt->total_paid, 2) }}</td>
                    <td class="font-mono" style="font-weight: 800; color: #EA580C; font-size: 13px;">₹{{ number_format($prt->pending_balance, 2) }}</td>
                    <td style="text-align: center;">
                        <form method="POST" action="{{ route('admin.partners.toggleStatus', $prt) }}" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;" title="Click to toggle Active/Inactive">
                                @if($prt->user && $prt->user->is_active)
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
                        <button type="button" onclick="openEditPartnerModal({{ json_encode([
                            'id' => $prt->id,
                            'name' => $prt->user->name ?? '',
                            'email' => $prt->user->email ?? '',
                            'phone' => $prt->user->phone ?? '',
                            'commission_type' => $prt->commission_type,
                            'commission_rate' => $prt->commission_rate,
                            'update_url' => route('admin.partners.update', $prt)
                        ]) }})" style="width: 32px; height: 32px; border-radius: 8px; background: #F5F3FF; border: 1px solid #DDD6FE; color: #7C3AED; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;" title="Edit Partner" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="fa-solid fa-pen-to-square" style="font-size: 12px;"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No digital partners onboarded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($partners, 'links'))
<div class="doxa-table-pagination-outside" style="margin-bottom: 24px;">
    {{ $partners->links() }}
</div>
@endif

<!-- Commission Splits & Payouts Full-Width Table -->
<div class="doxa-table-container" style="width: 100%; margin-bottom: 24px;">
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.7); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-money-bill-transfer" style="color: #10B981;"></i> Commission Splits &amp; Payouts
            </h3>
            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                {{ $commissions->total() ?? count($commissions) }} Transactions
            </span>
        </div>
        <div style="font-size: 12px; color: #64748B;">
            Automated affiliate revenue share from settled deals
        </div>
    </div>
    <div class="table-responsive-wrapper" style="overflow-x: auto; width: 100%;">
        <table class="doxa-table" style="width: 100%; min-width: 850px; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 25%;">PARTNER</th>
                    <th style="width: 25%;">INVOICE / CLIENT</th>
                    <th style="width: 18%;">SPLIT AMOUNT</th>
                    <th style="width: 14%;">PAYOUT STATUS</th>
                    <th style="width: 18%; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commissions as $com)
                <tr>
                    <td>
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; display: block;">{{ $com->partner->user->name ?? 'Partner' }}</strong>
                    </td>
                    <td class="font-mono" style="font-size: 12px; color: #475569;">
                        Inv: {{ $com->invoice->invoice_number ?? '-' }}
                    </td>
                    <td class="font-mono" style="font-weight: 700; color: #10B981; font-size: 13px;">₹{{ number_format($com->amount, 2) }}</td>
                    <td>
                        @if($com->status === 'DISBURSED')
                            <span class="badge-custom badge-green">DISBURSED</span>
                        @else
                            <span class="badge-custom badge-orange">PENDING</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        @if($com->status !== 'DISBURSED')
                        <form method="POST" action="{{ route('admin.partners.payout', $com) }}" style="display: inline-flex; justify-content: flex-end; gap: 6px;">
                            @csrf
                            <input type="hidden" name="payout_reference" value="UPI-{{ rand(100000, 999999) }}">
                            <button type="submit" class="btn-form-submit" style="padding: 6px 14px; font-size: 11.5px; background: #10B981; border-color: #059669; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);">
                                <i class="fa-solid fa-money-bill"></i> Disburse Payout
                            </button>
                        </form>
                        @else
                            <span class="font-mono" style="font-size: 11.5px; color: #64748B;">Ref: {{ $com->payout_reference }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="table-empty-row">
                        <i class="fa-regular fa-folder-open" style="font-size: 28px; margin-bottom: 8px; display: block; color: #CBD5E1;"></i>
                        No commission splits recorded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(method_exists($commissions, 'links'))
<div class="doxa-table-pagination-outside" style="margin-bottom: 24px;">
    {{ $commissions->links() }}
</div>
@endif

<!-- ============================================================ -->
<!-- CREATE PARTNER MODAL                                         -->
<!-- ============================================================ -->
<div id="createPartnerModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 540px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; animation: modalFadeIn 0.2s ease;">
        <!-- Modal Header -->
        <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; background: #FFFFFF;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #F5F3FF; color: #8B5CF6; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Onboard New Digital Partner</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Create channel partner account and define commission split model</p>
                </div>
            </div>
            <button type="button" onclick="closeCreatePartnerModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Form -->
        <form method="POST" action="{{ route('admin.partners.store') }}" style="padding: 24px; max-height: 80vh; overflow-y: auto;">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Partner Full Name <span class="required-star">*</span></label>
                    <input type="text" name="name" class="form-control-custom no-icon" placeholder="e.g. Venkatesh Sundaram" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Email Address <span class="required-star">*</span></label>
                    <input type="email" name="email" class="form-control-custom no-icon" placeholder="partner@domain.com" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Phone Number <span class="required-star">*</span></label>
                    <input type="tel" name="phone" class="form-control-custom no-icon font-mono" placeholder="9840012345" required maxlength="15">
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Commission Model <span class="required-star">*</span></label>
                    <select name="commission_type" class="form-select-custom">
                        <option value="PERCENTAGE">Percentage (%) on Received Payment</option>
                        <option value="FIXED">Fixed Amount (₹) per Closed Deal</option>
                    </select>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Commission Rate (% or ₹) <span class="required-star">*</span></label>
                    <input type="number" step="0.01" name="commission_rate" class="form-control-custom no-icon font-mono" placeholder="e.g. 10 for 10%" required>
                </div>
            </div>

            <!-- Modal Footer -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 16px; border-top: 1px solid #F1F5F9;">
                <button type="button" onclick="closeCreatePartnerModal()" style="padding: 10px 18px; border-radius: 10px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" class="btn-form-submit" style="padding: 10px 22px; background: #8B5CF6; border-color: #7C3AED; box-shadow: 0 4px 14px rgba(139, 92, 246, 0.3);">
                    <i class="fa-solid fa-handshake"></i> Onboard Partner
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================ -->
<!-- EDIT PARTNER MODAL                                           -->
<!-- ============================================================ -->
<div id="editPartnerModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 16px; width: 100%; max-width: 540px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; animation: modalFadeIn 0.2s ease;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; background: #FFFFFF;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #F5F3FF; color: #8B5CF6; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Edit Digital Partner</h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Update partner profile and commission structure</p>
                </div>
            </div>
            <button type="button" onclick="closeEditPartnerModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editPartnerForm" method="POST" action="" style="padding: 24px; max-height: 80vh; overflow-y: auto;">
            @csrf
            @method('PUT')

            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div class="form-group-custom">
                    <label class="form-label-custom">Partner Full Name <span class="required-star">*</span></label>
                    <input type="text" id="edit_prt_name" name="name" class="form-control-custom no-icon" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Email Address <span class="required-star">*</span></label>
                    <input type="email" id="edit_prt_email" name="email" class="form-control-custom no-icon" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Phone Number <span class="required-star">*</span></label>
                    <input type="tel" id="edit_prt_phone" name="phone" class="form-control-custom no-icon font-mono" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Commission Model <span class="required-star">*</span></label>
                    <select id="edit_prt_commission_type" name="commission_type" class="form-select-custom">
                        <option value="PERCENTAGE">Percentage (%) on Received Payment</option>
                        <option value="FIXED">Fixed Amount (₹) per Closed Deal</option>
                    </select>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Commission Rate (% or ₹) <span class="required-star">*</span></label>
                    <input type="number" step="0.01" id="edit_prt_commission_rate" name="commission_rate" class="form-control-custom no-icon font-mono" required>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px; padding-top: 16px; border-top: 1px solid #F1F5F9;">
                <button type="button" onclick="closeEditPartnerModal()" style="padding: 10px 18px; border-radius: 10px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" class="btn-form-submit" style="padding: 10px 22px; background: #8B5CF6; border-color: #7C3AED;">
                    <i class="fa-solid fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreatePartnerModal() {
    const modal = document.getElementById('createPartnerModal');
    if (modal) {
        modal.style.display = 'flex';
    }
}

function closeCreatePartnerModal() {
    const modal = document.getElementById('createPartnerModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function openEditPartnerModal(data) {
    const modal = document.getElementById('editPartnerModal');
    const form = document.getElementById('editPartnerForm');
    form.action = data.update_url;

    document.getElementById('edit_prt_name').value = data.name || '';
    document.getElementById('edit_prt_email').value = data.email || '';
    document.getElementById('edit_prt_phone').value = data.phone || '';
    document.getElementById('edit_prt_commission_type').value = data.commission_type || 'PERCENTAGE';
    document.getElementById('edit_prt_commission_rate').value = data.commission_rate || '0';

    modal.style.display = 'flex';
}

function closeEditPartnerModal() {
    const modal = document.getElementById('editPartnerModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// Close modals on outside click
window.addEventListener('click', function(e) {
    const createModal = document.getElementById('createPartnerModal');
    const editModal = document.getElementById('editPartnerModal');
    if (e.target === createModal) {
        closeCreatePartnerModal();
    }
    if (e.target === editModal) {
        closeEditPartnerModal();
    }
});

// Close modals on Escape key
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCreatePartnerModal();
        closeEditPartnerModal();
    }
});
</script>
@endsection
