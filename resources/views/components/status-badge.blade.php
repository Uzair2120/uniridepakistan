@props([
    'status',
])

@php
    $value = $status instanceof \BackedEnum ? (string) $status->value : (string) $status;
    $label = method_exists($status, 'label') ? $status->label() : ucfirst($value);

    [$classes, $dot] = match ($value) {
        'open', 'accepted', 'resolved' => ['bg-emerald-50 text-emerald-800 border-emerald-200', 'bg-emerald-500'],
        'full', 'pending' => ['bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500'],
        'completed' => ['bg-slate-100 text-slate-700 border-slate-300', 'bg-slate-500'],
        'cancelled', 'rejected' => ['bg-red-50 text-red-800 border-red-200', 'bg-red-500'],
        default => ['bg-slate-100 text-slate-700 border-slate-200', 'bg-slate-400'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
    {{ $label }}
</span>
