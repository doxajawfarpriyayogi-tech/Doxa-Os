@php
    $title = $module['title'] ?? 'Record Details';
    $fields = $module['view_fields'] ?? ($module['fields'] ?? []);
    $item = $item ?? null;
    $editRoute = $module['edit_route'] ?? null;
    $indexRoute = $module['index_route'] ?? null;
    $breadcrumbs = $breadcrumbs ?? [
        ($module['index_title'] ?? 'Records') => $indexRoute,
        $title => null
    ];
@endphp

@include('admin.partials.breadcrumb', ['items' => $breadcrumbs, 'title' => $title])

<div class="card" style="border-radius: 12px; border: 1px solid var(--border, #E8EEF5); background: var(--surface, #FFFFFF); box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03); max-width: 900px; margin: 0 auto; overflow: hidden;">
    <div style="padding: 20px 24px; border-bottom: 1px solid var(--border, #E8EEF5); display: flex; justify-content: space-between; align-items: center; background: var(--surface-elevated, #F8FAFC);">
        <div>
            <h3 style="margin: 0 0 4px 0; font-size: 16px; font-weight: 700; color: var(--text-primary, #0F172A); font-family: var(--font-display, sans-serif);">
                {{ $title }}
            </h3>
            <span style="font-size: 12px; color: var(--text-muted, #64748B);">
                ID: <strong style="color: #2563EB;">#{{ data_get($item, 'id') }}</strong> &bull; Created: {{ data_get($item, 'created_at') ? \Carbon\Carbon::parse(data_get($item, 'created_at'))->format('d M Y, h:i A') : 'N/A' }}
            </span>
        </div>

        <div style="display: flex; gap: 8px;">
            @if($indexRoute)
                <a href="{{ $indexRoute }}" class="btn btn-outline-white btn-sm">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            @endif
            @if($editRoute)
                <a href="{{ $editRoute }}" class="btn btn-primary-gradient btn-sm">
                    <i class="fa-regular fa-pen-to-square"></i> Edit
                </a>
            @endif
        </div>
    </div>

    <div style="padding: 24px;">
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
            @foreach ($fields as $field)
                @php
                    $fieldName = $field['name'] ?? '';
                    $fieldLabel = $field['label'] ?? ucfirst(str_replace('_', ' ', $fieldName));
                    $fieldSpan = $field['span'] ?? 1;
                    $fieldWrapperStyle = $fieldSpan > 1 ? 'grid-column: span '.$fieldSpan.';' : '';
                @endphp
                <div style="padding: 14px 16px; background: var(--surface-highlight, #F8FAFC); border: 1px solid var(--border, #E8EEF5); border-radius: 8px; {{ $fieldWrapperStyle }}">
                    <div style="font-size: 11.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted, #64748B); margin-bottom: 6px;">
                        {{ $fieldLabel }}
                    </div>
                    <div style="font-size: 14px; font-weight: 500; color: var(--text-primary, #0F172A);">
                        @include('admin.partials.table-cell', ['column' => $field, 'row' => $item])
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
