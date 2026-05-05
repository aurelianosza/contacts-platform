@props(['type' => 'button', 'variant' => 'primary'])

<button {{ $attributes->merge(['type' => $type, 'class' => 'btn btn-' . $variant]) }}>
    {{ $slot }}
</button>
