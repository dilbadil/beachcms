@props(['name'])

@error($name)
    <p id="{{ $name }}-error" role="alert" class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p>
@enderror
