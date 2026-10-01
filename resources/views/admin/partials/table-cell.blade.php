@php
    $key = $column['key'] ?? '';
    $type = $column['type'] ?? 'text';
    $value = data_get($row, $column['value'] ?? $key);
@endphp

@if ($type === 'image')
    @if ($value)
        <img src="{{ asset($value) }}" alt="" style="width: 36px; height: 36px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border, #E8EEF5);">
    @else
        <span class="badge badge-neutral" style="background: #F1F5F9; color: #64748B; font-size: 11px; padding: 3px 8px; border-radius: 4px;">No image</span>
    @endif

@elseif ($type === 'badge')
    @php 
        $map = $column['map'] ?? []; 
        $label = $map[$value] ?? $value; 
        $classMap = $column['class_map'] ?? [
            'ACTIVE' => 'badge-success',
            'PENDING' => 'badge-warning',
            'PAID' => 'badge-success',
            'OVERDUE' => 'badge-danger',
            'COMPLETED' => 'badge-success',
            'CANCELLED' => 'badge-danger',
        ];
        $badgeClass = $classMap[$value] ?? 'badge-neutral';
    @endphp
    <span class="badge {{ $badgeClass }}" style="font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 6px;">
        {{ $label }}
    </span>

@elseif ($type === 'money' || $type === 'currency')
    <span style="font-family: var(--font-mono, monospace); font-weight: 600; color: var(--text-primary, #0F172A);">
        ₹{{ number_format((float)($value ?? 0), 2) }}
    </span>

@elseif ($type === 'date')
    <span style="font-size: 12.5px; color: var(--text-secondary, #334155);">
        {{ !empty($value) ? \Carbon\Carbon::parse($value)->format('d M, Y') : '-' }}
    </span>

@elseif ($type === 'datetime')
    <span style="font-size: 12.5px; color: var(--text-secondary, #334155);">
        {{ !empty($value) ? \Carbon\Carbon::parse($value)->format('d M, Y h:i A') : '-' }}
    </span>

@elseif ($type === 'code')
    <code style="font-family: var(--font-mono, monospace); font-size: 12px; background: #F1F5F9; color: #2563EB; padding: 2px 6px; border-radius: 4px;">
        {{ $value ?? '-' }}
    </code>

@elseif ($type === 'link')
    @php
        $url = isset($column['url_callback']) ? $column['url_callback']($row) : ($column['url'] ?? '#');
    @endphp
    <a href="{{ $url }}" style="color: #2563EB; text-decoration: none; font-weight: 500;">
        {{ $value ?? '-' }}
    </a>

@else
    <span style="color: var(--text-secondary, #334155); font-size: 13px;">
        {{ $value ?? '-' }}
    </span>
@endif
