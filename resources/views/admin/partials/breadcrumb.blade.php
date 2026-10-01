@props([
    'items' => [],
    'title' => ''
])

<div class="breadcrumb-container" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
    <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-muted, #64748B);">
        <a href="{{ route('admin.dashboard') }}" style="color: var(--text-muted, #64748B); text-decoration: none; display: flex; align-items: center; gap: 4px;">
            <i class="fa-solid fa-house"></i> Home
        </a>
        
        @foreach($items as $label => $url)
            <span>/</span>
            @if($loop->last || empty($url))
                <span style="color: var(--text-primary, #0F172A); font-weight: 600;">{{ $label }}</span>
            @else
                <a href="{{ $url }}" style="color: var(--text-muted, #64748B); text-decoration: none;">{{ $label }}</a>
            @endif
        @endforeach
    </div>

    @if(!empty($title))
        <div style="font-size: 18px; font-weight: 700; color: var(--text-primary, #0F172A); font-family: var(--font-display, sans-serif);">
            {{ $title }}
        </div>
    @endif
</div>
