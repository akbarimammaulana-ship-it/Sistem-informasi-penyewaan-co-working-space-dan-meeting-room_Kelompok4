@props(['value'])

<label {{ $attributes->merge(['class' => 'wh-label']) }}>
    {{ $value ?? $slot }}
</label>
