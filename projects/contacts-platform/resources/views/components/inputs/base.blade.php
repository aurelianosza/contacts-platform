@props(['label', 'name', 'type' => 'text', 'value' => '', 'required' => false])

<div class="mb-4">
    <div class="d-flex flex-column">

        <label for="{{ $name }}" class="form-label">
            {{ $label }}
            @if($required)
            <span class="text-danger">*</span>
            @endif
        </label>
        
        <input 
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            {{ $attributes->merge(['class' => 'form-control ' . ($errors->has($name) ? 'is-invalid' : '')]) }}
            @if($required) required @endif
        />
        
        @error($name)
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>
