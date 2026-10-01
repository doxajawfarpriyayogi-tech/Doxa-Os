@php
    $title = $module['title'] ?? 'Records List';
    $subtitle = $module['subtitle'] ?? 'Manage and monitor all items';
    $createRoute = $module['create_route'] ?? null;
    $createLabel = $module['create_label'] ?? 'Create New';
    $exportRoute = $module['export_route'] ?? null;
    $importRoute = $module['import_route'] ?? null;
    $searchPlaceholder = $module['search_placeholder'] ?? 'Search records...';
    $columns = $columns ?? [];
    $rows = $rows ?? collect();
    $paginator = $paginator ?? ($rows instanceof \Illuminate\Pagination\LengthAwarePaginator ? $rows : null);
    $actions = $module['actions'] ?? ['show' => true, 'edit' => true, 'delete' => true];
    $routePrefix = $module['route_prefix'] ?? null;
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
<div class="card" style="margin-bottom: 20px; border-radius: 12px; border: 1px solid var(--border, #E8EEF5); background: var(--surface, #FFFFFF); padding: 14px 18px;">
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

<!-- Table Card Grid -->
<div class="card" style="border-radius: 12px; border: 1px solid var(--border, #E8EEF5); background: var(--surface, #FFFFFF); overflow: hidden; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);">
    <div style="overflow-x: auto;">
        <table class="table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: var(--surface-elevated, #F8FAFC); border-bottom: 1px solid var(--border, #E8EEF5);">
                    @foreach ($columns as $column)
                        <th style="padding: 12px 16px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted, #64748B);">
                            {{ $column['label'] ?? ucfirst($column['key']) }}
                        </th>
                    @endforeach

                    @if(!empty($actions))
                        <th style="padding: 12px 16px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted, #64748B); text-align: right;">
                            Actions
                        </th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr style="border-bottom: 1px solid var(--border-soft, #F1F5F9); transition: background 0.15s ease;">
                        @foreach ($columns as $column)
                            <td style="padding: 14px 16px; vertical-align: middle;">
                                @include('admin.partials.table-cell', ['column' => $column, 'row' => $row])
                            </td>
                        @endforeach

                        @if(!empty($actions))
                            <td style="padding: 14px 16px; vertical-align: middle; text-align: right;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    @if(!empty($actions['show']) && $routePrefix)
                                        <a href="{{ route($routePrefix.'.show', $row) }}" class="btn btn-outline-white btn-sm" title="View Details" style="padding: 4px 8px; font-size: 12px;">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                    @endif

                                    @if(!empty($actions['edit']) && $routePrefix)
                                        <a href="{{ route($routePrefix.'.edit', $row) }}" class="btn btn-outline-white btn-sm" title="Edit Record" style="padding: 4px 8px; font-size: 12px;">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>
                                    @endif

                                    @if(!empty($actions['delete']) && $routePrefix)
                                        <button 
                                            type="button" 
                                            class="btn btn-outline-white btn-sm" 
                                            title="Delete Record" 
                                            style="padding: 4px 8px; font-size: 12px; color: #DC2626;"
                                            onclick="showConfirmModal('{{ route($routePrefix.'.destroy', $row) }}', 'Delete Record', 'Are you sure you want to delete this item?', 'DELETE', 'Delete')">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + (!empty($actions) ? 1 : 0) }}" style="padding: 30px; text-align: center;">
                            @include('admin.partials.empty-state', [
                                'title' => 'No records found',
                                'description' => 'No matching data found for your query.',
                                'actionLabel' => $createRoute ? $createLabel : null,
                                'actionUrl' => $createRoute
                            ])
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($paginator && $paginator->total() > 0)
        @include('admin.partials.pagination', ['paginator' => $paginator])
    @endif
</div>
