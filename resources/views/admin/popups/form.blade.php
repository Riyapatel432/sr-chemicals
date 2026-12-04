@extends('admin.layouts.app')

@section('title', $popup->exists ? 'Edit Popup Banner' : 'Add Opening Popup Banner')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">{{ $popup->exists ? 'Edit Opening Popup Banner' : 'Add Opening Popup Banner' }}</h1>
        <p class="text-muted small mb-0">Upload a poster/banner image and configure when visitors see it upon opening the website.</p>
    </div>
    <div>
        <a href="{{ route('admin.popups.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Popups
        </a>
    </div>
</div>

<form action="{{ $popup->exists ? route('admin.popups.update', $popup) : route('admin.popups.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf
    @if($popup->exists)
        @method('PUT')
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-custom p-4 bg-white">
                <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-image text-primary me-2"></i>Popup Image &amp; Click Target</h5>

                <div class="mb-4">
                    <label for="image_file" class="form-label fw-bold small text-secondary">
                        Popup Banner Image {!! $popup->exists ? '' : '<span class="text-danger">*</span>' !!}
                    </label>
                    <input type="file"
                           class="form-control @error('image_file') is-invalid @enderror"
                           id="image_file"
                           name="image_file"
                           accept="image/jpeg,image/png,image/webp,image/gif">
                    <small class="text-muted d-block mt-1">Recommended size: 800×600px or 900×700px (JPG, PNG, WebP, GIF, max 5MB).</small>
                    @error('image_file')
                        <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                    @enderror

                    <div class="mt-3 p-3 bg-light rounded border text-center">
                        @if($popup->exists && $popup->image)
                            <img id="popupImagePreview" src="{{ $popup->image_url }}" alt="Popup Preview" class="img-fluid rounded shadow-sm" style="max-height: 320px;">
                        @else
                            <img id="popupImagePreview" src="" alt="Popup Preview" class="img-fluid rounded shadow-sm d-none" style="max-height: 320px;">
                            <div id="popupPreviewPlaceholder" class="py-4 text-muted small">
                                <i class="bi bi-card-image fs-2 d-block mb-1"></i>
                                Selected popup banner preview will appear here
                            </div>
                        @endif
                    </div>
                    <input type="hidden" name="image" value="{{ old('image', $popup->image) }}">
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold small text-secondary">Popup Title / Image Alt Text <span class="text-muted fw-normal">(Optional)</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $popup->title) }}" placeholder="e.g. Trade Exhibition Notice / Special Product Launch">
                    @error('title')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="link_url" class="form-label fw-semibold small text-secondary">Click Destination URL <span class="text-muted fw-normal">(Optional)</span></label>
                    <input type="text" class="form-control @error('link_url') is-invalid @enderror" id="link_url" name="link_url" value="{{ old('link_url', $popup->link_url) }}" placeholder="e.g. /contact-us or https://srchems.com/our-products">
                    <small class="text-muted">If provided, clicking the popup banner image navigates visitors to this URL.</small>
                    @error('link_url')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="open_in_new_tab" name="open_in_new_tab" value="1" {{ old('open_in_new_tab', $popup->open_in_new_tab) ? 'checked' : '' }}>
                    <label class="form-check-label small" for="open_in_new_tab">Open link in a new browser tab</label>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-custom p-4 bg-white mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-sliders text-primary me-2"></i>Display Settings</h5>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $popup->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold" for="is_active">Active (Show on Website)</label>
                </div>

                <div class="mb-3">
                    <label for="show_on" class="form-label fw-semibold small text-secondary">Where to Show</label>
                    <select class="form-select form-select-sm" id="show_on" name="show_on">
                        <option value="home" {{ old('show_on', $popup->show_on ?: 'home') === 'home' ? 'selected' : '' }}>Homepage Only (/)</option>
                        <option value="all" {{ old('show_on', $popup->show_on) === 'all' ? 'selected' : '' }}>All Pages (When website opens)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="frequency" class="form-label fw-semibold small text-secondary">Display Frequency</label>
                    <select class="form-select form-select-sm" id="frequency" name="frequency">
                        <option value="every_load" {{ old('frequency', $popup->frequency ?: 'every_load') === 'every_load' ? 'selected' : '' }}>Every page open / reload (Recommended)</option>
                        <option value="once_per_session" {{ old('frequency', $popup->frequency) === 'once_per_session' ? 'selected' : '' }}>Once per browser session</option>
                        <option value="once_per_day" {{ old('frequency', $popup->frequency) === 'once_per_day' ? 'selected' : '' }}>Once per day per visitor</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="delay_ms" class="form-label fw-semibold small text-secondary">Open Delay (milliseconds)</label>
                    <input type="number" class="form-control form-control-sm" id="delay_ms" name="delay_ms" min="0" max="15000" step="100" value="{{ old('delay_ms', $popup->delay_ms ?? 400) }}">
                </div>

                <div class="mb-3">
                    <label for="starts_at" class="form-label fw-semibold small text-secondary">Start Date <span class="text-muted fw-normal">(Optional)</span></label>
                    <input type="date" class="form-control form-control-sm @error('starts_at') is-invalid @enderror" id="starts_at" name="starts_at" value="{{ old('starts_at', $popup->starts_at ? $popup->starts_at->format('Y-m-d') : '') }}">
                </div>

                <div class="mb-4">
                    <label for="ends_at" class="form-label fw-semibold small text-secondary">End Date <span class="text-muted fw-normal">(Optional)</span></label>
                    <input type="date" class="form-control form-control-sm @error('ends_at') is-invalid @enderror" id="ends_at" name="ends_at" value="{{ old('ends_at', $popup->ends_at ? $popup->ends_at->format('Y-m-d') : '') }}">
                    @error('ends_at')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-save me-1"></i> {{ $popup->exists ? 'Save Popup Changes' : 'Create Popup Banner' }}
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('image_file');
    const preview = document.getElementById('popupImagePreview');
    const placeholder = document.getElementById('popupPreviewPlaceholder');
    if (fileInput && preview) {
        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                if (placeholder) placeholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
