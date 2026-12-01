@php
    $imgSrc = $item->image_url ? (str_starts_with($item->image_url, 'http') ? $item->image_url : asset('storage/' . $item->image_url)) : null;
    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]+)/', $item->youtube_url ?? '', $ytm);
    $ytId     = $ytm[1] ?? null;
    $fullHtml = \App\Support\RichText::clean($item->description);   // safe HTML, links clickable
@endphp
<div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">

    {{-- Media (photo opens the details popup) --}}
    @if($imgSrc && $ytId)
        <img src="{{ $imgSrc }}" alt="{{ $item->heading }}"
             class="w-full h-72 object-cover cursor-pointer"
             data-detail-open="{{ $item->id }}">
        <div class="relative" style="padding-top:56.25%">
            <iframe src="https://www.youtube.com/embed/{{ $ytId }}" class="absolute inset-0 w-full h-full" frameborder="0" allowfullscreen></iframe>
        </div>
    @elseif($imgSrc)
        <img src="{{ $imgSrc }}" alt="{{ $item->heading }}"
             class="w-full h-72 object-cover cursor-pointer"
             data-detail-open="{{ $item->id }}">
    @elseif($ytId)
        <div class="relative" style="padding-top:56.25%">
            <iframe src="https://www.youtube.com/embed/{{ $ytId }}" class="absolute inset-0 w-full h-full" frameborder="0" allowfullscreen></iframe>
        </div>
    @else
        <div class="w-full h-72 bg-purple-50 flex items-center justify-center">
            <i class="fas fa-image text-purple-200 text-5xl"></i>
        </div>
    @endif

    {{-- Content --}}
    <div class="p-5">
        <h2 class="text-lg font-extrabold text-gray-900 mb-2 leading-snug">
            <a href="#" class="cd-title-link" data-detail-open="{{ $item->id }}">{{ $item->heading }}</a>
        </h2>
        <div class="text-gray-500 text-sm rich-text card-desc-truncated" id="cdesc-{{ $item->id }}">
            {!! $fullHtml !!}
        </div>
        {{-- Opens the full details in a popup instead of stretching the card --}}
        <button type="button" class="card-read-more mt-2" data-detail-open="{{ $item->id }}">
            Read More <i class="fas fa-chevron-right text-[10px]"></i>
        </button>
    </div>

    {{-- Full details, copied into the popup when opened --}}
    <template id="detail-{{ $item->id }}">
        @if($imgSrc)
        <div class="an-m-media">
            <img src="{{ $imgSrc }}" alt="{{ $item->heading }}" onclick="imgLb(this)" data-caption="{{ $item->heading }}">
        </div>
        @endif
        @if($ytId)
        <div class="cd-m-video">
            <iframe src="https://www.youtube.com/embed/{{ $ytId }}" title="{{ $item->heading }}" allow="accelerometer; encrypted-media; picture-in-picture" allowfullscreen></iframe>
        </div>
        @endif
        <div class="an-m-content">
            <h2 class="an-m-title" id="detail-modal-title">{{ $item->heading }}</h2>
            @if($item->created_at)
            <div class="an-meta">
                <span class="an-chip"><i class="far fa-calendar"></i>Posted {{ $item->created_at->format('d M Y') }}</span>
            </div>
            @endif
            @if($fullHtml)
            <div class="an-desc rich-text">{!! $fullHtml !!}</div>
            @endif
        </div>
    </template>
</div>
