@php
    $title = $module['title'] ?? 'Grid Gallery';
    $subtitle = $module['subtitle'] ?? 'Browse items in responsive card grid format';
    $createRoute = $module['create_route'] ?? null;
    $createLabel = $module['create_label'] ?? 'Add New';
    $exportRoute = $module['export_route'] ?? null;
    $importRoute = $module['import_route'] ?? null;
    $searchPlaceholder = $module['search_placeholder'] ?? 'Search items...';
    $rows = $rows ?? collect();
    $paginator = $paginator ?? ($rows instanceof \Illuminate\Pagination\LengthAwarePaginator ? $rows : null);
    $actions = $module['actions'] ?? ['show' => true, 'edit' => true, 'delete' => true];
    $routePrefix = $module['route_prefix'] ?? null;
    $cardTitleKey = $module['card_title_key'] ?? 'name';
    $cardSubtitleKey = $module['card_subtitle_key'] ?? 'category';
    $cardImageKey = $module['card_image_key'] ?? 'image';
    $cardStatusKey = $module['card_status_key'] ?? 'status';
@endphp

<!-- Page Header & Action Bar -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="font-size: 20px; font-weight: 700; color: var(--text-primary, #0F172A); margin: 0 0 4px 0; font-family: var(--font-display, sans-serif);">
            {{ $title }}
        </h2>
        <p style="font-size: 13px; color: var(--text-muted, #64748B); margin: 0;">
            {{ $subtitle }}
        </p>
    </div>

    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        @if ($exportRoute)
            <a href="{{ $exportRoute }}" class="btn btn-outline-white btn-sm">
                <i class="fa-solid fa-file-export"></i> Export
            </a>
        @endif

        @if ($importRoute)
            <button type="button" class="btn btn-outline-white btn-sm" onclick="openModal('import-modal')">
                <i class="fa-solid fa-file-import"></i> Import
            </button>
        @endif

        @if ($createRoute)
            <a href="{{ $createRoute }}" class="btn btn-primary-gradient btn-sm">
                <i class="fa-solid fa-plus"></i> {{ $createLabel }}
            </a>
        @endif
    </div>
</div>

<!-- Filters & Search Toolbar -->
<div class="card" style="margin-bottom: 24px; border-radius: 12px; border: 1px solid var(--border, #E8EEF5); background: var(--surface, #FFFFFF); padding: 14px 18px;">
    <form method="GET" action="" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 10px; flex: 1; min-width: 260px;">
            <div style="position: relative; width: 100%; max-width: 380px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-faint, #94A3B8); font-size: 13px;"></i>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="{{ $searchPlaceholder }}" 
                    class="form-control" 
                    style="padding-left: 34px; height: 38px; border-radius: 8px; border: 1px solid var(--border, #E8EEF5); font-size: 13px; width: 100%;">
            </div>

            @if(isset($filters) && count($filters) > 0)
                @foreach($filters as $filterKey => $filter)
                    <select name="{{ $filterKey }}" onchange="this.form.submit()" class="form-control" style="height: 38px; border-radius: 8px; border: 1px solid var(--border, #E8EEF5); font-size: 13px; padding: 0 12px; background: #FFF;">
                        <option value="">{{ $filter['label'] ?? 'All' }}</option>
                        @foreach($filter['options'] as $fVal => $fLabel)
                            <option value="{{ $fVal }}" {{ request($filterKey) == (string)$fVal ? 'selected' : '' }}>
                                {{ $fLabel }}
                            </option>
                        @endforeach
                    </select>
                @endforeach
            @endif
        </div>

        <div style="display: flex; gap: 8px;">
            @if(request()->hasAny(array_merge(['search'], array_keys($filters ?? []))))
                <a href="{{ url()->current() }}" class="btn btn-outline-white btn-sm" title="Clear Filters" style="height: 38px; display: inline-flex; align-items: center;">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            @endif
            <button type="submit" class="btn btn-primary-gradient btn-sm" style="height: 38px;">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
        </div>
    </form>
</div>

