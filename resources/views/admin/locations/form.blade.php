@extends('admin.layouts.app')

@section('title', $location->exists ? 'Edit Location: ' . $location->name : 'Add Export Location')

@section('content')
<form action="{{ $location->exists ? route('admin.locations.update', $location) : route('admin.locations.store') }}"
      method="POST"
      enctype="multipart/form-data"
      id="locationForm">
    @csrf
    @if($location->exists)
        @method('PUT')
    @endif

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.locations.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
                <h1 class="h4 fw-bold mb-0">{{ $location->exists ? 'Edit Location: ' . $location->name : 'Add Export Location' }}</h1>
            </div>
            <p class="text-muted small mt-1 mb-0">Manage About Us card details, full export page content, industries, product table, sidebar, and SEO metadata.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($location->exists && $location->slug)
                <a href="{{ $location->resolved_url }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> View Live Page
                </a>
            @endif
            <button type="submit" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-save me-1"></i> {{ $location->exists ? 'Save All Changes' : 'Create Location' }}
            </button>
        </div>
    </div>

    {{-- Hidden JSON payload inputs synced before submit --}}
    <input type="hidden" name="intro_paragraphs_json" id="intro_paragraphs_json">
    <input type="hidden" name="port_badges_json" id="port_badges_json">
    <input type="hidden" name="industries_json" id="industries_json">
    <input type="hidden" name="portfolio_rows_json" id="portfolio_rows_json">
    <input type="hidden" name="usps_json" id="usps_json">
    <input type="hidden" name="tags_json" id="tags_json">
    <input type="hidden" name="sidebar_hubs_json" id="sidebar_hubs_json">
    <input type="hidden" name="sidebar_products_json" id="sidebar_products_json">

    {{-- Section Tabs --}}
    <ul class="nav nav-tabs mb-4 bg-white rounded-top px-3 pt-2 border shadow-sm" id="locTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-general" type="button" role="tab">
                <i class="bi bi-card-heading me-1"></i> 1. About Card &amp; General
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-hero" type="button" role="tab">
                <i class="bi bi-layout-text-window-reverse me-1"></i> 2. Hero, Intro &amp; Ports
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-industries" type="button" role="tab">
                <i class="bi bi-building-gear me-1"></i> 3. Industries &amp; Table
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-usps" type="button" role="tab">
                <i class="bi bi-award me-1"></i> 4. USPs, CTA &amp; Tags
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-sidebar" type="button" role="tab">
                <i class="bi bi-layout-sidebar-reverse me-1"></i> 5. Sidebar &amp; Related
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-seo" type="button" role="tab">
                <i class="bi bi-search me-1"></i> 6. SEO &amp; Schema
            </button>
        </li>
    </ul>

    <div class="tab-content">
        {{-- ================= TAB 1: GENERAL & ABOUT US CARD ================= --}}
        <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card-custom p-4 bg-white">
                        <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-geo-alt text-primary me-2"></i>About Us Card &amp; URL</h5>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold small text-secondary">Location Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $location->name) }}" placeholder="e.g. Vietnam, Middle East" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="badge_text" class="form-label fw-semibold small text-secondary">About Card Badge</label>
                                <input type="text" class="form-control" id="badge_text" name="badge_text" value="{{ old('badge_text', $location->badge_text) }}" placeholder="Global Export Division">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label fw-semibold small text-secondary">Page URL Slug</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light text-muted">https://srchems.com/</span>
                                <input type="text" class="form-control font-monospace @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $location->slug) }}" placeholder="chemical-exporter-supplier-middle-east">
                                <button type="button" class="btn btn-outline-secondary" id="btnAutoSlug"><i class="bi bi-arrow-repeat"></i> Auto</button>
                            </div>
                            <small class="text-muted">Keep existing slug unchanged for SEO preservation on live locations.</small>
                            @error('slug')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold small text-secondary">About Card Headline <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $location->title) }}" placeholder="Bulk Chemical Export & Supply to ..." required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold small text-secondary">About Card Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $location->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="hubs_text" class="form-label fw-semibold small text-secondary">About Card Hub Pills <span class="text-muted fw-normal">(Comma-separated)</span></label>
                            <input type="text" class="form-control" id="hubs_text" name="hubs_text" value="{{ old('hubs_text', $location->hubs_text) }}" placeholder="Ho Chi Minh City, Hai Phong, Da Nang">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="button_label" class="form-label fw-semibold small text-secondary">About Card Button Label</label>
                                <input type="text" class="form-control" id="button_label" name="button_label" value="{{ old('button_label', $location->button_label) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="page_url" class="form-label fw-semibold small text-secondary">Custom Link URL <span class="text-muted fw-normal">(Optional)</span></label>
                                <input type="text" class="form-control" id="page_url" name="page_url" value="{{ old('page_url', $location->page_url) }}" placeholder="Auto-defaults to /{slug}">
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-image text-primary me-1"></i> About Card Thumbnail Image</h6>
                        <div class="row g-3 align-items-center">
                            <div class="col-md-7">
                                <input type="file" class="form-control form-control-sm mb-2" name="image_file" id="image_file" accept="image/*">
                                <input type="text" class="form-control form-control-sm" name="image" value="{{ old('image', $location->image) }}" placeholder="assets/images/blog/...">
                                @if($location->image)
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                                        <label class="form-check-label small text-danger" for="remove_image">Remove current card image</label>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-5 text-center">
                                @if($location->image_url)
                                    <img src="{{ $location->image_url }}" class="img-fluid rounded border shadow-sm" style="max-height: 120px; object-fit: cover;">
                                @else
                                    <div class="p-3 bg-light rounded border text-muted small">No image</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card-custom p-4 bg-white">
                        <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-sliders text-primary me-2"></i>Publish Settings</h5>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $location->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="is_active">Active (Live on Site &amp; Menu)</label>
                        </div>
                        <div class="mb-3">
                            <label for="sort_order" class="form-label fw-semibold small text-secondary">Display Order</label>
                            <input type="number" class="form-control form-control-sm" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $location->sort_order ?? 0) }}">
                        </div>
                        <div class="mb-3">
                            <label for="badge_icon" class="form-label fw-semibold small text-secondary">Globe / Badge Icon</label>
                            <select class="form-select form-select-sm" id="badge_icon" name="badge_icon">
                                @php
                                    $icons = [
                                        'bi-globe2' => 'Globe (Default)',
                                        'bi-globe-asia-australia' => 'Globe — Asia & Australia',
                                        'bi-globe-americas' => 'Globe — Americas',
                                        'bi-globe-europe-africa' => 'Globe — Europe & Africa',
                                        'bi-geo-alt-fill' => 'Map Pin',
                                        'bi-water' => 'Maritime / Port',
                                        'bi-buildings' => 'Industrial Hub',
                                    ];
                                    $selIcon = old('badge_icon', $location->badge_icon ?: 'bi-globe2');
                                @endphp
                                @foreach($icons as $cls => $label)
                                    <option value="{{ $cls }}" {{ $selIcon === $cls ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="show_locations_breadcrumb" name="show_locations_breadcrumb" value="1" {{ old('show_locations_breadcrumb', $location->show_locations_breadcrumb ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="show_locations_breadcrumb">Show "Locations" link in page breadcrumb</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= TAB 2: HERO, INTRO & PORTS ================= --}}
        <div class="tab-pane fade" id="tab-hero" role="tabpanel">
            <div class="card-custom p-4 bg-white mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-window-fullscreen text-primary me-2"></i>Hero Section</h5>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Hero Badge Text</label>
                        <input type="text" class="form-control" name="hero_badge" value="{{ old('hero_badge', $location->hero_badge) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Breadcrumb Active Label</label>
                        <input type="text" class="form-control" name="breadcrumb_label" value="{{ old('breadcrumb_label', $location->breadcrumb_label) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Hero Title (<code>&lt;h1&gt;</code>)</label>
                    <input type="text" class="form-control" name="hero_title" value="{{ old('hero_title', $location->hero_title) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">Hero Subtitle</label>
                    <textarea class="form-control" name="hero_subtitle" rows="2">{{ old('hero_subtitle', $location->hero_subtitle) }}</textarea>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Right Card Top Label</label>
                        <input type="text" class="form-control form-control-sm" name="hero_card_label" value="{{ old('hero_card_label', $location->hero_card_label) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Right Card Main Title</label>
                        <input type="text" class="form-control form-control-sm" name="hero_card_title" value="{{ old('hero_card_title', $location->hero_card_title) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Right Card Subtitle</label>
                        <input type="text" class="form-control form-control-sm" name="hero_card_subtitle" value="{{ old('hero_card_subtitle', $location->hero_card_subtitle) }}">
                    </div>
                </div>
                <div class="row g-3 align-items-center">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Hero Background Image</label>
                        <input type="file" class="form-control form-control-sm mb-2" name="hero_bg_file" accept="image/*">
                        <input type="text" class="form-control form-control-sm" name="hero_bg_image" value="{{ old('hero_bg_image', $location->hero_bg_image) }}" placeholder="assets/images/blog/...">
                        @if($location->hero_bg_image)
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="remove_hero_bg_image" value="1" id="remove_hero_bg_image">
                                <label class="form-check-label small text-danger" for="remove_hero_bg_image">Remove hero background image</label>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Main Banner Image &amp; Alt</label>
                        <input type="file" class="form-control form-control-sm mb-2" name="banner_file" accept="image/*">
                        <input type="text" class="form-control form-control-sm mb-2" name="banner_image" value="{{ old('banner_image', $location->banner_image) }}" placeholder="assets/images/banners/1.jpg">
                        <input type="text" class="form-control form-control-sm" name="banner_alt" value="{{ old('banner_alt', $location->banner_alt) }}" placeholder="Banner image alt text">
                        @if($location->banner_image)
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="remove_banner_image" value="1" id="remove_banner_image">
                                <label class="form-check-label small text-danger" for="remove_banner_image">Remove banner image</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-custom p-4 bg-white mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-info-circle text-primary me-2"></i>Meta Bar &amp; Introduction</h5>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Meta Factory Text</label>
                        <input type="text" class="form-control form-control-sm" name="meta_factory" value="{{ old('meta_factory', $location->meta_factory) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Meta Sailings Text</label>
                        <input type="text" class="form-control form-control-sm" name="meta_sailings" value="{{ old('meta_sailings', $location->meta_sailings) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Meta Corridor Badge</label>
                        <input type="text" class="form-control form-control-sm" name="meta_corridor" value="{{ old('meta_corridor', $location->meta_corridor) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">Introduction Heading (<code>&lt;h2&gt;</code>)</label>
                    <input type="text" class="form-control" name="intro_heading" value="{{ old('intro_heading', $location->intro_heading) }}">
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-bold small text-secondary mb-0">Introduction Paragraphs (HTML allowed for <code>&lt;strong&gt;</code> / links)</label>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddIntroPara"><i class="bi bi-plus-lg"></i> Add Paragraph</button>
                </div>
                <div id="introParasContainer" class="d-flex flex-column gap-2 mb-3"></div>
            </div>

            <div class="card-custom p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-water text-primary me-2"></i>Port &amp; Region Badges</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddPortBadge"><i class="bi bi-plus-lg"></i> Add Badge</button>
                </div>
                <div id="portBadgesContainer" class="d-flex flex-column gap-2"></div>
            </div>
        </div>

        {{-- ================= TAB 3: INDUSTRIES & PORTFOLIO TABLE ================= --}}
        <div class="tab-pane fade" id="tab-industries" role="tabpanel">
            <div class="card-custom p-4 bg-white mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-building-gear text-primary me-2"></i>Strategic Industries Slider</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddIndustry"><i class="bi bi-plus-lg"></i> Add Industry Card</button>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Section Heading</label>
                        <input type="text" class="form-control form-control-sm" name="industries_heading" value="{{ old('industries_heading', $location->industries_heading) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Section Subtitle</label>
                        <input type="text" class="form-control form-control-sm" name="industries_subtitle" value="{{ old('industries_subtitle', $location->industries_subtitle) }}">
                    </div>
                </div>
                <div id="industriesContainer" class="d-flex flex-column gap-3"></div>
            </div>

            <div class="card-custom p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-table text-primary me-2"></i>Export Product Portfolio Table</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddPortfolioRow"><i class="bi bi-plus-lg"></i> Add Product Row</button>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Table Heading</label>
                        <input type="text" class="form-control form-control-sm" name="portfolio_heading" value="{{ old('portfolio_heading', $location->portfolio_heading) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Table Subtitle</label>
                        <input type="text" class="form-control form-control-sm" name="portfolio_subtitle" value="{{ old('portfolio_subtitle', $location->portfolio_subtitle) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Column 3 Header (Grades)</label>
                        <input type="text" class="form-control form-control-sm" name="portfolio_col_grade" value="{{ old('portfolio_col_grade', $location->portfolio_col_grade) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Column 4 Header (Application)</label>
                        <input type="text" class="form-control form-control-sm" name="portfolio_col_app" value="{{ old('portfolio_col_app', $location->portfolio_col_app) }}">
                    </div>
                </div>
                <div id="portfolioRowsContainer" class="d-flex flex-column gap-2"></div>
            </div>
        </div>

        {{-- ================= TAB 4: USPS, CTA & TAGS ================= --}}
        <div class="tab-pane fade" id="tab-usps" role="tabpanel">
            <div class="card-custom p-4 bg-white mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-award text-primary me-2"></i>Why Partner (USP Cards Slider)</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddUsp"><i class="bi bi-plus-lg"></i> Add USP Card</button>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Section Heading</label>
                        <input type="text" class="form-control form-control-sm" name="usps_heading" value="{{ old('usps_heading', $location->usps_heading) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Section Subtitle</label>
                        <input type="text" class="form-control form-control-sm" name="usps_subtitle" value="{{ old('usps_subtitle', $location->usps_subtitle) }}">
                    </div>
                </div>
                <div id="uspsContainer" class="d-flex flex-column gap-3"></div>
            </div>

            <div class="card-custom p-4 bg-white mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-megaphone text-primary me-2"></i>Request Export Quote CTA Box</h5>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">CTA Heading</label>
                    <input type="text" class="form-control" name="cta_heading" value="{{ old('cta_heading', $location->cta_heading) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">CTA Description</label>
                    <textarea class="form-control" name="cta_description" rows="2">{{ old('cta_description', $location->cta_description) }}</textarea>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Phone Display</label>
                        <input type="text" class="form-control form-control-sm" name="cta_phone" value="{{ old('cta_phone', $location->cta_phone) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Phone / WhatsApp Link</label>
                        <input type="text" class="form-control form-control-sm" name="cta_phone_url" value="{{ old('cta_phone_url', $location->cta_phone_url) }}" placeholder="tel:+919913645555 or https://wa.me/...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Email</label>
                        <input type="text" class="form-control form-control-sm" name="cta_email" value="{{ old('cta_email', $location->cta_email) }}">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold small text-secondary">Plant Address</label>
                        <input type="text" class="form-control form-control-sm" name="cta_address" value="{{ old('cta_address', $location->cta_address) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Operating Hours (Optional)</label>
                        <input type="text" class="form-control form-control-sm" name="cta_hours" value="{{ old('cta_hours', $location->cta_hours) }}">
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">CTA Button Label</label>
                        <input type="text" class="form-control form-control-sm" name="cta_button_label" value="{{ old('cta_button_label', $location->cta_button_label) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">CTA Button URL</label>
                        <input type="text" class="form-control form-control-sm" name="cta_button_url" value="{{ old('cta_button_url', $location->cta_button_url) }}">
                    </div>
                </div>
            </div>

            <div class="card-custom p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-tags text-primary me-2"></i>Export Tags Footer</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddTag"><i class="bi bi-plus-lg"></i> Add Tag</button>
                </div>
                <div id="tagsContainer" class="d-flex flex-column gap-2"></div>
            </div>
        </div>

        {{-- ================= TAB 5: SIDEBAR & RELATED ================= --}}
        <div class="tab-pane fade" id="tab-sidebar" role="tabpanel">
            <div class="card-custom p-4 bg-white mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-headset text-primary me-2"></i>Sidebar Export Desk Widget</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Desk Widget Title</label>
                        <input type="text" class="form-control form-control-sm" name="sidebar_desk_title" value="{{ old('sidebar_desk_title', $location->sidebar_desk_title) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Direct Phone</label>
                        <input type="text" class="form-control form-control-sm" name="sidebar_phone" value="{{ old('sidebar_phone', $location->sidebar_phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Export Email</label>
                        <input type="text" class="form-control form-control-sm" name="sidebar_email" value="{{ old('sidebar_email', $location->sidebar_email) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Facility Location</label>
                        <input type="text" class="form-control form-control-sm" name="sidebar_location" value="{{ old('sidebar_location', $location->sidebar_location) }}">
                    </div>
                </div>
            </div>

            <div class="card-custom p-4 bg-white mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-water text-primary me-2"></i>Sidebar Major Hubs / Ports</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddSidebarHub"><i class="bi bi-plus-lg"></i> Add Hub</button>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">Hubs Widget Title</label>
                    <input type="text" class="form-control form-control-sm" name="sidebar_hubs_title" value="{{ old('sidebar_hubs_title', $location->sidebar_hubs_title) }}">
                </div>
                <div id="sidebarHubsContainer" class="d-flex flex-column gap-2"></div>
            </div>

            <div class="card-custom p-4 bg-white mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-collection text-primary me-2"></i>Sidebar Export Phosphate Range Links</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddSidebarProduct"><i class="bi bi-plus-lg"></i> Add Product Link</button>
                </div>
                <div id="sidebarProductsContainer" class="d-flex flex-column gap-2"></div>
            </div>

            <div class="card-custom p-4 bg-white">
                <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-building text-primary me-2"></i>Sidebar About Box &amp; Related Band</h5>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">Sidebar About S R Chemicals Text</label>
                    <textarea class="form-control form-control-sm" name="sidebar_about_text" rows="2">{{ old('sidebar_about_text', $location->sidebar_about_text) }}</textarea>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Related Subheading</label>
                        <input type="text" class="form-control form-control-sm" name="related_subheading" value="{{ old('related_subheading', $location->related_subheading) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Related Heading</label>
                        <input type="text" class="form-control form-control-sm" name="related_heading" value="{{ old('related_heading', $location->related_heading) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small text-secondary">Related Subtitle</label>
                        <input type="text" class="form-control form-control-sm" name="related_subtitle" value="{{ old('related_subtitle', $location->related_subtitle) }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= TAB 6: SEO & SCHEMA ================= --}}
        <div class="tab-pane fade" id="tab-seo" role="tabpanel">
            <div class="card-custom p-4 bg-white">
                <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-search text-primary me-2"></i>SEO Meta Tags, Open Graph &amp; JSON-LD Schema</h5>

                {{-- Live Google SERP Preview --}}
                <div class="serp-preview mb-4">
                    <div class="serp-url" id="serpUrl">https://srchems.com/{{ $location->slug ?: 'your-location-slug' }}</div>
                    <span class="serp-title" id="serpTitle">{{ $location->meta_title ?: 'Location Page Title | S R Chemicals' }}</span>
                    <div class="serp-snippet" id="serpDesc">{{ $location->meta_description ?: 'Meta description preview will appear here...' }}</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">Meta Title</label>
                    <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $location->meta_title) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">Meta Description</label>
                    <textarea class="form-control" id="meta_description" name="meta_description" rows="2">{{ old('meta_description', $location->meta_description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">Meta Keywords</label>
                    <textarea class="form-control" name="meta_keywords" rows="2">{{ old('meta_keywords', $location->meta_keywords) }}</textarea>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">Canonical URL</label>
                        <input type="text" class="form-control form-control-sm font-monospace" name="canonical_url" value="{{ old('canonical_url', $location->canonical_url) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">OG URL</label>
                        <input type="text" class="form-control form-control-sm font-monospace" name="og_url" value="{{ old('og_url', $location->og_url) }}">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">OG Title</label>
                        <input type="text" class="form-control form-control-sm" name="og_title" value="{{ old('og_title', $location->og_title) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-secondary">OG Image Path / URL</label>
                        <input type="text" class="form-control form-control-sm" name="og_image" value="{{ old('og_image', $location->og_image) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">OG Description</label>
                    <textarea class="form-control form-control-sm" name="og_description" rows="2">{{ old('og_description', $location->og_description) }}</textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold small text-secondary">JSON-LD Schema Markup (optional)</label>
                    <textarea class="form-control form-control-sm font-monospace" name="schema_markup" rows="8" placeholder='{"@context":"https://schema.org",...}'>{{ old('schema_markup', $location->schema_markup) }}</textarea>
                    <small class="text-muted">Accepts either raw JSON-LD or a full <code>&lt;script type="application/ld+json"&gt;...&lt;/script&gt;</code> block.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end gap-2">
        <a href="{{ route('admin.locations.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-orange px-4">
            <i class="bi bi-save me-1"></i> {{ $location->exists ? 'Save All Location Details' : 'Create Dynamic Location' }}
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const initialData = {
        intro_paragraphs: @json($location->intro_paragraphs ?? []),
        port_badges: @json($location->port_badges ?? []),
        industries: @json($location->industries ?? []),
        portfolio_rows: @json($location->portfolio_rows ?? []),
        usps: @json($location->usps ?? []),
        tags: @json($location->tags ?? []),
        sidebar_hubs: @json($location->sidebar_hubs ?? []),
        sidebar_products: @json($location->sidebar_products ?? []),
    };

    const esc = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

    // Auto-slug button
    const btnSlug = document.getElementById('btnAutoSlug');
    if (btnSlug) {
        btnSlug.addEventListener('click', () => {
            const name = document.getElementById('name').value.trim().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            if (name) document.getElementById('slug').value = 'chemical-exporter-supplier-' + name;
        });
    }

    // Live SERP preview
    const mt = document.getElementById('meta_title');
    const md = document.getElementById('meta_description');
    const sl = document.getElementById('slug');
    const updateSerp = () => {
        if (mt) document.getElementById('serpTitle').textContent = mt.value || 'Location Page Title | S R Chemicals';
        if (md) document.getElementById('serpDesc').textContent = md.value || 'Meta description preview will appear here...';
        if (sl) document.getElementById('serpUrl').textContent = 'https://srchems.com/' + (sl.value || 'your-location-slug');
    };
    [mt, md, sl].forEach(el => el && el.addEventListener('input', updateSerp));

    // ---- Repeaters ----
    const addIntroPara = (val = '') => {
        const el = document.createElement('div');
        el.className = 'd-flex gap-2 align-items-start intro-para-row';
        el.innerHTML = `<textarea class="form-control form-control-sm" rows="2" placeholder="Paragraph text (HTML allowed)">${esc(val)}</textarea>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.parentElement.remove()"><i class="bi bi-trash"></i></button>`;
        document.getElementById('introParasContainer').appendChild(el);
    };

    const addPortBadge = (item = { label: '', icon: 'bi-water', style: 'primary' }) => {
        const el = document.createElement('div');
        el.className = 'row g-2 align-items-center port-badge-row border rounded p-2 bg-light';
        el.innerHTML = `
            <div class="col-md-5"><input type="text" class="form-control form-control-sm pb-label" placeholder="Badge label (e.g. Port of Houston)" value="${esc(item.label)}"></div>
            <div class="col-md-3"><input type="text" class="form-control form-control-sm pb-icon" placeholder="bi-water" value="${esc(item.icon || 'bi-water')}"></div>
            <div class="col-md-3"><select class="form-select form-select-sm pb-style">
                <option value="primary" ${item.style !== 'dark' ? 'selected' : ''}>Blue (Port)</option>
                <option value="dark" ${item.style === 'dark' ? 'selected' : ''}>Dark (Region)</option>
            </select></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.port-badge-row').remove()"><i class="bi bi-trash"></i></button></div>`;
        document.getElementById('portBadgesContainer').appendChild(el);
    };

    const addIndustry = (item = { title: '', description: '', bullets: [], chips: [] }) => {
        const chipsText = (item.chips || []).map(c => `${c.label || ''}|${c.url || ''}`).join('\n');
        const bulletsText = (item.bullets || []).join('\n');
        const el = document.createElement('div');
        el.className = 'industry-row border rounded-3 p-3 bg-light';
        el.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong class="small text-primary">Industry Card</strong>
                <button type="button" class="btn btn-sm btn-outline-danger py-0" onclick="this.closest('.industry-row').remove()"><i class="bi bi-trash"></i> Remove</button>
            </div>
            <input type="text" class="form-control form-control-sm mb-2 ind-title" placeholder="1. Oil & Gas Drilling Fluids" value="${esc(item.title)}">
            <textarea class="form-control form-control-sm mb-2 ind-desc" rows="2" placeholder="Industry summary paragraph...">${esc(item.description)}</textarea>
            <textarea class="form-control form-control-sm mb-2 ind-bullets" rows="2" placeholder="One bullet point per line (HTML allowed)">${esc(bulletsText)}</textarea>
            <textarea class="form-control form-control-sm ind-chips" rows="2" placeholder="Featured chips (one per line as Label|/url)">${esc(chipsText)}</textarea>`;
        document.getElementById('industriesContainer').appendChild(el);
    };

    const addPortfolioRow = (item = { name: '', url: '', formula: '', grades: '', badge_color: 'primary', application: '' }) => {
        const colors = ['primary', 'success', 'info', 'warning', 'danger', 'secondary'];
        const el = document.createElement('div');
        el.className = 'row g-2 align-items-center portfolio-row border rounded p-2 bg-light';
        el.innerHTML = `
            <div class="col-md-3"><input type="text" class="form-control form-control-sm pr-name" placeholder="Product Name" value="${esc(item.name)}"></div>
            <div class="col-md-2"><input type="text" class="form-control form-control-sm pr-url" placeholder="/slug" value="${esc(item.url)}"></div>
            <div class="col-md-2"><input type="text" class="form-control form-control-sm pr-formula" placeholder="Formula HTML" value="${esc(item.formula)}"></div>
            <div class="col-md-2"><input type="text" class="form-control form-control-sm pr-grades" placeholder="Grades" value="${esc(item.grades)}"></div>
            <div class="col-md-2"><select class="form-select form-select-sm pr-color">${colors.map(c => `<option value="${c}" ${item.badge_color === c ? 'selected' : ''}>${c}</option>`).join('')}</select></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.portfolio-row').remove()"><i class="bi bi-trash"></i></button></div>
            <div class="col-12"><input type="text" class="form-control form-control-sm pr-app" placeholder="Primary Application" value="${esc(item.application)}"></div>`;
        document.getElementById('portfolioRowsContainer').appendChild(el);
    };

    const addUsp = (item = { title: '', description: '', bullets: [] }) => {
        const el = document.createElement('div');
        el.className = 'usp-row border rounded-3 p-3 bg-light';
        el.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <strong class="small text-primary">Advantage / USP Card</strong>
                <button type="button" class="btn btn-sm btn-outline-danger py-0" onclick="this.closest('.usp-row').remove()"><i class="bi bi-trash"></i> Remove</button>
            </div>
            <input type="text" class="form-control form-control-sm mb-2 usp-title" placeholder="1. Moisture-Proof Packaging" value="${esc(item.title)}">
            <textarea class="form-control form-control-sm mb-2 usp-desc" rows="2" placeholder="Card description...">${esc(item.description)}</textarea>
            <textarea class="form-control form-control-sm usp-bullets" rows="3" placeholder="One bullet point per line (HTML allowed)">${esc((item.bullets || []).join('\n'))}</textarea>`;
        document.getElementById('uspsContainer').appendChild(el);
    };

    const addSimpleLinkRow = (containerId, rowClass, item = { label: '', url: '' }) => {
        const el = document.createElement('div');
        el.className = `row g-2 align-items-center ${rowClass} border rounded p-2 bg-light`;
        el.innerHTML = `
            <div class="col-md-5"><input type="text" class="form-control form-control-sm sl-label" placeholder="Label" value="${esc(item.label)}"></div>
            <div class="col-md-6"><input type="text" class="form-control form-control-sm sl-url" placeholder="/page-url" value="${esc(item.url)}"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.${rowClass}').remove()"><i class="bi bi-trash"></i></button></div>`;
        document.getElementById(containerId).appendChild(el);
    };

    const addSidebarHub = (item = { icon: 'bi-water', title: '', description: '' }) => {
        const el = document.createElement('div');
        el.className = 'row g-2 align-items-center sidebar-hub-row border rounded p-2 bg-light';
        el.innerHTML = `
            <div class="col-md-2"><input type="text" class="form-control form-control-sm sh-icon" placeholder="bi-water" value="${esc(item.icon || 'bi-water')}"></div>
            <div class="col-md-4"><input type="text" class="form-control form-control-sm sh-title" placeholder="Hub / Port Title" value="${esc(item.title)}"></div>
            <div class="col-md-5"><input type="text" class="form-control form-control-sm sh-desc" placeholder="Short description" value="${esc(item.description)}"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.sidebar-hub-row').remove()"><i class="bi bi-trash"></i></button></div>`;
        document.getElementById('sidebarHubsContainer').appendChild(el);
    };

    // Hydrate initial rows
    (initialData.intro_paragraphs || []).forEach(p => addIntroPara(p));
    (initialData.port_badges || []).forEach(b => addPortBadge(b));
    (initialData.industries || []).forEach(i => addIndustry(i));
    (initialData.portfolio_rows || []).forEach(r => addPortfolioRow(r));
    (initialData.usps || []).forEach(u => addUsp(u));
    (initialData.tags || []).forEach(t => addSimpleLinkRow('tagsContainer', 'tag-row', t));
    (initialData.sidebar_hubs || []).forEach(h => addSidebarHub(h));
    (initialData.sidebar_products || []).forEach(p => addSimpleLinkRow('sidebarProductsContainer', 'sp-row', p));

    // Bind add buttons
    document.getElementById('btnAddIntroPara').onclick = () => addIntroPara();
    document.getElementById('btnAddPortBadge').onclick = () => addPortBadge();
    document.getElementById('btnAddIndustry').onclick = () => addIndustry();
    document.getElementById('btnAddPortfolioRow').onclick = () => addPortfolioRow();
    document.getElementById('btnAddUsp').onclick = () => addUsp();
    document.getElementById('btnAddTag').onclick = () => addSimpleLinkRow('tagsContainer', 'tag-row');
    document.getElementById('btnAddSidebarHub').onclick = () => addSidebarHub();
    document.getElementById('btnAddSidebarProduct').onclick = () => addSimpleLinkRow('sidebarProductsContainer', 'sp-row');

    // Serialize all repeaters into hidden JSON inputs on submit
    document.getElementById('locationForm').addEventListener('submit', function () {
        const introParas = [...document.querySelectorAll('.intro-para-row textarea')].map(t => t.value.trim()).filter(Boolean);
        document.getElementById('intro_paragraphs_json').value = JSON.stringify(introParas);

        const portBadges = [...document.querySelectorAll('.port-badge-row')].map(r => ({
            label: r.querySelector('.pb-label').value.trim(),
            icon: r.querySelector('.pb-icon').value.trim() || 'bi-water',
            style: r.querySelector('.pb-style').value,
        })).filter(x => x.label);
        document.getElementById('port_badges_json').value = JSON.stringify(portBadges);

        const industries = [...document.querySelectorAll('.industry-row')].map(r => ({
            title: r.querySelector('.ind-title').value.trim(),
            description: r.querySelector('.ind-desc').value.trim(),
            bullets: r.querySelector('.ind-bullets').value.split('\n').map(s => s.trim()).filter(Boolean),
            chips: r.querySelector('.ind-chips').value.split('\n').map(s => s.trim()).filter(Boolean).map(line => {
                const [label, url] = line.split('|');
                return { label: (label || '').trim(), url: (url || '').trim() };
            }).filter(c => c.label),
        })).filter(x => x.title);
        document.getElementById('industries_json').value = JSON.stringify(industries);

        const portfolioRows = [...document.querySelectorAll('.portfolio-row')].map(r => ({
            name: r.querySelector('.pr-name').value.trim(),
            url: r.querySelector('.pr-url').value.trim(),
            formula: r.querySelector('.pr-formula').value.trim(),
            grades: r.querySelector('.pr-grades').value.trim(),
            badge_color: r.querySelector('.pr-color').value,
            application: r.querySelector('.pr-app').value.trim(),
        })).filter(x => x.name);
        document.getElementById('portfolio_rows_json').value = JSON.stringify(portfolioRows);

        const usps = [...document.querySelectorAll('.usp-row')].map(r => ({
            title: r.querySelector('.usp-title').value.trim(),
            description: r.querySelector('.usp-desc').value.trim(),
            bullets: r.querySelector('.usp-bullets').value.split('\n').map(s => s.trim()).filter(Boolean),
        })).filter(x => x.title);
        document.getElementById('usps_json').value = JSON.stringify(usps);

        const tags = [...document.querySelectorAll('.tag-row')].map(r => ({
            label: r.querySelector('.sl-label').value.trim(),
            url: r.querySelector('.sl-url').value.trim(),
        })).filter(x => x.label);
        document.getElementById('tags_json').value = JSON.stringify(tags);

        const sidebarHubs = [...document.querySelectorAll('.sidebar-hub-row')].map(r => ({
            icon: r.querySelector('.sh-icon').value.trim() || 'bi-water',
            title: r.querySelector('.sh-title').value.trim(),
            description: r.querySelector('.sh-desc').value.trim(),
        })).filter(x => x.title);
        document.getElementById('sidebar_hubs_json').value = JSON.stringify(sidebarHubs);

        const sidebarProducts = [...document.querySelectorAll('.sp-row')].map(r => ({
            label: r.querySelector('.sl-label').value.trim(),
            url: r.querySelector('.sl-url').value.trim(),
        })).filter(x => x.label);
        document.getElementById('sidebar_products_json').value = JSON.stringify(sidebarProducts);
    });
});
</script>
@endpush
