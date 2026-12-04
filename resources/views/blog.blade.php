@extends('layouts.app')

@section('seo')
    <title>Blog | Chemical Industry Insights | S R Chemicals</title>
    <meta name="description" content="Read the latest articles, industry news and product insights from S R Chemicals – a leading phosphate salt manufacturer from GIDC Panoli, Gujarat, India.">
    <meta name="keywords" content="SR Chemicals blog, phosphate chemicals blog, inorganic chemicals news, chemical industry India, phosphate salt insights">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Blog | Chemical Industry Insights | S R Chemicals">
    <meta property="og:description" content="Latest articles and industry insights from S R Chemicals – phosphate salt manufacturer from Gujarat, India.">
    <meta property="og:url" content="https://srchems.com/blog">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://srchems.com/assets/images/logo/logo.1.jpg">
@endsection

@section('content')

<style>
/* =====================================================
   S R CHEMICALS — Modern B2B Blog Redesign Styles
   ===================================================== */

/* Page Hero */
.src-blog-hero {
    position: relative;
    background: linear-gradient(135deg, #07101e 0%, #0c1e3d 60%, #142a52 100%);
    padding: 72px 0 54px;
    overflow: hidden;
    color: #ffffff;
}
.src-blog-hero-bg {
    position: absolute;
    inset: 0;
    z-index: 1;
    overflow: hidden;
    opacity: 0.22;
}
.src-blog-hero-bg img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.85) contrast(1.1);
}
.src-blog-hero .container-fluid {
    position: relative;
    z-index: 2;
}
.src-blog-hero .src-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.16);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 13px;
    margin-bottom: 20px;
}
.src-blog-hero .src-breadcrumb a {
    color: #cbd5e1;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s ease;
}
.src-blog-hero .src-breadcrumb a:hover {
    color: #ffffff;
}
.src-blog-hero .src-breadcrumb span.active {
    color: #e8792a;
    font-weight: 600;
}
.src-blog-hero h1 {
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    font-size: clamp(28px, 4vw, 44px);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.25;
    letter-spacing: -0.02em;
    margin-bottom: 12px;
}

/* Blog Section Wrapper */
.src-blog-section {
    background-color: #f8fafc;
    padding: 56px 0 80px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

/* Filter & Search Toolbar */
.src-blog-toolbar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 22px 24px;
    margin-bottom: 40px;
    box-shadow: 0 4px 18px rgba(12, 30, 61, 0.04);
}
.src-filter-pills {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}
.src-filter-btn {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    padding: 7px 18px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.22s ease;
    white-space: nowrap;
}
.src-filter-btn:hover {
    background: #e8f0fd;
    color: #1a4fa0;
    border-color: #cfe0fc;
}
.src-filter-btn.active {
    background: #1a4fa0;
    color: #ffffff;
    border-color: #1a4fa0;
    box-shadow: 0 4px 12px rgba(26, 79, 160, 0.25);
}
.src-search-box {
    position: relative;
}
.src-search-box input {
    width: 100%;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 50px;
    padding: 10px 42px 10px 42px;
    font-size: 13.5px;
    color: #0c1e3d;
    transition: all 0.2s ease;
}
.src-search-box input:focus {
    background: #ffffff;
    border-color: #1a4fa0;
    outline: none;
    box-shadow: 0 0 0 3px rgba(26, 79, 160, 0.15);
}
.src-search-box .src-search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    pointer-events: none;
    font-size: 14px;
}
.src-search-box .src-search-clear {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    font-size: 16px;
    display: none;
    padding: 2px 6px;
}
.src-search-box .src-search-clear:hover {
    color: #0c1e3d;
}

/* Blog Cards Grid */
.src-blog-col {
    margin-bottom: 30px;
    display: flex;
    transition: opacity 0.25s ease, transform 0.25s ease;
}
.src-blog-col.src-hidden {
    display: none !important;
}
.src-blog-col a {
    text-decoration: none !important;
    display: flex;
    width: 100%;
}
.src-blog-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(12, 30, 61, 0.05);
    transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
    display: flex;
    flex-direction: column;
    width: 100%;
}
.src-blog-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(12, 30, 61, 0.12);
    border-color: #cbd5e1;
}

/* Card Image */
.src-blog-card > .src-card-img {
    position: relative;
    width: 100%;
    height: 220px;
    overflow: hidden;
    flex-shrink: 0;
    background: #0c1e3d;
    margin: 0 !important;
    padding: 0 !important;
}
.src-blog-card > .src-card-img img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    transition: transform 0.45s ease;
}
.src-blog-card:hover > .src-card-img img {
    transform: scale(1.06);
}

