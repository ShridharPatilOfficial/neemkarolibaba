@extends('layouts.app')
@section('title', 'Announcements — '.$siteName)
@section('meta_desc', 'Latest news, upcoming events and updates from '.$siteName.'.')
@section('canonical', route('announcements'))

@section('content')

{{-- Banner --}}
<div class="page-banner py-20 px-4 text-white relative">
    <div class="relative z-10 max-w-4xl mx-auto">
        <span class="section-tag" style="color:#f97316">Stay Informed</span>
        <h1 class="text-4xl md:text-5xl font-black mt-1 mb-2">Announcements</h1>
        <p class="text-purple-200 text-sm">News, upcoming events and updates from {{ $siteName }}</p>
        <nav class="flex mt-3 text-sm items-center gap-1" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="text-orange-400 hover:underline">Home</a>
            <i class="fas fa-chevron-right text-gray-500 text-xs"></i>
            <span class="text-gray-300">Announcements</span>
        </nav>
    </div>
</div>

<section class="py-16 px-4 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto">

        {{-- Status tabs --}}
        <div class="an-tabs">
            @foreach(['all' => 'All', 'current' => 'Current', 'expired' => 'Expired'] as $key => $label)
            <a href="{{ $key === 'all' ? route('announcements') : route('announcements', ['status' => $key]) }}"
               class="an-tab {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>

        @if($announcements->count())
        <div class="an-list">
            @foreach($announcements as $a)
            @php
                $t       = $a->tag_info;
                $expired = $a->is_expired;
            @endphp
            <article id="announcement-{{ $a->id }}" class="an-card {{ $expired ? 'is-expired' : '' }}" style="--tag: {{ $t['color'] }};">

                {{-- Poster / photo: shown whole (never cropped); click to enlarge --}}
                <div class="an-media">
                    @if($a->photo_url)
                        <img src="{{ $a->photo_url }}" alt="{{ $a->short_name }}" loading="lazy"
                             onclick="imgLb(this)" data-caption="{{ $a->short_name }}">
                    @else
                        <i class="fas {{ $t['icon'] }} an-placeholder"></i>
                    @endif
                    <span class="an-tag"><i class="fas {{ $t['icon'] }}"></i> {{ $t['label'] }}</span>
                    <span class="an-status {{ $expired ? 'an-status-expired' : 'an-status-live' }}">
                        {{ $expired ? 'Expired' : 'Current' }}
                    </span>
                </div>

                {{-- Text --}}
                <div class="an-body">
                    <h2 class="an-title">{{ $a->short_name }}</h2>

                    <div class="an-meta">
                        <span class="an-chip">
                            <i class="fas fa-hourglass-half"></i>
                            {{ $expired ? 'Expired on' : 'Valid till' }} {{ $a->expiry_date?->format('d M Y') }}
                        </span>
                        <span class="an-chip">
                            <i class="far fa-calendar"></i>
                            Posted {{ $a->created_at?->format('d M Y') }}
                        </span>
                    </div>

                    @if($a->description)
                    <div class="an-desc rich-text card-desc-truncated" id="andesc-{{ $a->id }}">
                        {!! $a->description !!}
                    </div>
                    <button class="card-read-more" onclick="toggleDesc('andesc-{{ $a->id }}', this)">
                        Read More <i class="fas fa-chevron-down text-[10px]"></i>
                    </button>
                    @endif
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-10">{{ $announcements->links() }}</div>
        @else
        <div class="an-empty">
            <i class="fas fa-bullhorn" style="font-size:3.5rem;color:#e9d5ff;"></i>
            <p class="text-gray-500 text-lg font-semibold mt-4">
                {{ $status === 'expired' ? 'No expired announcements' : 'No announcements right now' }}
            </p>
            <p class="text-gray-400 text-sm mt-1">Please check back soon.</p>
        </div>
        @endif

    </div>
</section>
@endsection
