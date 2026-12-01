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

                {{-- Compact poster — opens the details popup --}}
                <button type="button" class="an-media" data-an-open="{{ $a->id }}" aria-label="View details: {{ $a->short_name }}">
                    @if($a->photo_url)
                        <img src="{{ $a->photo_url }}" alt="{{ $a->short_name }}" loading="lazy">
                    @else
                        <i class="fas {{ $t['icon'] }} an-placeholder"></i>
                    @endif
                </button>

                <div class="an-body">
                    <div class="an-badges">
                        <span class="an-tag"><i class="fas {{ $t['icon'] }}"></i> {{ $t['label'] }}</span>
                        <span class="an-status {{ $expired ? 'an-status-expired' : 'an-status-live' }}">{{ $expired ? 'Expired' : 'Current' }}</span>
                    </div>

                    <h2 class="an-title">
                        <a href="#announcement-{{ $a->id }}" data-an-open="{{ $a->id }}">{{ $a->short_name }}</a>
                    </h2>

                    <div class="an-meta">
                        <span class="an-chip"><i class="fas fa-hourglass-half"></i>{{ $expired ? 'Expired on' : 'Valid till' }} {{ $a->expiry_date?->format('d M Y') }}</span>
                        <span class="an-chip"><i class="far fa-calendar"></i>Posted {{ $a->created_at?->format('d M Y') }}</span>
                    </div>

                    @if($a->preview)
                    <p class="an-preview">{{ $a->preview }}</p>
                    @endif

                    <button type="button" class="an-more" data-an-open="{{ $a->id }}">
                        View Details <i class="fas fa-arrow-right"></i>
                    </button>
                </div>

                {{-- Full details, copied into the popup when opened --}}
                <template id="an-full-{{ $a->id }}">
                    @if($a->photo_url)
                    <div class="an-m-media">
                        <img src="{{ $a->photo_url }}" alt="{{ $a->short_name }}" onclick="imgLb(this)" data-caption="{{ $a->short_name }}">
                    </div>
                    @endif
                    <div class="an-m-content" style="--tag: {{ $t['color'] }};">
                        <div class="an-badges">
                            <span class="an-tag"><i class="fas {{ $t['icon'] }}"></i> {{ $t['label'] }}</span>
                            <span class="an-status {{ $expired ? 'an-status-expired' : 'an-status-live' }}">{{ $expired ? 'Expired' : 'Current' }}</span>
                        </div>
                        <h2 class="an-m-title" id="an-modal-title">{{ $a->short_name }}</h2>
                        <div class="an-meta">
                            <span class="an-chip"><i class="fas fa-hourglass-half"></i>{{ $expired ? 'Expired on' : 'Valid till' }} {{ $a->expiry_date?->format('d M Y') }}</span>
                            <span class="an-chip"><i class="far fa-calendar"></i>Posted {{ $a->created_at?->format('d M Y') }}</span>
                        </div>
                        @if($a->description_html)
                        <div class="an-desc rich-text">{!! $a->description_html !!}</div>
                        @endif
                    </div>
                </template>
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

{{-- Details popup --}}
<div id="an-modal" class="an-modal" aria-hidden="true">
    <div class="an-modal-backdrop" data-an-close></div>
    <div class="an-modal-panel" role="dialog" aria-modal="true" aria-labelledby="an-modal-title">
        <button type="button" class="an-modal-close" data-an-close aria-label="Close"><i class="fas fa-times"></i></button>
        <div class="an-modal-scroll" id="an-modal-body"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var modal = document.getElementById('an-modal');
    var body  = document.getElementById('an-modal-body');
    if (!modal) return;

    function openAnnouncement(id) {
        var tpl = document.getElementById('an-full-' + id);
        if (!tpl) return;
        body.innerHTML = '';
        body.appendChild(tpl.content.cloneNode(true));
        body.scrollTop = 0;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        modal.querySelector('.an-modal-close').focus();
    }
    function closeAnnouncement() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        body.innerHTML = '';
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-an-open]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            openAnnouncement(el.getAttribute('data-an-open'));
        });
    });
    modal.addEventListener('click', function (e) {
        if (e.target.closest('[data-an-close]')) closeAnnouncement();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape' || !modal.classList.contains('open')) return;
        var lightbox = document.getElementById('imgLbOverlay');
        if (lightbox && lightbox.style.display === 'flex') return; // let Esc close the enlarged image first
        closeAnnouncement();
    });

    // Opened from the ticker: the link ends with #announcement-ID
    var match = window.location.hash.match(/^#announcement-(\d+)$/);
    if (match) openAnnouncement(match[1]);
})();
</script>
@endpush