/* Category Pill on Image */
.src-img-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    background: rgba(12, 30, 61, 0.88);
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    z-index: 2;
}

/* Content Area */
.src-blog-card > .src-card-content {
    padding: 22px 24px 18px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.src-card-meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
}
.src-card-content .src-badge {
    display: inline-block;
    background: #e8f0fd;
    color: #1a4fa0;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 12px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid #cfe0fc;
}
.src-read-time {
    font-size: 11.5px;
    color: #64748b;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 4px;
}
.src-card-content .src-card-title {
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    font-size: 16.5px;
    font-weight: 700;
    color: #0c1e3d;
    line-height: 1.48;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.2s ease;
}
.src-blog-card:hover .src-card-title {
    color: #1a4fa0;
}
.src-card-content .src-card-excerpt {
    font-size: 13.5px;
    color: #64748b;
    line-height: 1.68;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 0;
}

/* Card Footer */
.src-blog-card > .src-card-footer {
    padding: 14px 24px;
    background: #fafcff;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}
.src-card-footer .src-date {
    font-size: 12px;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 5px;
    font-weight: 500;
}
.src-card-footer .src-date i {
    color: #1a4fa0;
}
.src-card-footer .src-readmore {
    font-size: 12.5px;
    font-weight: 700;
    color: #1a4fa0;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: gap 0.22s ease, color 0.22s ease;
}
.src-blog-card:hover .src-readmore {
    gap: 8px;
    color: #e8792a;
}

/* Bottom CTA Band */
.src-blog-cta-band {
    background: linear-gradient(135deg, #07101e 0%, #0c1e3d 50%, #142a52 100%);
    border-radius: 20px;
    padding: 44px 36px;
    color: #ffffff;
    margin-top: 20px;
    box-shadow: 0 16px 40px rgba(12, 30, 61, 0.16);
    position: relative;
    overflow: hidden;
}
.src-blog-cta-band::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -60px;
    width: 220px;
    height: 220px;
    background: rgba(232, 121, 42, 0.18);
    border-radius: 50%;
    filter: blur(45px);
}
.src-blog-cta-band .src-cta-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(232, 121, 42, 0.18);
    border: 1px solid rgba(232, 121, 42, 0.4);
    color: #ffaa6b;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 5px 14px;
    border-radius: 50px;
    margin-bottom: 14px;
}
.src-blog-cta-band .src-cta-title {
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    font-size: clamp(20px, 3vw, 28px);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.35;
    margin-bottom: 10px;
}
.src-blog-cta-band .src-cta-desc {
    color: #cbd5e1;
    font-size: 15px;
    max-width: 720px;
    line-height: 1.7;
    margin-bottom: 24px;
}

/* No Results State */
.src-no-results {
    display: none;
    text-align: center;
    padding: 60px 20px;
    background: #ffffff;
    border-radius: 16px;
    border: 1px dashed #cbd5e1;
    margin-bottom: 40px;
}
.src-no-results i {
    font-size: 42px;
    color: #94a3b8;
    margin-bottom: 14px;
    display: block;
}

