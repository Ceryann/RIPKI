@props(['tone' => 'slate'])
@php
    $toneClasses = match ($tone) {
        'green' => 'bg-emerald-50 text-emerald-800 ring-emerald-600/25',
        'red' => 'bg-red-50 text-red-800 ring-red-600/25',
        'amber' => 'bg-amber-50 text-amber-800 ring-amber-600/25',
        'blue' => 'bg-[#EBF3FA] text-[#065B98] ring-[#065B98]/25',
        default => 'bg-[#EEF3F8] text-[#193546] ring-[#C5D3E0]',
    };
@endphp
<span {{ $attributes->class(['inline-flex items-center rounded-[4px] px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset tabular-nums', $toneClasses]) }}>{{ $slot }}</span>
