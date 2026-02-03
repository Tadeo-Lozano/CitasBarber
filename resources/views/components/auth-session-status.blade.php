@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl bg-emerald-50 px-3 py-2 text-sm text-emerald-700']) }}>
        {{ $status }}
    </div>
@endif