@media (max-width: 991px) {
    .src-blog-hero { padding: 56px 0 42px; }
    .src-blog-section { padding: 42px 0 60px; }
}
@media (max-width: 767.98px) {
    .src-blog-hero {
        padding: 44px 0 32px;
    }
    .src-blog-hero .src-breadcrumb {
        display: inline-flex !important;
        flex-wrap: wrap !important;
        white-space: normal !important;
        border-radius: 12px !important;
        padding: 6px 12px !important;
        font-size: 12px !important;
        line-height: 1.4 !important;
        margin-bottom: 14px !important;
    }
    .src-blog-hero h1 {
        font-size: clamp(24px, 5.5vw, 32px);
        margin-bottom: 10px;
    }
    .src-blog-hero p {
        font-size: 0.95rem !important;
    }
    .src-blog-toolbar {
        padding: 16px 14px;
        margin-bottom: 24px;
        border-radius: 14px;
    }
    .src-filter-pills {
        gap: 6px;
    }
    .src-filter-btn {
        padding: 6px 12px;
        font-size: 12px;
    }
    .src-search-box input {
        font-size: 13px;
        padding: 9px 36px 9px 38px;
    }
    .src-blog-card > .src-card-img {
        height: 190px;
    }
    .src-blog-card > .src-card-content {
        padding: 16px 16px 14px;
    }
    .src-card-content .src-card-title {
        font-size: 15.5px;
        line-height: 1.42;
    }
    .src-card-content .src-card-excerpt {
        font-size: 13px;
        line-height: 1.6;
    }
    .src-blog-card > .src-card-footer {
        padding: 12px 16px;
    }

    /* Swipeable Horizontal Cards Track on Small Screens (No more endless vertical scroll) */
    #srcBlogGrid {
        display: flex !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        scroll-snap-type: x mandatory !important;
        -webkit-overflow-scrolling: touch !important;
        gap: 16px !important;
        padding: 4px 6px 20px !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        scrollbar-width: thin;
        scrollbar-color: var(--src-blue-primary, #1a4fa0) #e2e8f0;
    }
    #srcBlogGrid::-webkit-scrollbar {
        height: 6px;
    }
    #srcBlogGrid::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    #srcBlogGrid::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    #srcBlogGrid::-webkit-scrollbar-thumb:hover {
        background: var(--src-blue-primary, #1a4fa0);
    }
    .src-blog-col {
        flex: 0 0 85% !important;
        max-width: 85% !important;
        width: 85% !important;
        scroll-snap-align: start !important;
        margin-bottom: 0 !important;
    }
    .src-blog-card {
        height: 100% !important;
    }

    .src-blog-cta-band {
        padding: 28px 18px;
        border-radius: 16px;
        text-align: center;
    }
    .src-blog-cta-band .src-cta-tag {
        margin: 0 auto 12px;
    }
    .src-blog-cta-desc {
        font-size: 14px;
    }
    .src-blog-cta-band .btn {
        width: 100% !important;
        justify-content: center;
    }
}
@media (max-width: 575px) {
    .src-blog-card > .src-card-img { height: 180px; }
    .src-blog-col {
        flex: 0 0 88% !important;
        max-width: 88% !important;
        width: 88% !important;
    }
}
</style>

{{-- Hero Section --}}
<section class="src-blog-hero">
    <div class="src-blog-hero-bg" aria-hidden="true">
        <img src="{{ asset('assets/images/backgrounds/1.jpg') }}" alt="S R Chemicals Panoli GIDC Facility" loading="eager">
    </div>
    <div class="container-fluid px-lg-5 position-relative" style="z-index: 2;">
        <div class="src-breadcrumb">
            <a href="{{ route('home') }}"><i class="bi bi-house-door-fill me-1"></i> Home</a>
            <i class="bi bi-chevron-right small text-white-50"></i>
            <span class="active">Blog</span>
        </div>
        <div class="row align-items-center justify-content-between g-4">
            <div class="col-lg-8">
                <span class="badge bg-primary text-white text-uppercase px-3 py-1 fw-bold small mb-2">
                    <i class="bi bi-patch-check-fill me-1"></i> ISO 9001:2008 Certified Manufacturer &amp; Exporter
                </span>
                <h1 class="src-page-title">Our Blog</h1>
                <p class="text-white-50 fs-5 mt-2 mb-0" style="max-width: 720px;">
                    Technical insights, formulation guides, and global phosphate chemical procurement intelligence from our chemical engineering team in Panoli GIDC, Bharuch.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-inline-flex flex-column align-items-lg-end p-3 rounded-4" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);">
                    <span class="small text-warning fw-bold text-uppercase"><i class="bi bi-book-half"></i> Knowledge Hub</span>
                    <span class="fw-bold text-white fs-5">{{ isset($posts) ? $posts->count() : 20 }} In-Depth Technical Articles</span>
                    <span class="small text-white-50">Quality Specs • Applications • Global Trade</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Blog Grid & Filter Section --}}
