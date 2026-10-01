@props([
    'columns' => 2,
    'gap' => '20px',
    'fields' => [],
    'item' => null
])

<div class="form-grid" style="display: grid; grid-template-columns: repeat({{ $columns }}, minmax(0, 1fr)); gap: {{ $gap }}; width: 100%;">
    @if(isset($fields) && count($fields) > 0)
        @foreach ($fields as $field)
            @include('admin.partials.form-field', ['field' => $field, 'item' => $item])
        @endforeach
    @else
        {{ $slot ?? '' }}
    @endif
</div>
