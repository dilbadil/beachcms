@props(['type' => 'success'])

<div role="{{ $type === 'error' ? 'alert' : 'status' }}"
    @class([
        'rounded-lg border px-4 py-3 text-sm font-medium',
        'border-red-200 bg-red-50 text-red-800' => $type === 'error',
        'border-sea-blue/40 bg-sea-mist text-sea-navy' => $type !== 'error',
    ])>
    {{ $slot }}
</div>