<section class="src-blog-section">
    <div class="container-fluid px-lg-5">

        {{-- Interactive Filter & Search Toolbar --}}
        <div class="src-blog-toolbar">
            <div class="row align-items-center g-3">
                <div class="col-xl-8 col-lg-7">
                    <div class="src-filter-pills" role="tablist">
                        <button type="button" class="src-filter-btn active" data-filter="all">All Articles ({{ isset($posts) ? $posts->count() : 20 }})</button>
                        <button type="button" class="src-filter-btn" data-filter="export"><i class="bi bi-globe2 me-1"></i> Global Sourcing &amp; Export</button>
                        <button type="button" class="src-filter-btn" data-filter="water"><i class="bi bi-droplet-half me-1"></i> Water &amp; Boiler Treatment</button>
                        <button type="button" class="src-filter-btn" data-filter="technical"><i class="bi bi-shield-check me-1"></i> Technical &amp; Quality Guides</button>
                        <button type="button" class="src-filter-btn" data-filter="potassium"><i class="bi bi-radioactive me-1"></i> Potassium Phosphates</button>
                        <button type="button" class="src-filter-btn" data-filter="sodium"><i class="bi bi-hexagon-fill me-1"></i> Sodium Phosphates</button>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="src-search-box">
                        <i class="bi bi-search src-search-icon"></i>
                        <input type="text" id="srcBlogSearch" placeholder="Search by chemical, grade, or application..." aria-label="Search blog articles">
                        <button type="button" id="srcSearchClear" class="src-search-clear" aria-label="Clear search">&times;</button>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top border-light-subtle small text-muted">
                <div>
                    Showing <strong id="srcVisibleCount" class="text-primary">{{ isset($posts) ? $posts->count() : 20 }}</strong> of {{ isset($posts) ? $posts->count() : 20 }} chemical articles
                </div>
                <div class="d-none d-md-block">
                    <i class="bi bi-geo-alt-fill text-warning me-1"></i> Manufactured &amp; Tested at Panoli GIDC, Gujarat
                </div>
            </div>
        </div>

        {{-- No Results Message --}}
        <div id="srcNoResults" class="src-no-results">
            <i class="bi bi-search"></i>
            <div class="h5 fw-bold text-dark mb-1">No matching articles found</div>
            <p class="text-muted small mb-3">Try searching for other terms like "SHMP", "DKP", "Food Grade", "Boiler", or "Thailand".</p>
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="resetBlogFilters()">Reset Filters</button>
        </div>

        {{-- Blog Cards Grid (All 20 Cards Retained with Exact Original H3 Sequence for SEO) --}}
        <div class="row" id="srcBlogGrid">

            @if(isset($posts) && $posts->isNotEmpty())
                @foreach($posts as $post)
                @php
                    $cardTitle = $post->card_title ?: $post->title;
                    $cardBadge = $post->card_badge ?: ($post->category ?: 'Insight');
                    $haystack = strtolower($cardTitle . ' ' . $cardBadge . ' ' . $post->excerpt);
                    $cats = ['all'];
                    if (preg_match('/thailand|vietnam|sourcing|procurement|exporter|panoli/', $haystack)) $cats[] = 'export';
                    if (preg_match('/water|boiler|shmp|scale/', $haystack)) $cats[] = 'water';
                    if (preg_match('/potassium|dkp|tkpp|mkp/', $haystack)) $cats[] = 'potassium';
                    if (preg_match('/sodium|msp|dsp|tsp|shmp|sapp/', $haystack)) $cats[] = 'sodium';
                    if (preg_match('/caking|metal|food grade|pharma|analytical|guide/', $haystack)) $cats[] = 'technical';
                    $dataCats = implode(' ', array_unique($cats));
                    $dataKeywords = strtolower($cardTitle . ' ' . $cardBadge . ' ' . $post->excerpt);
                @endphp
                <div class="col-12 col-md-6 col-lg-4 src-blog-col" data-categories="{{ $dataCats }}" data-keywords="{{ $dataKeywords }}">
                    <a href="{{ url('/blog/' . $post->slug) }}">
                        <div class="src-blog-card">
                            <div class="src-card-img">
                                @if($cardBadge)
                                    <span class="src-img-badge">{{ $cardBadge }}</span>
                                @endif
                                <img src="{{ $post->featured_image_url }}"
                                     alt="{{ $post->image_alt ?: $cardTitle }}"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/images/blog/inorganic-chemicals-manufacturer.png') }}'">
                            </div>
                            <div class="src-card-content">
                                <div class="src-card-meta-row">
                                    <span class="src-badge">{{ $cardBadge }}</span>
                                    <span class="src-read-time"><i class="bi bi-clock-history"></i> {{ $post->read_time ?: '5 min read' }}</span>
                                </div>
                                <h3 class="src-card-title">{{ $cardTitle }}</h3>
                                <p class="src-card-excerpt">{{ $post->excerpt }}</p>
                            </div>
                            <div class="src-card-footer">
                                <span class="src-date"><i class="bi bi-calendar3"></i> {{ $post->published_date ? $post->published_date->format('F j, Y') : now()->format('F j, Y') }}</span>
                                <span class="src-readmore">Read More <i class="bi bi-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            @endif

        </div>{{-- /#srcBlogGrid --}}

        <!-- Mobile Bottom Navigation Controls -->
        <div class="d-flex d-md-none justify-content-center align-items-center gap-3 mt-3 mb-4">
            <button class="src-slider-btn src-blog-prev" type="button" aria-label="Previous Article"><i class="bi bi-chevron-left"></i></button>
            <span class="small text-muted fw-semibold"><i class="bi bi-arrow-left-right text-primary me-1"></i> Swipe to Browse Articles</span>
            <button class="src-slider-btn src-blog-next" type="button" aria-label="Next Article"><i class="bi bi-chevron-right"></i></button>
        </div>

        {{-- Technical Inquiry & Sourcing CTA Band (Preserving Heading SEO: using div/span instead of h1-h6) --}}
        <div class="src-blog-cta-band">
            <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
                <div class="col-lg-8">
                    <span class="src-cta-tag"><i class="bi bi-patch-check-fill"></i> Factory-Direct Synthesis • GIDC Panoli</span>
                    <div class="src-cta-title">Require Technical Data Sheets (TDS) or Bulk Export Pricing?</div>
                    <p class="src-cta-desc mb-lg-0">
                        Our Panoli GIDC chemical engineering laboratory provides complete Certificate of Analysis (COA), custom mesh sizing, anti-caking packaging, and competitive FOB/CIF export pricing for ports across Asia, Europe, and the Middle East.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-column flex-sm-row flex-lg-column gap-2 justify-content-lg-end">
                        <a href="{{ route('contact_us') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-white shadow-sm">
                            <i class="bi bi-envelope-fill me-1"></i> Request Bulk Quote
                        </a>
                        <a href="tel:+919913645555" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold">
                            <i class="bi bi-telephone-fill me-1"></i> +91 9913645555
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterBtns = document.querySelectorAll('.src-filter-btn');
    const searchInput = document.getElementById('srcBlogSearch');
    const searchClear = document.getElementById('srcSearchClear');
    const blogCards = document.querySelectorAll('.src-blog-col');
    const visibleCountEl = document.getElementById('srcVisibleCount');
    const noResultsEl = document.getElementById('srcNoResults');

    let currentFilter = 'all';
    let searchQuery = '';
    const blogGrid = document.getElementById('srcBlogGrid');

    function filterCards() {
        let visibleCount = 0;
        const query = searchQuery.trim().toLowerCase();

        blogCards.forEach(card => {
            const categories = card.getAttribute('data-categories') || '';
            const keywords = card.getAttribute('data-keywords') || '';

            const matchesCategory = (currentFilter === 'all') || categories.split(' ').includes(currentFilter);
            const matchesSearch = !query || keywords.includes(query);

            if (matchesCategory && matchesSearch) {
                card.classList.remove('src-hidden');
                visibleCount++;
            } else {
                card.classList.add('src-hidden');
            }
        });

        if (visibleCountEl) visibleCountEl.textContent = visibleCount;
        if (noResultsEl) {
            noResultsEl.style.display = (visibleCount === 0) ? 'block' : 'none';
        }
        if (blogGrid) {
            blogGrid.scrollTo({ left: 0, behavior: 'smooth' });
        }
    }

    // Mobile Horizontal Swipe & Prev/Next Scroll Buttons
    document.querySelectorAll('.src-blog-prev').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            if (blogGrid) {
                blogGrid.scrollBy({ left: -(blogGrid.clientWidth * 0.88), behavior: 'smooth' });
            }
        });
    });
    document.querySelectorAll('.src-blog-next').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            if (blogGrid) {
                blogGrid.scrollBy({ left: (blogGrid.clientWidth * 0.88), behavior: 'smooth' });
            }
        });
    });

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter') || 'all';
            filterCards();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            searchQuery = this.value;
            if (searchClear) {
                searchClear.style.display = searchQuery ? 'block' : 'none';
            }
            filterCards();
        });
    }

    if (searchClear) {
        searchClear.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            searchQuery = '';
            this.style.display = 'none';
            filterCards();
            if (searchInput) searchInput.focus();
        });
    }

    window.resetBlogFilters = function () {
        if (searchInput) searchInput.value = '';
        searchQuery = '';
        if (searchClear) searchClear.style.display = 'none';
        currentFilter = 'all';
        filterBtns.forEach(b => {
            b.classList.toggle('active', b.getAttribute('data-filter') === 'all');
        });
        filterCards();
    };
});
</script>
@endpush

@endsection
