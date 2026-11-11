@props(['name' => 'arrow-right', 'size' => 24])

<svg
    {{ $attributes->merge([
        'class' => 'as-icon',
        'width' => $size,
        'height' => $size,
        'aria-hidden' => 'true',
        'focusable' => 'false',
    ]) }}
>
    <use href="#i-{{ $name }}"></use>
</svg>
