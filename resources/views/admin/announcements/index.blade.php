@extends('admin.layouts.app')
@section('title', 'Announcements')

@section('content')
<div class="flex justify-between items-center mb-5">
    <p class="text-gray-500 text-sm">
        Items scroll in the "Latest" ticker until their expiry date, then move to "Expired" on the public Announcements page.
    </p>
    <a href="{{ route('admin.announcements.create') }}" class="bg-purple-900 hover:bg-purple-800 text-white font-bold py-2 px-4 rounded-lg text-sm transition">
        <i class="fas fa-plus mr-1"></i> Add Announcement
    </a>
</div>

<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div class="flex flex-wrap items-center gap-3">
        @include('admin.partials.list-search', ['placeholder' => 'Search name, tag or description…'])
        @if(request('q'))
        <span class="text-xs text-gray-500">{{ $announcements->total() }} result(s)</span>
        @endif
    </div>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold w-20">Photo</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold w-28">Tag</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold">Short Name</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold w-32">Expiry Date</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold w-24">Status</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold w-28">Created</th>
                <th class="py-3 px-4 text-right text-gray-600 font-semibold w-24">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($announcements as $a)
            @php
                $t = $a->tag_info;
                if (!$a->is_active)    { $statusLabel = 'Hidden';  $statusCls = 'bg-gray-100 text-gray-500'; }
                elseif ($a->is_expired) { $statusLabel = 'Expired'; $statusCls = 'bg-red-100 text-red-700'; }
                else                    { $statusLabel = 'Live';    $statusCls = 'bg-green-100 text-green-700'; }
            @endphp
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                <td class="py-3 px-4">
                    @if($a->photo_url)
                        <img src="{{ $a->photo_url }}" class="w-12 h-10 object-cover rounded-lg border border-gray-200" alt="">
                    @else
                        <div class="w-12 h-10 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center">
                            <i class="fas {{ $t['icon'] }} text-xs" style="color: {{ $t['color'] }};"></i>
                        </div>
                    @endif
                </td>
                <td class="py-3 px-4">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold text-white" style="background: {{ $t['color'] }};">
                        <i class="fas {{ $t['icon'] }}"></i> {{ $t['label'] }}
                    </span>
                </td>
                <td class="py-3 px-4 font-medium text-gray-800">{{ $a->short_name }}</td>
                <td class="py-3 px-4 text-gray-500 text-xs">{{ $a->expiry_date?->format('d M Y') }}</td>
                <td class="py-3 px-4">
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold {{ $statusCls }}">{{ $statusLabel }}</span>
                </td>
                <td class="py-3 px-4 text-gray-500 text-xs whitespace-nowrap" title="{{ $a->created_at?->format('d M Y, h:i A') }}">{{ $a->created_at?->format('d M Y') }}</td>
                <td class="py-3 px-4 text-right">
                    <a href="{{ route('admin.announcements.edit', $a) }}" class="text-blue-600 hover:text-blue-800 mr-2 text-xs font-semibold">Edit</a>
                    <form method="POST" action="{{ route('admin.announcements.destroy', $a) }}" class="inline" onsubmit="return confirm('Delete this announcement?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:text-red-700 text-xs font-semibold">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="py-10 text-center text-gray-400">No announcements yet. Click "Add Announcement" to create one.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($announcements->hasPages())
    <div class="px-4 py-3 border-t border-gray-100">{{ $announcements->links() }}</div>
    @endif
</div>
@endsection
