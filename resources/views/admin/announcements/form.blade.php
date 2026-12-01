@extends('admin.layouts.app')
@section('title', $announcement ? 'Edit Announcement' : 'Add Announcement')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 max-w-2xl">
    <form method="POST" enctype="multipart/form-data"
          action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}">
        @csrf
        @if($announcement) @method('PUT') @endif

        {{-- Live ticker preview --}}
        <div class="mb-6 p-3 rounded-xl" style="background:linear-gradient(90deg,#1e0b4b,#3b0f6e);">
            <p class="text-xs font-semibold uppercase tracking-wider mb-2" style="color:#c4b5fd;">Ticker preview</p>
            <div style="display:flex;align-items:center;gap:.5rem;color:#fff;font-size:.8rem;font-weight:600;">
                <span id="pv-tag" style="display:inline-flex;align-items:center;gap:.3rem;padding:.15rem .55rem;border-radius:999px;font-size:.62rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;"></span>
                <span id="pv-text"></span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-5">
            {{-- Tag --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tag *</label>
                <select name="tag" id="tag-select"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:border-purple-400 text-sm bg-white @error('tag') border-red-400 @enderror">
                    @foreach($tags as $key => $info)
                    <option value="{{ $key }}" data-color="{{ $info['color'] }}" data-icon="{{ $info['icon'] }}" data-label="{{ $info['label'] }}"
                        {{ old('tag', $announcement?->tag ?? 'NEW') === $key ? 'selected' : '' }}>
                        {{ $info['label'] }}
                    </option>
                    @endforeach
                </select>
                @error('tag')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Expiry date --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Expiry Date *</label>
                <input type="date" name="expiry_date" required
                       value="{{ old('expiry_date', $announcement?->expiry_date?->format('Y-m-d')) }}"
                       @if(!$announcement) min="{{ \App\Models\Announcement::todayIst() }}" @endif
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:border-purple-400 text-sm @error('expiry_date') border-red-400 @enderror">
                <p class="text-xs text-gray-400 mt-1">Shown in the ticker up to and including this date.</p>
                @error('expiry_date')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Short name --}}
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Short Name * <span class="text-gray-400 font-normal">(text that scrolls in the ticker)</span></label>
            <input type="text" name="short_name" id="short-name" maxlength="120" required
                   value="{{ old('short_name', $announcement?->short_name) }}"
                   class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:border-purple-400 text-sm @error('short_name') border-red-400 @enderror"
                   placeholder="e.g. Free health camp at Shivaji University on 15 Dec">
            <p class="text-xs text-gray-400 mt-1"><span id="sn-count">0</span>/120 characters</p>
            @error('short_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Description --}}
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Description <span class="text-gray-400 font-normal">(shown on the Announcements page — web addresses become clickable links automatically; or select text and use the 🔗 button)</span></label>
            <div id="desc-editor" style="min-height:140px;"></div>
            {{-- No "required" here on purpose: a hidden required field blocks the form from submitting. --}}
            <textarea name="description" id="desc-input" class="hidden">{{ old('description', $announcement?->description_html) }}</textarea>
            @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Photo --}}
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Photo <span class="text-gray-400 font-normal">(optional)</span></label>
            @if($announcement?->photo_url)
            <div class="mb-3 flex items-start gap-4">
                <img src="{{ $announcement->photo_url }}" alt="Current photo" class="w-32 h-24 object-cover rounded-lg border border-gray-200">
                <div>
                    <p class="text-xs text-gray-500 mb-2">Current photo — upload a new one to replace it</p>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remove_photo" value="1" class="rounded border-gray-300 text-red-500 w-4 h-4">
                        <span class="text-xs text-red-600 font-semibold">Remove photo</span>
                    </label>
                </div>
            </div>
            @endif
            <input type="file" name="photo" accept="image/*"
                   class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-purple-100 file:text-purple-700 file:font-semibold hover:file:bg-purple-200">
            <p class="text-xs text-gray-400 mt-1">JPG, PNG or WebP, max 2 MB. Appears as a small round thumbnail in the ticker and as the card image on the Announcements page.</p>
            @error('photo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Active --}}
        <div class="mb-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $announcement?->is_active ?? true) ? 'checked' : '' }}
                       class="rounded border-gray-300 text-purple-600 w-4 h-4">
                <span class="text-sm font-semibold text-gray-700">Active (untick to hide it everywhere without deleting)</span>
            </label>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-purple-900 hover:bg-purple-800 text-white font-bold py-2.5 px-6 rounded-lg transition text-sm">
                <i class="fas fa-save mr-1"></i> {{ $announcement ? 'Update' : 'Save' }}
            </button>
            <a href="{{ route('admin.announcements.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 px-6 rounded-lg transition text-sm">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
(function () {
    // Rich text editor (same toolbar as the other admin sections)
    var quill = new Quill('#desc-editor', {
        theme: 'snow',
        placeholder: 'Full details shown on the Announcements page...',
        modules: { toolbar: [
            ['bold', 'italic', 'underline', 'link'],   // link: select text, click 🔗, paste the URL
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['clean']
        ]}
    });
    var input = document.getElementById('desc-input');
    var existing = input.value.trim();
    if (existing) {
        if (existing.startsWith('<')) { quill.clipboard.dangerouslyPasteHTML(0, existing); }
        else { quill.setText(existing); }
    }
    input.closest('form').addEventListener('submit', function () {
        var html = quill.root.innerHTML;
        input.value = (html === '<p><br></p>') ? '' : html;
    });

    // Live ticker preview + character counter
    var tagSel = document.getElementById('tag-select');
    var nameIn = document.getElementById('short-name');
    var pvTag  = document.getElementById('pv-tag');
    var pvText = document.getElementById('pv-text');
    var count  = document.getElementById('sn-count');

    function refresh() {
        var opt = tagSel.options[tagSel.selectedIndex];
        pvTag.style.background = opt.dataset.color;
        pvTag.style.boxShadow  = '0 0 10px ' + opt.dataset.color;
        pvTag.innerHTML = '';
        var icon = document.createElement('i');
        icon.className = 'fas ' + opt.dataset.icon;
        pvTag.appendChild(icon);
        pvTag.appendChild(document.createTextNode(' ' + opt.dataset.label));
        pvText.textContent = nameIn.value || 'Your short name will appear here';
        count.textContent = nameIn.value.length;
    }
    tagSel.addEventListener('change', refresh);
    nameIn.addEventListener('input', refresh);
    refresh();
})();
</script>
@endpush
@endsection
