@extends('layouts.app')

@section('seo')
<title>{{ $product->meta_title ?: ($product->name . ' Manufacturer | SR Chems') }}</title>
    <meta name="description" content="{{ $product->meta_description ?: ($product->excerpt ?: ($product->name . ' bulk manufacturer and supplier from S R Chemicals.')) }}">
    @if(!empty($product->meta_keywords))
    <meta name="keywords" content="{{ $product->meta_keywords }}">
    @endif
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="{{ $product->og_title ?: ($product->meta_title ?: $product->name) }}">
    <meta property="og:description" content="{{ $product->og_description ?: ($product->meta_description ?: $product->excerpt) }}">
    <meta property="og:url" content="{{ $product->og_url ?: ($product->canonical_url ?: url('/' . $product->slug)) }}">
    <meta property="og:type" content="website">
    @php
        $ogImgUrl = 'https://www.srchems.com/assets/images/logo/logo.1.jpg';
        if (!empty($product->og_image)) {
            $ogImgUrl = \Illuminate\Support\Str::startsWith($product->og_image, ['http://', 'https://']) ? $product->og_image : asset($product->og_image);
        }
    @endphp
    <meta property="og:image" content="{{ $ogImgUrl }}">
    @if(!empty($product->schema_markup))
        {!! $product->schema_markup !!}
    @endif
@endsection

@section('content')
@php
    $catSlugMap = [
        'Sodium Phosphate' => route('sodium_phosphate'),
        'Potassium Phosphate' => route('potassium_phosphate'),
        'Ammonium Phosphate' => route('ammonium_phosphate'),
    ];
    $catUrl = $catSlugMap[$product->category] ?? route('our_products');

    // Quick details: use DB JSON array if present, else synthesize from core fields
    $quickDetails = is_array($product->quick_details) ? $product->quick_details : [];
    if (empty($quickDetails) && !$product->quick_details) {
        $autoQuick = [];
        if ($product->chemical_name) $autoQuick[] = ['label' => 'Chemical Name', 'value' => e($product->chemical_name)];
        if ($product->chemical_formula) $autoQuick[] = ['label' => 'Chemical Formula', 'value' => e($product->chemical_formula)];
        if ($product->cas_number) $autoQuick[] = ['label' => 'CAS No', 'value' => e($product->cas_number)];
        if ($product->grade) $autoQuick[] = ['label' => 'Grade', 'value' => e($product->grade)];
        if ($product->packaging) $autoQuick[] = ['label' => 'Packaging', 'value' => e($product->packaging)];
        if ($product->applications) $autoQuick[] = ['label' => 'Application', 'value' => e($product->applications)];
        if (!empty($autoQuick)) {
            $quickDetails = $autoQuick;
        }
    }

    // Spec tabs: use DB JSON array if present, else synthesize from description/specifications/applications
    $specTabs = is_array($product->spec_tabs) ? $product->spec_tabs : [];
    if (empty($specTabs)) {
        $fallbackTabs = [];
        if (!empty($product->specifications)) {
            $fallbackTabs[] = [
                'title' => 'Product Specifications',
                'icon' => 'bi bi-card-checklist',
                'html' => $product->specifications,
            ];
        }
        if (!empty($product->description)) {
            $fallbackTabs[] = [
                'title' => 'Product Description',
                'icon' => 'bi bi-truck',
                'html' => '<table><tr class="color-white"><td><p>' . nl2br(e(strip_tags($product->description))) . '</p></td></tr></table>',
            ];
        }
        $specTabs = $fallbackTabs;
    }

    $relatedTabs = is_array($product->related_tabs) ? $product->related_tabs : [];
    $tabSlugId = $product->slug;
@endphp

<!-- ========================
    Page Hero Section
=========================== -->
<section class="src-page-hero position-relative">
    <div class="src-page-hero-bg" aria-hidden="true">
        <img src="{{ asset('assets/images/backgrounds/1.jpg') }}" alt="background" loading="eager">
    </div>
    <div class="container-fluid px-lg-5 position-relative" style="z-index: 2;">
        <div class="src-breadcrumb">
            <a href="{{ route('home') }}"><i class="bi bi-house-door-fill me-1"></i> Home</a>
            <i class="bi bi-chevron-right small text-white-50"></i>
            <a href="{{ route('our_products') }}">Our Products</a>
            @if($product->category)
                <i class="bi bi-chevron-right small text-white-50"></i>
                <a href="{{ $catUrl }}">{{ $product->category }}</a>
            @endif
            <i class="bi bi-chevron-right small text-white-50"></i>
            <span class="active">{{ $product->name }}</span>
        </div>
        <div class="row align-items-center justify-content-between g-4">
            <div class="col-lg-8">
                @if($product->hero_tag)
                    <div class="src-hero-tag mb-3">
                        <i class="bi bi-shield-check"></i> {{ $product->hero_tag }}
                    </div>
                @endif
                <h1 class="src-page-title">{{ $product->name }}</h1>
                <p class="text-white-50 mt-3 mb-0 fs-5" style="max-width: 720px;">
                    {{ $product->hero_subtitle ?: ($product->excerpt ?: ('Manufacturer and bulk exporter of high-purity ' . $product->name . ' for industrial processing, pharmaceutical buffers, and specialty manufacturing.')) }}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('contact_us') }}" class="src-btn-cta">
                    <span>Send Inquiry</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<!-- /.page-hero -->

<!-- ========================
    Product Overview & Quick Details
