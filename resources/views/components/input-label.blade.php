@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-indigo-900']) }}>
    {{ $value ?? $slot }}
</label>
