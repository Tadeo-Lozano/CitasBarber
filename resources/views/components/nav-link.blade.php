@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center self-center rounded-full bg-slate-900 px-3 py-1.5 text-sm font-semibold text-white shadow-sm'
            : 'inline-flex items-center self-center rounded-full px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
