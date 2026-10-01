@php
    $title = $module['title'] ?? 'Record Form';
    $action = $module['form_action'] ?? '#';
    $method = strtoupper($module['form_method'] ?? 'POST');
    $fields = $module['fields'] ?? [];
    $item = $item ?? null;
    $submitLabel = $module['submit_label'] ?? ($method === 'PUT' || $method === 'PATCH' ? 'Update Changes' : 'Save Record');
    $cancelRoute = $module['cancel_route'] ?? ($module['index_route'] ?? null);
    $breadcrumbs = $breadcrumbs ?? [
        ($module['index_title'] ?? 'Records') => $cancelRoute,
        $title => null
    ];
@endphp

@include('admin.partials.breadcrumb', ['items' => $breadcrumbs, 'title' => $title])

<div class="card" style="border-radius: 12px; border: 1px solid var(--border, #E8EEF5); background: var(--surface, #FFFFFF); box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03); max-width: 900px; margin: 0 auto;">
    <div style="padding: 24px 28px; border-bottom: 1px solid var(--border, #E8EEF5); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="margin: 0 0 4px 0; font-size: 16px; font-weight: 700; color: var(--text-primary, #0F172A); font-family: var(--font-display, sans-serif);">
                {{ $title }}
            </h3>
            <p style="margin: 0; font-size: 13px; color: var(--text-muted, #64748B);">
                Fill in the required information below to proceed.
            </p>
        </div>
    </div>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" style="padding: 28px;">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 28px;">
            @foreach ($fields as $field)
                @include('admin.partials.form-field', ['field' => $field, 'item' => $item])
            @endforeach
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border, #E8EEF5); padding-top: 20px;">
            @if($cancelRoute)
                <a href="{{ $cancelRoute }}" class="btn btn-outline-white">
                    Cancel
                </a>
            @endif
            <button type="submit" class="btn btn-primary-gradient">
                <i class="fa-solid fa-check"></i> {{ $submitLabel }}
            </button>
        </div>
    </form>
</div>
