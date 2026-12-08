@props(['column', 'label', 'type', 'sort', 'dir'])

@php
    $active = $sort === $column;
    $nextDir = $active && $dir === 'asc' ? 'desc' : 'asc';
    $url = route('letters.index', array_merge(
        request()->except(['page', 'sort', 'dir']),
        ['type' => $type, 'sort' => $column, 'dir' => $nextDir]
    ));
@endphp

<th {{ $attributes->merge(['class' => 'table-head']) }} aria-sort="{{ $active ? ($dir === 'asc' ? 'ascending' : 'descending') : 'none' }}">
    <a href="{{ $url }}" class="group inline-flex items-center gap-1 {{ $active ? 'text-slate-900' : 'hover:text-slate-700' }}" title="Urutkan berdasarkan {{ $label }}">
        {{ $label }}
        @if ($active)
            <svg class="size-3.5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $dir === 'asc' ? 'm4.5 15.75 7.5-7.5 7.5 7.5' : 'm19.5 8.25-7.5 7.5-7.5-7.5' }}" />
            </svg>
        @else
            <svg class="size-3.5 text-slate-300 transition group-hover:text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9 12 5.25 15.75 9M8.25 15 12 18.75 15.75 15" />
            </svg>
        @endif
    </a>
</th>
