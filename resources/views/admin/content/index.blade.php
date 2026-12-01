@extends('admin.layouts.app')
@section('title', ucfirst(str_replace('-', ' ', $type)))

@section('content')
@php $displayOrder = request('sort') === 'order'; @endphp
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div class="flex items-center gap-3">
        <p class="text-gray-500 text-sm">Manage {{ strtolower($cfg['label']) }} records · choose <strong>Display order</strong> to drag &amp; reorder</p>
    </div>
    <div class="flex items-center gap-2 flex-wrap">

        {{-- Status filter --}}
        <select onchange="location.href=this.value" class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-purple-400 bg-white">
            <option value="{{ route('admin.content.index', $type) }}">All Status</option>
            <option value="{{ route('admin.content.index', $type) }}?{{ http_build_query(['status' => 'active']) }}"
                {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="{{ route('admin.content.index', $type) }}?{{ http_build_query(['status' => 'inactive']) }}"
                {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>

        <a href="{{ route('admin.content.create', $type) }}" class="bg-purple-900 hover:bg-purple-800 text-white font-bold py-2 px-4 rounded-lg text-sm transition">
            <i class="fas fa-plus mr-1"></i> Add {{ $cfg['label'] }}
        </a>
    </div>
</div>

<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div class="flex flex-wrap items-center gap-3">
        @include('admin.partials.list-search', ['placeholder' => 'Search heading or description…'])
        @if(request('q'))
        <span class="text-xs text-gray-500">{{ $items->total() }} result(s)</span>
        @endif
    </div>
    @include('admin.partials.list-order-toggle')
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm" style="table-layout:fixed">
        <colgroup>
            <col style="width:36px">
            <col style="width:80px">
            <col style="width:180px">{{-- Heading --}}
            <col>{{-- Description takes remaining space --}}
            <col style="width:48px">{{-- Sort # --}}
            <col style="width:90px">{{-- Created --}}
            <col style="width:60px">{{-- Active --}}
            <col style="width:100px">{{-- Actions --}}
        </colgroup>
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="py-3 px-3 text-gray-400"><i class="fas fa-grip-vertical text-xs"></i></th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold">Media</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold">Heading</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold">Description</th>
                <th class="py-3 px-3 text-center text-gray-600 font-semibold">#</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold">Created</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold">Active</th>
                <th class="py-3 px-4 text-right text-gray-600 font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody id="sortable-body" data-reorder-url="{{ route('admin.content.reorder', $type) }}" data-offset="{{ max(0, ($items->firstItem() ?? 1) - 1) }}">
            @forelse($items as $item)
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition sortable-row" data-id="{{ $item->id }}">
                <td class="py-3 px-3 text-gray-300 cursor-grab drag-handle">@if($displayOrder)<i class="fas fa-grip-vertical text-sm"></i>@endif</td>
                <td class="py-3 px-4">
                    @if($item->image_url)
                        <img src="{{ str_starts_with($item->image_url, 'http') ? $item->image_url : asset('storage/' . $item->image_url) }}"
                             class="w-16 h-10 object-cover rounded" alt="">
                    @elseif($item->youtube_url)
                        <i class="fab fa-youtube text-red-500 text-xl"></i>
                    @else
                        <i class="fas fa-image text-gray-300 text-xl"></i>
                    @endif
                </td>
                <td class="py-3 px-4 font-medium text-gray-800 truncate" title="{{ $item->heading }}">{{ $item->heading }}</td>
                <td class="py-3 px-4 text-gray-500 text-xs truncate" title="{{ strip_tags($item->description) }}">{{ Str::limit(strip_tags($item->description), 80) }}</td>
                <td class="py-3 px-3 text-center text-gray-500 text-xs font-mono font-semibold">{{ $item->sort_order }}</td>
                <td class="py-3 px-4 text-gray-500 text-xs font-semibold">{{ $item->created_at?->format('d M Y') }}</td>
                <td class="py-3 px-4">
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold {{ $item->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $item->is_active ? 'Yes' : 'No' }}
                    </span>
                </td>
                <td class="py-3 px-4 text-right">
                    <a href="{{ route('admin.content.edit', [$type, $item->id]) }}" class="text-blue-600 hover:text-blue-800 mr-2 text-xs font-semibold">Edit</a>
                    <form method="POST" action="{{ route('admin.content.destroy', [$type, $item->id]) }}" class="inline" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:text-red-700 text-xs font-semibold">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="py-16 text-center text-gray-400">
                    <i class="fas fa-calendar-times text-4xl mb-3 block text-gray-200"></i>
                    No {{ strtolower($cfg['label']) }} records found.
                    <a href="{{ route('admin.content.create', $type) }}" class="text-purple-600 hover:underline ml-1">Add one?</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-4">{{ $items->appends(request()->query())->links() }}</div>

@push('scripts')
@if($displayOrder)<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>@endif
<script>
(function() {
    const tbody = document.getElementById('sortable-body');
    if (!tbody || typeof Sortable === 'undefined') return; // drag only in Display order
    const csrfToken = () => document.querySelector('meta[name=csrf-token]')?.content
                          || document.querySelector('input[name=_token]')?.value
                          || '';
    Sortable.create(tbody, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function() {
            const ids = Array.from(tbody.querySelectorAll('.sortable-row')).map(r => r.dataset.id);
            fetch(tbody.dataset.reorderUrl, {
                method: 'POST',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN': csrfToken()},
                body: JSON.stringify({ ids, offset: parseInt(tbody.dataset.offset || '0', 10) })
            }).then(r => {
                if (!r.ok) console.warn('Reorder save failed', r.status);
            }).catch(e => console.warn('Reorder error', e));
        }
    });
})();
</script>
@endpush
@endsection
