@extends('layouts.admin')

@section('title', 'Create Marketing Campaign')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">
                <i class="fa-solid fa-plus" style="color: #6366F1;"></i> Launch New Campaign
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">Create a digital marketing campaign with platform, budget, and targeting specs.</p>
        </div>
        <a href="{{ route('admin.campaigns.index') }}" class="btn-glass-pill">
            <i class="fa-solid fa-arrow-left"></i> Back to Campaigns
        </a>
    </div>

    <div class="glass-panel" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 18px; padding: 28px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <form method="POST" action="{{ route('admin.campaigns.store') }}" style="display: flex; flex-direction: column; gap: 20px;">
            @csrf

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Campaign Name <span style="color: #EF4444;">*</span></label>
                    <input type="text" name="name" required class="form-control-custom" placeholder="e.g. DoxaOS Lead Ads - Tamil Nadu" value="{{ old('name') }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Platform <span style="color: #EF4444;">*</span></label>
                    <select name="platform" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px; background: #FFF;">
                        <option value="facebook">Facebook</option>
                        <option value="instagram">Instagram</option>
                        <option value="google">Google</option>
                        <option value="manual">Manual / Offline</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Status <span style="color: #EF4444;">*</span></label>
                    <select name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px; background: #FFF;">
                        <option value="Active">Active</option>
                        <option value="Draft">Draft</option>
                        <option value="Paused">Paused</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Budget (INR)</label>
                    <input type="number" step="0.01" name="budget" placeholder="0.00" value="{{ old('budget') }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Actual Cost (INR)</label>
                    <input type="number" step="0.01" name="cost" placeholder="0.00" value="{{ old('cost', 0) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>
            </div>

            <div>
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Target Audience / Demographics</label>
                <input type="text" name="target_audience" placeholder="e.g. Business owners aged 28-55 in Chennai, Madurai, Coimbatore" value="{{ old('target_audience') }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 12px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">Reach</label>
                    <input type="number" name="reach" value="{{ old('reach', 0) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">Impressions</label>
                    <input type="number" name="impressions" value="{{ old('impressions', 0) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">Clicks</label>
                    <input type="number" name="clicks" value="{{ old('clicks', 0) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">Conversions</label>
                    <input type="number" name="conversions" value="{{ old('conversions', 0) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px;">
                <a href="{{ route('admin.campaigns.index') }}" class="btn-glass-pill">Cancel</a>
                <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFF; padding: 10px 24px;">
                    <i class="fa-solid fa-check"></i> Save Campaign
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
