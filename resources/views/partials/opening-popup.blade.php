@php
    $openingPopup = \App\Models\SitePopup::getActiveForRequest();
@endphp

@if($openingPopup)
<div class="modal fade" id="srcOpeningPopupModal" tabindex="-1" aria-label="{{ $openingPopup->title ?: 'Website Announcement' }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 620px; width: calc(100% - 2rem); margin: 1rem auto;">
        <div class="modal-content border-0 bg-transparent shadow-none position-relative">
            <button type="button"
                    class="btn btn-light rounded-circle shadow position-absolute d-flex align-items-center justify-content-center"
                    data-bs-dismiss="modal"
                    aria-label="Close popup"
                    style="width: 36px; height: 36px; top: -12px; right: -10px; z-index: 10; border: 2px solid #fff; color: #0c1e3d;">
                <i class="bi bi-x-lg fw-bold"></i>
            </button>

            <div class="rounded-4 overflow-hidden shadow-lg bg-white p-1">
                @if(!empty($openingPopup->link_url))
                    <a href="{{ $openingPopup->link_url }}"
                       @if($openingPopup->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                       class="d-block text-decoration-none">
                        <img src="{{ $openingPopup->image_url }}"
                             alt="{{ $openingPopup->title ?: 'S R Chemicals Announcement' }}"
                             class="img-fluid w-100 d-block rounded-3"
                             style="max-height: 82vh; object-fit: contain;">
                    </a>
                @else
                    <img src="{{ $openingPopup->image_url }}"
                         alt="{{ $openingPopup->title ?: 'S R Chemicals Announcement' }}"
                         class="img-fluid w-100 d-block rounded-3"
                         style="max-height: 82vh; object-fit: contain;">
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('srcOpeningPopupModal');
    if (!modalEl) return;

    const frequency = @json($openingPopup->frequency);
    const delayMs = {{ (int) ($openingPopup->delay_ms ?? 400) }};
    const versionKey = 'src_opening_popup_{{ $openingPopup->id }}_{{ optional($openingPopup->updated_at)->timestamp ?? 0 }}';

    let shouldShow = true;
    try {
        if (frequency === 'once_per_session') {
            if (sessionStorage.getItem(versionKey)) shouldShow = false;
        } else if (frequency === 'once_per_day') {
            const today = new Date().toISOString().slice(0, 10);
            if (localStorage.getItem(versionKey) === today) shouldShow = false;
        }
    } catch (e) {}

    if (!shouldShow) return;

    setTimeout(function () {
        let attempts = 0;
        const maxAttempts = 30;
        const markShown = function () {
            try {
                if (frequency === 'once_per_session') {
                    sessionStorage.setItem(versionKey, '1');
                } else if (frequency === 'once_per_day') {
                    localStorage.setItem(versionKey, new Date().toISOString().slice(0, 10));
                }
            } catch (e) {}
        };

        const openModal = function () {
            if (window.bootstrap && window.bootstrap.Modal) {
                const instance = window.bootstrap.Modal.getOrCreateInstance(modalEl);
                instance.show();
                markShown();
                return;
            }
            if (attempts < maxAttempts) {
                attempts++;
                setTimeout(openModal, 50);
                return;
            }
            // Fallback in case deferred module script is unavailable
            modalEl.style.display = 'block';
            modalEl.style.backgroundColor = 'rgba(0, 0, 0, 0.55)';
            modalEl.classList.add('show');
            modalEl.removeAttribute('aria-hidden');
            modalEl.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    modalEl.classList.remove('show');
                    modalEl.style.display = 'none';
                });
            });
            modalEl.addEventListener('click', function (ev) {
                if (ev.target === modalEl) {
                    modalEl.classList.remove('show');
                    modalEl.style.display = 'none';
                }
            });
            markShown();
        };

        openModal();
    }, delayMs);
});
</script>
@endif