<!-- Responsive Card Grid Container -->
@if(count($rows) > 0)
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-bottom: 24px;">
        @foreach($rows as $row)
            @php
                $cardTitle = data_get($row, $cardTitleKey, 'Untitled');
                $cardSubtitle = data_get($row, $cardSubtitleKey, '');
                $cardImage = data_get($row, $cardImageKey, null);
                $cardStatus = data_get($row, $cardStatusKey, null);
            @endphp
            <div class="card" style="border-radius: 12px; border: 1px solid var(--border, #E8EEF5); background: var(--surface, #FFFFFF); overflow: hidden; display: flex; flex-direction: column; transition: transform 0.2s ease, box-shadow 0.2s ease; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);">
                @if($cardImage)
                    <div style="height: 160px; overflow: hidden; position: relative; background: var(--surface-highlight, #F1F5F9);">
                        <img src="{{ asset($cardImage) }}" alt="{{ $cardTitle }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @if($cardStatus)
                            <span class="badge badge-accent" style="position: absolute; top: 12px; right: 12px; font-size: 11px; padding: 4px 8px; border-radius: 6px; background: rgba(15, 23, 42, 0.75); color: #FFF; backdrop-filter: blur(4px);">
                                {{ $cardStatus }}
                            </span>
                        @endif
                    </div>
                @endif

                <div style="padding: 18px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                            <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-primary, #0F172A); font-family: var(--font-display, sans-serif);">
                                {{ $cardTitle }}
                            </h4>
                            @if(!$cardImage && $cardStatus)
                                <span class="badge badge-success" style="font-size: 11px; padding: 3px 8px; border-radius: 4px;">
                                    {{ $cardStatus }}
                                </span>
                            @endif
                        </div>

                        @if($cardSubtitle)
                            <p style="margin: 0 0 12px 0; font-size: 12.5px; color: var(--text-muted, #64748B);">
                                {{ $cardSubtitle }}
                            </p>
                        @endif

                        @if(isset($columns) && count($columns) > 0)
                            <div style="display: flex; flex-direction: column; gap: 6px; margin: 12px 0; font-size: 12.5px; border-top: 1px dashed var(--border, #E8EEF5); padding-top: 10px;">
                                @foreach($columns as $col)
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="color: var(--text-muted, #64748B); font-size: 12px;">{{ $col['label'] ?? ucfirst($col['key']) }}:</span>
                                        <span style="font-weight: 500;">
                                            @include('admin.partials.table-cell', ['column' => $col, 'row' => $row])
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Card Actions Footer -->
                    @if(!empty($actions))
                        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-soft, #F1F5F9); padding-top: 12px; margin-top: 12px;">
                            <span style="font-size: 11.5px; color: var(--text-faint, #94A3B8); font-family: var(--font-mono, monospace);">
                                #{{ data_get($row, 'id') }}
                            </span>
                            <div style="display: inline-flex; gap: 6px; align-items: center;">
                                @if(!empty($actions['show']) && $routePrefix)
                                    <a href="{{ route($routePrefix.'.show', $row) }}" class="btn btn-outline-white btn-sm" title="View Details" style="padding: 4px 8px; font-size: 12px;">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                @endif

                                @if(!empty($actions['edit']) && $routePrefix)
                                    <a href="{{ route($routePrefix.'.edit', $row) }}" class="btn btn-outline-white btn-sm" title="Edit" style="padding: 4px 8px; font-size: 12px;">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                @endif

                                @if(!empty($actions['delete']) && $routePrefix)
                                    <button 
                                        type="button" 
                                        class="btn btn-outline-white btn-sm" 
                                        title="Delete" 
                                        style="padding: 4px 8px; font-size: 12px; color: #DC2626;"
                                        onclick="showConfirmModal('{{ route($routePrefix.'.destroy', $row) }}', 'Delete Item', 'Are you sure you want to delete this record?', 'DELETE', 'Delete')">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@else
    @include('admin.partials.empty-state', [
        'title' => 'No items found in grid',
        'description' => 'No matching data found for your search or filter selection.',
        'actionLabel' => $createRoute ? $createLabel : null,
        'actionUrl' => $createRoute
    ])
@endif

@if ($paginator && $paginator->total() > 0)
    <div style="border-radius: 12px; border: 1px solid var(--border, #E8EEF5); overflow: hidden; background: var(--surface, #FFFFFF);">
        @include('admin.partials.pagination', ['paginator' => $paginator])
    </div>
@endif
