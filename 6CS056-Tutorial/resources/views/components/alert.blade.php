@props([
'type' => 'success'
])

<div @class([
    'mb-5 rounded-md border px-4 py-3 text-sm',
    'border-green-200 bg-green-50 text-green-800' => $type === 'success',
    'border-red-200 bg-red-50 text-red-800' => $type === 'error',
]) role="status">
    {{ $slot }}
</div>