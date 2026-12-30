@extends('layouts.app')

@section('seo')
    <title>{{ $location->meta_title ?: ($location->hero_title ?: ($location->name . ' Export Services | S R Chemicals')) }}</title>
    <meta name="description" content="{{ $location->meta_description ?: $location->description }}">
    @if(!empty($location->meta_keywords))
    <meta name="keywords" content="{{ $location->meta_keywords }}">
    @endif
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="{{ $location->og_title ?: ($location->meta_title ?: $location->hero_title ?: $location->name) }}">
    <meta property="og:description" content="{{ $location->og_description ?: ($location->meta_description ?: $location->description) }}">
    <meta property="og:url" content="{{ $location->og_url ?: ('https://srchems.com/' . $location->slug) }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $location->og_image_url }}">

    @if(!empty($location->schema_markup))
        @if(\Illuminate\Support\Str::contains($location->schema_markup, '<script'))
            {!! $location->schema_markup !!}
        @else
            <script type="application/ld+json">{!! $location->schema_markup !!}</script>
        @endif
    @endif
@endsection

@section('content')

@php
    $portBadges = is_array($location->port_badges) ? $location->port_badges : [];
    $introParagraphs = is_array($location->intro_paragraphs) ? $location->intro_paragraphs : [];
    $industries = is_array($location->industries) ? $location->industries : [];
    $portfolioRows = is_array($location->portfolio_rows) ? $location->portfolio_rows : [];
    $usps = is_array($location->usps) ? $location->usps : [];
    $tags = is_array($location->tags) ? $location->tags : [];
    $sidebarHubs = is_array($location->sidebar_hubs) ? $location->sidebar_hubs : [];
    $sidebarProducts = is_array($location->sidebar_products) ? $location->sidebar_products : [];
@endphp

<!-- ========================
    Page Title & Breadcrumb Hero
=========================== -->
<section class="src-page-hero position-relative">
    <div class="src-page-hero-bg" aria-hidden="true">
        <img src="{{ $location->hero_bg_image_url }}" alt="{{ $location->meta_title ?: $location->name }}" loading="eager">
    </div>
    <div class="container-fluid px-lg-5 position-relative" style="z-index: 2;">
        <div class="src-breadcrumb">
            <a href="{{ route('home') }}"><i class="bi bi-house-door-fill me-1"></i> Home</a>
            @if($location->show_locations_breadcrumb)
                <i class="bi bi-chevron-right small text-white-50"></i>
                <a href="{{ route('about') }}#locations">Locations</a>
            @endif
            <i class="bi bi-chevron-right small text-white-50"></i>
            <span class="active">{{ $location->breadcrumb_label ?: ($location->name . ' Export Services') }}</span>
        </div>
        <div class="row align-items-center justify-content-between g-4">
            <div class="col-lg-8">
                @if($location->hero_badge || $location->badge_text)
                    <span class="badge bg-primary text-white text-uppercase px-3 py-1 fw-bold small mb-2">
                        <i class="bi {{ $location->badge_icon ?: 'bi-globe2' }} me-1"></i> {{ $location->hero_badge ?: $location->badge_text }}
                    </span>
                @endif
                <h1 class="src-page-title">{{ $location->hero_title ?: $location->title }}</h1>
                @if($location->hero_subtitle)
                    <p class="text-white-50 fs-5 mt-2 mb-0" style="max-width: 680px;">
                        {{ $location->hero_subtitle }}
                    </p>
                @endif
            </div>
            @if($location->hero_card_title || $location->hero_card_subtitle)
                <div class="col-lg-4 text-lg-end">
                    <div class="d-inline-flex flex-column align-items-lg-end p-3 rounded-4" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                        @if($location->hero_card_label)
                            <span class="small text-warning fw-bold text-uppercase"><i class="bi bi-water"></i> {{ $location->hero_card_label }}</span>
                        @endif
                        @if($location->hero_card_title)
                            <span class="fw-bold text-white fs-5">{{ $location->hero_card_title }}</span>
                        @endif
                        @if($location->hero_card_subtitle)
                            <span class="small text-white-50">{{ $location->hero_card_subtitle }}</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- ========================
    Main Content Section (2-Column B2B Layout)
