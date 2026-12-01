{{--
    Search box for admin listing pages.
    Keeps the other filters (status, category, sort…) when searching.
    Optional: $placeholder
--}}
@php
    $searchTerm = (string) request('q', '');
    $keepParams = collect(request()->except(['q', 'page']))
        ->filter(fn ($v) => is_scalar($v) && $v !== '');
@endphp
<form method="GET" action="{{ url()->current() }}" class="flex items-center gap-2">
    @foreach($keepParams as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
    <div class="relative">
        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
        <input type="search" name="q" value="{{ $searchTerm }}" maxlength="100"
               placeholder="{{ $placeholder ?? 'Search…' }}"
               class="w-64 pl-10 pr-3 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:border-purple-400">
    </div>
    <button type="submit" class="bg-purple-900 hover:bg-purple-800 text-white text-sm font-semibold px-3 py-2 rounded-lg transition">
        Search
    </button>
    @if($searchTerm !== '')
    <a href="{{ url()->current() }}{{ $keepParams->isNotEmpty() ? '?' . http_build_query($keepParams->all()) : '' }}"
       class="text-xs font-semibold text-red-500 hover:text-red-700 whitespace-nowrap">
        <i class="fas fa-times mr-1"></i>Clear
    </a>
    @endif
</form>
