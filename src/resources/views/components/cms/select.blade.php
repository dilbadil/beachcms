@props(['name', 'label', 'options', 'value' => null])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-semibold text-sea-navy">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}"
        @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
        {{ $attributes->class('w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sea-navy focus:outline-2 focus:outline-offset-1 focus:outline-sea-ocean') }}>
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected(old($name, $value) == $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    <x-cms.field-error :name="$name" />
</div>