=========================== -->
<section class="py-5 py-lg-6 bg-white">
    <div class="container-fluid px-lg-5">
        <div class="row g-5">

            <!-- Main Content Column -->
            <div class="col-lg-8">

                <!-- Hero Banner Image Frame -->
                <div class="rounded-4 overflow-hidden shadow-sm border mb-4">
                    <img src="{{ $location->banner_image_url }}"
                         alt="{{ $location->banner_alt ?: ($location->hero_title ?: $location->name) }}"
                         class="img-fluid w-100"
                         style="max-height: 380px; object-fit: cover;"
                         loading="eager"
                         onerror="this.onerror=null; this.src='{{ asset('assets/images/blog/inorganic-chemicals-manufacturer.png') }}'">
                </div>

                <!-- Metadata Tags -->
                @if($location->meta_factory || $location->meta_sailings || $location->meta_corridor)
                    <div class="src-export-meta">
                        @if($location->meta_factory)
                            <span><i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $location->meta_factory }}</span>
                        @endif
                        @if($location->meta_sailings)
                            <span><i class="bi bi-water text-primary me-1"></i> {{ $location->meta_sailings }}</span>
                        @endif
                        @if($location->meta_corridor)
                            <span class="src-export-badge">{{ $location->meta_corridor }}</span>
                        @endif
                    </div>
                @endif

                <!-- Introduction Section -->
                @if($location->intro_heading)
                    <h2 class="fs-2 fw-bold text-dark mb-3">{{ $location->intro_heading }}</h2>
                @endif

                @forelse($introParagraphs as $idx => $para)
                    <p class="text-muted {{ $loop->last ? 'mb-4' : '' }}" style="line-height: 1.85; font-size: 1.02rem;">{!! $para !!}</p>
                @empty
                    @if($location->description)
                        <p class="text-muted mb-4" style="line-height: 1.85; font-size: 1.02rem;">{{ $location->description }}</p>
                    @endif
                @endforelse

                @if(!empty($portBadges))
                    <div class="d-flex flex-wrap gap-2 mb-5">
                        @foreach($portBadges as $pb)
                            @php $isPrimary = ($pb['style'] ?? 'primary') === 'primary'; @endphp
                            <span class="badge bg-light {{ $isPrimary ? 'text-primary' : 'text-dark' }} border px-3 py-2 fw-semibold">
                                <i class="bi {{ $pb['icon'] ?? ($isPrimary ? 'bi-water' : 'bi-geo-alt-fill') }} {{ $isPrimary ? '' : 'text-danger' }} me-1"></i> {{ $pb['label'] ?? '' }}
                            </span>
                        @endforeach
                    </div>
                @elseif(!empty($location->hubs_list))
                    <div class="d-flex flex-wrap gap-2 mb-5">
                        @foreach($location->hubs_list as $hub)
                            <span class="badge bg-light text-primary border px-3 py-2 fw-semibold">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $hub }}
                            </span>
                        @endforeach
                    </div>
                @endif

                @if(!empty($industries))
                    <hr class="my-5 opacity-25">

                    <!-- Strategic Industries Section -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
                        <div>
                            <h2 class="fs-2 fw-bold text-dark mb-1">{{ $location->industries_heading ?: ('Strategic Industries We Serve in ' . $location->name) }}</h2>
                            @if($location->industries_subtitle)
                                <p class="text-muted mb-0" style="line-height: 1.85;">{{ $location->industries_subtitle }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="swiper src-export-industry-swiper pb-4 mb-4">
                        <div class="swiper-wrapper align-items-stretch">
                            @foreach($industries as $ind)
                                <div class="swiper-slide h-auto">
                                    <div class="src-export-industry-card h-100 d-flex flex-column mb-0">
                                        <h3>{{ $ind['title'] ?? '' }}</h3>
                                        @if(!empty($ind['description']))
                                            <p class="text-muted mb-3" style="line-height: 1.75;">{!! $ind['description'] !!}</p>
                                        @endif
                                        @if(!empty($ind['bullets']))
                                            <ul class="text-muted ps-3 mb-3" style="line-height: 1.9;">
                                                @foreach($ind['bullets'] as $b)
                                                    <li>{!! $b !!}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                        @if(!empty($ind['chips']))
                                            <div class="d-flex flex-wrap align-items-center gap-2 pt-2 border-top mt-auto">
                                                <span class="small fw-bold text-dark">Featured:</span>
                                                @foreach($ind['chips'] as $chip)
                                                    <a href="{{ \App\Models\Location::resolveLink($chip['url'] ?? '') }}" class="src-export-chip">{{ $chip['label'] ?? '' }}</a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 src-slider-controls src-export-industry-controls">
                            <div class="swiper-pagination src-export-ind-pagination position-static w-auto"></div>
                            <div class="src-slider-arrows d-flex gap-2">
                                <button class="src-slider-btn src-export-ind-prev" type="button" aria-label="Previous Industry"><i class="bi bi-chevron-left"></i></button>
                                <button class="src-slider-btn src-export-ind-next" type="button" aria-label="Next Industry"><i class="bi bi-chevron-right"></i></button>
                            </div>
                        </div>
                    </div>
                @endif

                @if(!empty($portfolioRows))
                    <hr class="my-5 opacity-25">

                    <!-- Product Portfolio Table -->
                    <h2 class="fs-2 fw-bold text-dark mb-3">{{ $location->portfolio_heading ?: ('Export Product Portfolio for ' . $location->name) }}</h2>
                    @if($location->portfolio_subtitle)
                        <p class="text-muted mb-4" style="line-height: 1.85;">{{ $location->portfolio_subtitle }}</p>
                    @endif

                    <div class="table-responsive border rounded-4 shadow-sm mb-5">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3 px-4" style="min-width:200px;">Product Name</th>
                                    <th class="py-3 px-3" style="min-width:110px;">Chemical Formula</th>
                                    <th class="py-3 px-3" style="min-width:180px;">{{ $location->portfolio_col_grade ?: 'Available Export Grades' }}</th>
                                    <th class="py-3 px-4" style="min-width:230px;">{{ $location->portfolio_col_app ?: ('Primary Application in ' . $location->name) }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($portfolioRows as $idx => $row)
                                    @php $badgeColor = in_array($row['badge_color'] ?? 'primary', ['primary','success','info','warning','danger','secondary']) ? ($row['badge_color'] ?? 'primary') : 'primary'; @endphp
                                    <tr class="{{ $idx % 2 === 1 ? 'table-light' : '' }}">
                                        <td class="py-3 px-4 fw-bold">
                                            @if(!empty($row['url']))
                                                <a href="{{ \App\Models\Location::resolveLink($row['url']) }}" class="text-primary text-decoration-none">{{ $row['name'] ?? '' }}</a>
                                            @else
                                                {{ $row['name'] ?? '' }}
                                            @endif
                                        </td>
                                        <td class="px-3"><code>{!! $row['formula'] ?? '' !!}</code></td>
                                        <td class="px-3"><span class="badge bg-{{ $badgeColor }}-subtle text-{{ $badgeColor }}">{!! $row['grades'] ?? '' !!}</span></td>
                                        <td class="px-4 text-muted small">{{ $row['application'] ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if(!empty($usps))
                    <hr class="my-5 opacity-25">

                    <!-- Why Partner Section -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
                        <div>
                            <h2 class="fs-2 fw-bold text-dark mb-1">{{ $location->usps_heading ?: ('Why Importers in ' . $location->name . ' Partner with S R Chemicals') }}</h2>
                            @if($location->usps_subtitle)
                                <p class="text-muted mb-0" style="line-height: 1.85;">{{ $location->usps_subtitle }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="swiper src-export-usp-swiper pb-4 mb-4">
                        <div class="swiper-wrapper align-items-stretch">
                            @foreach($usps as $usp)
                                <div class="swiper-slide h-auto">
                                    <div class="src-export-usp-card h-100">
                                        <h4>{{ $usp['title'] ?? '' }}</h4>
                                        @if(!empty($usp['description']))
                                            <p class="text-muted mb-2">{!! $usp['description'] !!}</p>
                                        @endif
                                        @if(!empty($usp['bullets']))
                                            <ul class="text-muted ps-3 mb-0" style="line-height: 1.8;">
                                                @foreach($usp['bullets'] as $b)
                                                    <li>{!! $b !!}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 src-slider-controls src-export-usp-controls">
                            <div class="swiper-pagination src-export-usp-pagination position-static w-auto"></div>
                            <div class="src-slider-arrows d-flex gap-2">
                                <button class="src-slider-btn src-export-usp-prev" type="button" aria-label="Previous Advantage"><i class="bi bi-chevron-left"></i></button>
                                <button class="src-slider-btn src-export-usp-next" type="button" aria-label="Next Advantage"><i class="bi bi-chevron-right"></i></button>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Request an Export Quote Section -->
                <div class="src-export-cta-box">
                    <h3>{{ $location->cta_heading ?: ('Request an Export Quote for ' . $location->name) }}</h3>
                    @if($location->cta_description)
                        <p class="text-light mb-4" style="line-height: 1.85; opacity: 0.94;">{{ $location->cta_description }}</p>
                    @endif
                    <div class="d-flex flex-column gap-2 mb-4 p-3 rounded-3" style="background: rgba(255, 255, 255, 0.08);">
                        @if($location->cta_phone)
                            <div><i class="bi bi-telephone-fill text-warning me-2"></i> <strong>Export Desk Phone:</strong> <a href="{{ $location->cta_phone_url ?: ('tel:' . preg_replace('/[^0-9+]/', '', $location->cta_phone)) }}" class="text-white fw-bold" @if(\Illuminate\Support\Str::startsWith($location->cta_phone_url ?? '', 'https://')) target="_blank" rel="noopener noreferrer" @endif>{{ $location->cta_phone }}</a></div>
                        @endif
                        @if($location->cta_email)
                            <div><i class="bi bi-envelope-fill text-warning me-2"></i> <strong>Export Desk Email:</strong> <a href="mailto:{{ $location->cta_email }}" class="text-white fw-bold">{{ $location->cta_email }}</a></div>
                        @endif
                        @if($location->cta_address)
                            <div><i class="bi bi-geo-alt-fill text-warning me-2"></i> <strong>Plant Address:</strong> {{ $location->cta_address }}</div>
                        @endif
                        @if($location->cta_hours)
                            <div><i class="bi bi-clock-fill text-warning me-2"></i> <strong>Operating Hours:</strong> {{ $location->cta_hours }}</div>
                        @endif
                    </div>
                    <a href="{{ \App\Models\Location::resolveLink($location->cta_button_url ?: '/contact-us') }}" class="src-btn-cta">
                        <span>{{ $location->cta_button_label ?: 'Send Export Inquiry' }}</span>
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

                @if(!empty($tags))
                    <!-- SEO Tags Footer -->
                    <div class="d-flex flex-wrap align-items-center gap-2 pt-3 border-top">
                        <strong class="text-dark small">Export Tags:</strong>
                        @foreach($tags as $tg)
                            <a href="{{ \App\Models\Location::resolveLink($tg['url'] ?? '') }}" class="badge bg-light text-muted border text-decoration-none">{{ $tg['label'] ?? '' }}</a>
                        @endforeach
                    </div>
                @endif

            </div>

            <!-- Sidebar Column -->
            <div class="col-lg-4">

                <!-- Quick Contact Widget -->
                <div class="src-export-sidebar-widget">
                    <div class="src-widget-header d-flex align-items-center gap-2">
                        <i class="bi bi-headset text-warning"></i>
                        <span>{{ $location->sidebar_desk_title ?: ($location->name . ' Export Desk') }}</span>
                    </div>
                    <div class="src-widget-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p-2 bg-primary-subtle text-primary rounded-3">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div>
                                <span class="small text-muted d-block">Direct Phone</span>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $location->sidebar_phone ?: '+919913645555') }}" class="fw-bold text-dark text-decoration-none">{{ $location->sidebar_phone ?: '+91 9913645555' }}</a>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p-2 bg-primary-subtle text-primary rounded-3">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <span class="small text-muted d-block">Export Inquiries</span>
                                <a href="mailto:{{ $location->sidebar_email ?: 'info@srchems.com' }}" class="fw-bold text-dark text-decoration-none">{{ $location->sidebar_email ?: 'info@srchems.com' }}</a>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="p-2 bg-primary-subtle text-primary rounded-3">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <span class="small text-muted d-block">Facility Location</span>
                                <span class="fw-bold text-dark small">{{ $location->sidebar_location ?: 'Panoli GIDC, Bharuch, Gujarat, India' }}</span>
                            </div>
                        </div>
                        <a href="{{ route('contact_us') }}" class="src-btn-primary w-100 justify-content-center text-center">
                            <span>Request Quote Now</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                @if(!empty($sidebarHubs))
                    <!-- Key Ports & Hubs Card -->
                    <div class="src-export-sidebar-widget">
                        <div class="src-widget-header d-flex align-items-center gap-2">
                            <i class="bi bi-water text-info"></i>
                            <span>{{ $location->sidebar_hubs_title ?: ('Major ' . $location->name . ' Hubs Served') }}</span>
                        </div>
                        <div class="src-widget-body">
                            @foreach($sidebarHubs as $sh)
                                <div class="src-export-hub-card">
                                    <h5><i class="bi {{ $sh['icon'] ?? 'bi-water' }} text-primary me-1"></i> {{ $sh['title'] ?? '' }}</h5>
                                    <p>{!! $sh['description'] ?? '' !!}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($sidebarProducts))
                    <!-- Product Range Card -->
                    <div class="src-export-sidebar-widget">
                        <div class="src-widget-header d-flex align-items-center gap-2">
                            <i class="bi bi-collection text-success"></i>
                            <span>Export Phosphate Range</span>
                        </div>
                        <div class="src-widget-body p-0">
                            <ul class="list-group list-group-flush rounded-bottom">
                                @foreach($sidebarProducts as $sp)
                                    <li class="list-group-item px-3 py-2">
                                        <a href="{{ \App\Models\Location::resolveLink($sp['url'] ?? '') }}" class="text-dark text-decoration-none d-flex justify-content-between align-items-center small fw-semibold">
                                            <span>{{ $sp['label'] ?? '' }}</span>
                                            <i class="bi bi-chevron-right text-muted"></i>
                                        </a>
                                    </li>
                                @endforeach
                                <li class="list-group-item px-3 py-2 bg-light">
                                    <a href="{{ route('our_products') }}" class="text-primary fw-bold text-decoration-none d-flex justify-content-between align-items-center small">
                                        <span>View All Products</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endif

                @if($location->sidebar_about_text)
                    <!-- About S R Chemicals Card -->
                    <div class="src-export-sidebar-widget">
                        <div class="src-widget-header d-flex align-items-center gap-2">
                            <i class="bi bi-building text-warning"></i>
                            <span>About S R Chemicals</span>
                        </div>
                        <div class="src-widget-body">
                            <p class="text-muted small mb-3" style="line-height: 1.7;">{{ $location->sidebar_about_text }}</p>
                            <a href="{{ route('about') }}" class="src-btn-outline-primary w-100 justify-content-center text-center">
                                <span>Learn More About Us</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
</section>

<!-- ========================
    Related Products Section
=========================== -->
<section class="py-5 bg-light border-top">
    <div class="container-fluid px-lg-5">
        <div class="src-section-header mb-4">
            <span class="src-subheading">{{ $location->related_subheading ?: 'International Trade Portfolio' }}</span>
            <h2 class="src-title">{{ $location->related_heading ?: 'Explore Phosphate Compounds for Export' }}</h2>
            <p class="src-desc mb-0">{{ $location->related_subtitle ?: 'Browse SR Chems inorganic salts available for bulk international orders.' }}</p>
        </div>
        <div class="row g-3 text-center">
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('sodium_hexameta_phosphate') }}" class="src-export-tile">
                    <i class="bi bi-droplet-fill text-primary fs-3 mb-2"></i>
                    <span>SHMP</span>
                    <span class="small text-muted fw-normal">Sodium Hexameta</span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('trisodium_phosphate_anhydrous') }}" class="src-export-tile">
                    <i class="bi bi-hexagon-fill text-success fs-3 mb-2"></i>
                    <span>TSP</span>
                    <span class="small text-muted fw-normal">Trisodium</span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('mono_sodium_phosphate_anhydrous_sr') }}" class="src-export-tile">
                    <i class="bi bi-gem text-info fs-3 mb-2"></i>
                    <span>MSP</span>
                    <span class="small text-muted fw-normal">Monosodium</span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('di_sodium_phosphate_anhydrous_sr') }}" class="src-export-tile">
                    <i class="bi bi-box-fill text-warning fs-3 mb-2"></i>
                    <span>DSP</span>
                    <span class="small text-muted fw-normal">Disodium</span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('di_potassium_phosphate') }}" class="src-export-tile">
                    <i class="bi bi-shield-shaded text-danger fs-3 mb-2"></i>
                    <span>DKP</span>
                    <span class="small text-muted fw-normal">Dipotassium</span>
                </a>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('our_products') }}" class="src-export-tile bg-primary text-white">
                    <i class="bi bi-arrow-right-circle-fill text-white fs-3 mb-2"></i>
                    <span class="text-white">All Products</span>
                    <span class="small text-white-50 fw-normal">View Catalog</span>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
