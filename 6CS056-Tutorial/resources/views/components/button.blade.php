@props([
'type' => 'button',
'variant' => 'primary'
])

<button type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50',
        'bg-blue-600 text-white hover:bg-blue-700' => $variant === 'primary',
        'bg-slate-100 text-slate-700 hover:bg-slate-200' => $variant === 'secondary',
        'bg-red-50 text-red-700 hover:bg-red-100' => $variant === 'danger',
    ]) }}>
    {{ $slot }}
</button>