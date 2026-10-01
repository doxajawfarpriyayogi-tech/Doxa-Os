@php
    $name = $field['name'] ?? '';
    $label = $field['label'] ?? ucfirst(str_replace('_', ' ', $name));
    $type = $field['type'] ?? 'text';
    $required = $field['required'] ?? false;
    $span = $field['span'] ?? 1;
    $placeholder = $field['placeholder'] ?? '';
    $value = old($name, data_get($item, $name, $field['value'] ?? ''));
    $options = $field['options'] ?? [];
    $wrapperStyle = $span > 1 ? 'grid-column: span '.$span.';' : '';
    $help = $field['help'] ?? null;
@endphp

<div class="form-group" style="{{ $wrapperStyle }}">
    @if ($type !== 'checkbox' && $type !== 'hidden')
        <label class="form-label" for="field-{{ $name }}" style="font-size: 13px; font-weight: 600; color: var(--text-secondary, #334155); margin-bottom: 6px; display: block;">
            {{ $label }}
            @if ($required)<span class="required" style="color: #EF4444;">*</span>@endif
        </label>
    @endif

    @if ($type === 'hidden')
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">

    @elseif ($type === 'textarea')
        <textarea 
            class="form-control @error($name) is-invalid @enderror" 
            id="field-{{ $name }}" 
            name="{{ $name }}" 
            rows="{{ $field['rows'] ?? 4 }}" 
            placeholder="{{ $placeholder }}"
            style="width: 100%; border: 1px solid var(--border, #E8EEF5); border-radius: 8px; padding: 10px 14px; font-size: 14px;"
            @if($required) required @endif>{{ $value }}</textarea>

    @elseif ($type === 'select')
        @php
            $isMulti = $field['multiple'] ?? false;
            $inputName = $isMulti ? $name.'[]' : $name;
            $currentValues = is_array($value) ? $value : [$value];
        @endphp
        <select 
            class="form-control @error($name) is-invalid @enderror" 
            id="field-{{ $name }}" 
            name="{{ $inputName }}" 
            style="width: 100%; border: 1px solid var(--border, #E8EEF5); border-radius: 8px; padding: 10px 14px; font-size: 14px; background: #FFF;"
            @if($isMulti) multiple @endif 
            @if($required) required @endif>
            
            @if(!$isMulti && empty($field['no_empty_option']))
                <option value="">{{ $field['empty_label'] ?? '-- Select '.$label.' --' }}</option>
            @endif

            @foreach ($options as $optVal => $optLabel)
                @php
                    $isSelected = in_array((string)$optVal, array_map('strval', $currentValues));
                @endphp
                <option value="{{ $optVal }}" {{ $isSelected ? 'selected' : '' }}>
                    {{ $optLabel }}
                </option>
            @endforeach
        </select>

    @elseif ($type === 'checkbox')
        <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px;">
            <input 
                type="checkbox" 
                id="field-{{ $name }}" 
                name="{{ $name }}" 
                value="1" 
                style="width: 18px; height: 18px; border-radius: 4px; accent-color: #2563EB;"
                {{ !empty($value) ? 'checked' : '' }}>
            <label for="field-{{ $name }}" style="font-size: 13px; font-weight: 500; color: var(--text-secondary, #334155); cursor: pointer;">
                {{ $label }}
            </label>
        </div>

    @elseif ($type === 'file' || $type === 'upload' || $type === 'image')
        <div style="border: 2px dashed var(--border, #E8EEF5); border-radius: 8px; padding: 20px; text-align: center; background: var(--surface-highlight, #F8FAFC);">
            <input 
                type="file" 
                id="field-{{ $name }}" 
                name="{{ $name }}" 
                class="form-control"
                accept="{{ $field['accept'] ?? '*/*' }}"
                style="margin: 0 auto; max-width: 320px;"
                @if($required && empty($value)) required @endif>
            
            @if($value && is_string($value))
                <div style="margin-top: 10px; font-size: 12px; color: var(--text-muted, #64748B);">
                    Current: <a href="{{ asset($value) }}" target="_blank" style="color: #2563EB; font-weight: 600;">View Existing File</a>
                </div>
            @endif
        </div>

    @else
        <input 
            type="{{ $type }}" 
            class="form-control @error($name) is-invalid @enderror" 
            id="field-{{ $name }}" 
            name="{{ $name }}" 
            value="{{ $value }}" 
            placeholder="{{ $placeholder }}"
            step="{{ $field['step'] ?? 'any' }}"
            style="width: 100%; border: 1px solid var(--border, #E8EEF5); border-radius: 8px; padding: 10px 14px; font-size: 14px;"
            @if($required) required @endif>
    @endif

    @if ($help)
        <small style="display: block; margin-top: 4px; font-size: 11.5px; color: var(--text-muted, #64748B);">{{ $help }}</small>
    @endif

    @error($name)
        <div style="color: #DC2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
    @enderror
</div>
