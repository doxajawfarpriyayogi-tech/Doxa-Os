@extends('layouts.admin')

@section('title', 'Edit Marketing Campaign')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0;">
                <i class="fa-solid fa-pen-to-square" style="color: #6366F1;"></i> Edit Campaign: {{ $campaign->name }}
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">Update campaign status, budget, timeline, and metric outcomes.</p>
        </div>
        <a href="{{ route('admin.campaigns.index') }}" class="btn-glass-pill">
            <i class="fa-solid fa-arrow-left"></i> Back to Campaigns
        </a>
    </div>

    <div class="glass-panel" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 18px; padding: 28px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <form method="POST" action="{{ route('admin.campaigns.update', $campaign) }}" style="display: flex; flex-direction: column; gap: 20px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Campaign Name <span style="color: #EF4444;">*</span></label>
                    <input type="text" name="name" required class="form-control-custom" value="{{ old('name', $campaign->name) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Platform <span style="color: #EF4444;">*</span></label>
                    <select name="platform" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px; background: #FFF;">
                        <option value="facebook" {{ $campaign->platform === 'facebook' ? 'selected' : '' }}>Facebook</option>
                        <option value="instagram" {{ $campaign->platform === 'instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="google" {{ $campaign->platform === 'google' ? 'selected' : '' }}>Google</option>
                        <option value="manual" {{ $campaign->platform === 'manual' ? 'selected' : '' }}>Manual / Offline</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Status <span style="color: #EF4444;">*</span></label>
                    <select name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px; background: #FFF;">
                        <option value="Active" {{ $campaign->status === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Draft" {{ $campaign->status === 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Paused" {{ $campaign->status === 'Paused' ? 'selected' : '' }}>Paused</option>
                        <option value="Completed" {{ $campaign->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Cancelled" {{ $campaign->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Budget (INR)</label>
                    <input type="number" step="0.01" name="budget" value="{{ old('budget', $campaign->budget) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Actual Cost (INR)</label>
                    <input type="number" step="0.01" name="cost" value="{{ old('cost', $campaign->cost) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $campaign->start_date?->format('Y-m-d')) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $campaign->end_date?->format('Y-m-d')) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
                </div>
            </div>

            <div>
                <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Target Audience / Demographics</label>
                <input type="text" name="target_audience" value="{{ old('target_audience', $campaign->target_audience) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 10px; padding: 10px 14px; font-size: 13.5px;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 12px;">
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">Reach</label>
                    <input type="number" name="reach" value="{{ old('reach', $campaign->reach) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">Impressions</label>
                    <input type="number" name="impressions" value="{{ old('impressions', $campaign->impressions) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">Clicks</label>
                    <input type="number" name="clicks" value="{{ old('clicks', $campaign->clicks) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">Conversions</label>
                    <input type="number" name="conversions" value="{{ old('conversions', $campaign->conversions) }}" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px;">
                <a href="{{ route('admin.campaigns.index') }}" class="btn-glass-pill">Cancel</a>
                <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #FFF; padding: 10px 24px;">
                    <i class="fa-solid fa-check"></i> Update Campaign
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
