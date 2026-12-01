{{--
    Order switch for lists that support drag-to-reorder.
    Default: newest created first. "Display order" = order used on the website; drag rows there.
--}}
@php
    $displayOrder = request('sort') === 'order';
    $baseParams   = collect(request()->except(['sort', 'page']))->filter(fn ($v) => is_scalar($v) && $v !== '');
@endphp
<div class="flex items-center gap-2 text-sm">
    <a href="{{ url()->current() }}{{ $baseParams->isNotEmpty() ? '?' . http_build_query($baseParams->all()) : '' }}"
       class="px-3 py-2 rounded-lg font-semibold transition {{ !$displayOrder ? 'bg-purple-900 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
        <i class="fas fa-clock mr-1"></i> Newest first
    </a>
    <a href="{{ url()->current() }}?{{ http_build_query($baseParams->merge(['sort' => 'order'])->all()) }}"
       class="px-3 py-2 rounded-lg font-semibold transition {{ $displayOrder ? 'bg-purple-900 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
       title="The order used on the website — drag rows to change it">
        <i class="fas fa-grip-vertical mr-1"></i> Display order
    </a>
</div>
