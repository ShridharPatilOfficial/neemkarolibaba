{{--
    Details popup for listing pages (Events, Our Activities, Future Plan).
    Any element with data-detail-open="ID" opens the matching
    <template id="detail-ID"> (rendered by partials/content-card).
    Styles are shared with the Announcements popup (.an-modal in site.css).
--}}
<div id="detail-modal" class="an-modal" aria-hidden="true">
    <div class="an-modal-backdrop" data-detail-close></div>
    <div class="an-modal-panel" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
        <button type="button" class="an-modal-close" data-detail-close aria-label="Close"><i class="fas fa-times"></i></button>
        <div class="an-modal-scroll" id="detail-modal-body"></div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    var modal = document.getElementById('detail-modal');
    var body  = document.getElementById('detail-modal-body');
    if (!modal) return;

    function openDetail(id) {
        var tpl = document.getElementById('detail-' + id);
        if (!tpl) return;
        body.innerHTML = '';
        body.appendChild(tpl.content.cloneNode(true));
        body.scrollTop = 0;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        modal.querySelector('.an-modal-close').focus();
    }
    function closeDetail() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        body.innerHTML = '';                  // also stops any playing video
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-detail-open]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            openDetail(el.getAttribute('data-detail-open'));
        });
    });
    modal.addEventListener('click', function (e) {
        if (e.target.closest('[data-detail-close]')) closeDetail();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape' || !modal.classList.contains('open')) return;
        var lightbox = document.getElementById('imgLbOverlay');
        if (lightbox && lightbox.style.display === 'flex') return; // Esc closes the enlarged image first
        closeDetail();
    });
})();
</script>
@endpush
