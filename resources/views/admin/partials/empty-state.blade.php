@props([
    'icon' => 'fa-folder-open',
    'title' => 'No records found',
    'description' => 'There are no items to display in this view.',
    'actionLabel' => null,
    'actionUrl' => null
])

<div class="empty-state-box" style="text-align: center; padding: 48px 24px; background: var(--surface, #FFFFFF); border: 1px dashed var(--border, #E8EEF5); border-radius: 12px; margin: 20px 0;">
    <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--surface-highlight, #F1F5F9); color: var(--text-muted, #64748B); display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 16px;">
        <i class="fa-solid {{ $icon }}"></i>
    </div>
    <h4 style="font-size: 16px; font-weight: 700; color: var(--text-primary, #0F172A); margin: 0 0 6px 0;">{{ $title }}</h4>
    <p style="font-size: 13px; color: var(--text-muted, #64748B); margin: 0 auto 18px auto; max-width: 360px;">{{ $description }}</p>
    @if($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-primary-gradient btn-sm">
            <i class="fa-solid fa-plus"></i> {{ $actionLabel }}
        </a>
    @endif
</div>
