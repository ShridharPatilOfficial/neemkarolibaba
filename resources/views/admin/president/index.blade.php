@extends('admin.layouts.app')
@section('title', 'President Message')

@section('content')
<div class="flex justify-between items-center mb-5">
    <p class="text-gray-500 text-sm">Manage president/leader message shown on home page</p>
    <a href="{{ route('admin.president.create') }}" class="bg-purple-900 hover:bg-purple-800 text-white font-bold py-2 px-4 rounded-lg text-sm transition">
        <i class="fas fa-plus mr-1"></i> Add Message
    </a>
</div>
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div class="flex flex-wrap items-center gap-3">
        @include('admin.partials.list-search', ['placeholder' => 'Search name, title or message…'])
        @if(request('q'))
        <span class="text-xs text-gray-500">{{ $messages->total() }} result(s)</span>
        @endif
    </div>
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold w-16">Photo</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold">Name</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold">Title</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold">Message</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold w-20">Active</th>
                <th class="py-3 px-4 text-left text-gray-600 font-semibold w-28">Created</th>
                <th class="py-3 px-4 text-right text-gray-600 font-semibold w-24">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                <td class="py-3 px-4">
                    @if($msg->photo_url)
                        <img src="{{ str_starts_with($msg->photo_url, 'http') ? $msg->photo_url : asset('storage/' . $msg->photo_url) }}"
                             class="w-10 h-10 rounded-full object-cover border-2 border-purple-100 shadow-sm" alt="">
                    @else
                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                            <i class="fas fa-user text-purple-400 text-sm"></i>
                        </div>
                    @endif
                </td>
                <td class="py-3 px-4 font-medium text-gray-800">{{ $msg->president_name }}</td>
                <td class="py-3 px-4 text-gray-500">{{ $msg->president_title }}</td>
                <td class="py-3 px-4 text-gray-600 text-xs">{{ Str::limit($msg->message, 80) }}</td>
                <td class="py-3 px-4">
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-bold {{ $msg->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $msg->is_active ? 'Yes' : 'No' }}
                    </span>
                </td>
                <td class="py-3 px-4 text-gray-500 text-xs whitespace-nowrap" title="{{ $msg->created_at?->format('d M Y, h:i A') }}">{{ $msg->created_at?->format('d M Y') }}</td>
                <td class="py-3 px-4 text-right">
                    <a href="{{ route('admin.president.edit', $msg) }}" class="text-blue-600 hover:text-blue-800 mr-2 text-xs font-semibold">Edit</a>
                    <form method="POST" action="{{ route('admin.president.destroy', $msg) }}" class="inline" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:text-red-700 text-xs font-semibold">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="py-10 text-center text-gray-400">No messages yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($messages->hasPages())
    <div class="px-4 py-3 border-t border-gray-100">{{ $messages->links() }}</div>
    @endif
</div>
@endsection