=========================== -->
<section class="src-product-overview">
    <div class="container-fluid px-lg-5">
        <div class="row g-5">
            <div class="col-12 col-xl-7">
                <div class="mb-4">
                    <span class="src-section-badge mb-2">Compound Profile</span>
                    <h3 class="src-section-title">{{ $product->section_heading ?: $product->name }}</h3>
                </div>
                <div class="src-product-img-card">
                    <span class="src-prod-pill">{{ $product->prod_pill ?: (($product->grade ?: 'Pure Grade') . ' • Panoli GIDC') }}</span>
                    <img src="{{ $product->featured_image_url }}" alt="{{ $product->image_alt ?: $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('assets/images/logo/logo.1.jpg') }}'">
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="src-quick-details-card">
                    <h5 class="pricing-title">Product Details:</h5>
                    <ul class="pricing-list">
                        @foreach($quickDetails as $qd)
                            <li><span>{{ $qd['label'] ?? '' }}</span><span>{!! $qd['value'] ?? '' !!}</span></li>
                        @endforeach
                    </ul>
                    <a href="{{ route('contact_us') }}" class="btn-quick-inquire">
                        <i class="bi bi-envelope-fill"></i>
                        <span>Send Inquiry</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        @if(!empty($specTabs))
        <!-- ========================
            Tabbed Technical Specifications & Data Tables
        =========================== -->
        <div class="src-tabs-container mt-5">
            <ul class="nav nav-tabs src-spec-nav-tabs" id="{{ $tabSlugId }}SpecsTabs" role="tablist">
                @foreach($specTabs as $idx => $tab)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $idx === 0 ? 'active' : '' }}"
                                id="tab-{{ $tabSlugId }}-spec-{{ $idx }}-btn"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-{{ $tabSlugId }}-spec-{{ $idx }}"
                                type="button"
                                role="tab"
                                aria-controls="tab-{{ $tabSlugId }}-spec-{{ $idx }}"
                                aria-selected="{{ $idx === 0 ? 'true' : 'false' }}">
                            <i class="{{ $tab['icon'] ?? 'bi bi-card-checklist' }}"></i> {{ $tab['title'] }}
                        </button>
                    </li>
                @endforeach
            </ul>

            <div class="tab-content src-spec-tab-content" id="{{ $tabSlugId }}SpecsTabsContent">
                @foreach($specTabs as $idx => $tab)
                    <div class="tab-pane fade {{ $idx === 0 ? 'show active' : '' }} src-spec-block-tab"
                         id="tab-{{ $tabSlugId }}-spec-{{ $idx }}"
                         role="tabpanel"
                         aria-labelledby="tab-{{ $tabSlugId }}-spec-{{ $idx }}-btn">
                        @php $tabHeadingTag = ($tab['heading_tag'] ?? 'h6') === 'div' ? 'div' : 'h6'; @endphp
                        <{{ $tabHeadingTag }} class="heading-title">{{ $tab['title'] }}</{{ $tabHeadingTag }}>
                        <div class="table-responsive">
                            {!! \App\Models\Product::localizeHtmlAssets($tab['html'] ?? '') !!}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@if(!empty($relatedTabs))
<!-- ========================
    Related Chemical Compounds - Modern Interactive Tabbed Showcase
=========================== -->
<section class="src-related-products-section">
    <div class="container-fluid px-lg-5">
        <div class="text-center mb-5">
            <span class="src-section-badge mb-2">Related Products</span>
            <div class="fs-2 fw-bold text-navy-900 mb-2">Complementary Inorganic Formulations</div>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                Explore complementary pure-grade and technical phosphate compounds manufactured at our Panoli plant.
            </p>
        </div>

        <div class="src-related-tabs-wrapper">
            <ul class="nav nav-tabs src-rel-nav-tabs" id="{{ $tabSlugId }}RelTabs" role="tablist">
                @foreach($relatedTabs as $idx => $rel)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $idx === 0 ? 'active' : '' }}"
                                id="tab-{{ $tabSlugId }}-rel-{{ $idx }}-btn"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-{{ $tabSlugId }}-rel-{{ $idx }}"
                                type="button"
                                role="tab"
                                aria-controls="tab-{{ $tabSlugId }}-rel-{{ $idx }}"
                                aria-selected="{{ $idx === 0 ? 'true' : 'false' }}">
                            <span class="rel-tab-badge">{{ $rel['badge'] ?? 'Pure' }}</span>
                            <span>{{ $rel['title'] ?? '' }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>

            <div class="tab-content src-rel-tab-content" id="{{ $tabSlugId }}RelTabsContent">
                @foreach($relatedTabs as $idx => $rel)
                    <div class="tab-pane fade {{ $idx === 0 ? 'show active' : '' }} src-rel-showcase-card"
                         id="tab-{{ $tabSlugId }}-rel-{{ $idx }}"
                         role="tabpanel"
                         aria-labelledby="tab-{{ $tabSlugId }}-rel-{{ $idx }}-btn">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                            <h5 class="heading-title mb-0">{{ $rel['title'] ?? '' }}</h5>
                            <a href="{{ route('contact_us') }}" class="src-btn-cta py-2 px-3 fs-6">
                                <span>Request Quote</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                        <div class="row g-4 align-items-center">
                            <div class="col-12 col-lg-4">
                                <div class="src-rel-img-box">
                                    @php
                                        $relImg = $rel['image'] ?? 'assets/images/logo/logo.1.jpg';
                                        $relImgSrc = \App\Models\Product::resolveMediaUrl($relImg, 'assets/images/logo/logo.1.jpg', 'uploads/products');
                                    @endphp
                                    <img src="{{ $relImgSrc }}" alt="{{ $rel['title'] ?? 'about' }}" loading="lazy">
                                </div>
                            </div>
                            <div class="col-12 col-lg-8">
                                <ul class="src-rel-specs-list">
                                    @foreach(($rel['specs'] ?? []) as $sp)
                                        <li><b>{{ $sp['label'] ?? '' }}</b><span>{!! $sp['value'] ?? '' !!}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@endsection
