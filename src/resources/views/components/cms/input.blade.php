@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-semibold text-sea-navy">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error"
        @elseif ($hint) aria-describedby="{{ $name }}-hint" @endif
        {{ $attributes->class('w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sea-navy focus:border-sea-ocean focus:outline-2 focus:outline-offset-1 focus:outline-sea-ocean') }}>
    @if ($hint && ! $errors->has($name))
        <p id="{{ $name }}-hint" class="mt-1 text-sm text-slate-600">{{ $hint }}</p>
    @endif
    <x-cms.field-error :name="$name" />
</div>
