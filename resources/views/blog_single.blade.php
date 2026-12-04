@extends('layouts.app')

@section('seo')
<title>{{ $post->meta_title ?: ($post->title . ' | S R Chemicals') }}</title>
<meta name="description" content="{{ $post->meta_description ?: Str::limit(strip_tags($post->excerpt ?: $post->content), 160) }}">
@if(!empty($post->meta_keywords))
<meta name="keywords" content="{{ $post->meta_keywords }}">
@endif
<meta name="robots" content="index, follow">
<meta property="og:title" content="{{ $post->og_title ?: ($post->meta_title ?: $post->title) }}">
<meta property="og:description" content="{{ $post->og_description ?: ($post->meta_description ?: $post->excerpt) }}">
<meta property="og:url" content="{{ $post->og_url ?: ($post->canonical_url ?: url('/blog/' . $post->slug)) }}">
<meta property="og:type" content="article">
@php
    $ogImg = $post->featured_image_url;
    if (!empty($post->og_image)) {
        $ogImg = \Illuminate\Support\Str::startsWith($post->og_image, ['http://', 'https://']) ? $post->og_image : asset($post->og_image);
    }
@endphp
<meta property="og:image" content="{{ $ogImg }}">

@if(!empty($post->schema_markup))
{!! $post->schema_markup !!}
@elseif(!$post->is_migrated)
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": {!! json_encode($post->title) !!},
  "image": {!! json_encode($post->featured_image_url) !!},
  "author": {
    "@type": "Organization",
    "name": {!! json_encode($post->author ?: 'S R Chemicals') !!}
  },
  "publisher": {
    "@type": "Organization",
    "name": "S R Chemicals",
    "logo": {
      "@type": "ImageObject",
      "url": "https://srchems.com/assets/images/logo/logo.1.jpg"
    }
  },
  "datePublished": "{{ $post->published_date ? $post->published_date->toDateString() : now()->toDateString() }}",
  "description": {!! json_encode($post->meta_description ?: $post->excerpt) !!}
}
</script>
@endif
@endsection

@section('content')
@include('partials.blog_styles')

@php
    $heroBgUrl = $post->hero_bg_image_url;
@endphp

{{-- Page Title / Hero --}}
<section class="page-title-layout2 page-title-light text-center pb-0 bg-overlay bg-parallax">
    <div class="bg-img">
        <img src="{{ $heroBgUrl }}" alt="{{ $post->image_alt ?: $post->title }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/blog/single/1.jpg') }}'">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-10 offset-xl-1">
                <h1 class="pagetitle-heading mt-50">{{ $post->title }}</h1>
            </div>
        </div>
    </div>
    <div class="breadcrumb-area">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="icon-home"></i> <span>Home</span></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog') }}">Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $post->breadcrumb_label ?: Str::limit($post->title, 40) }}</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

{{-- Main Blog Article --}}
<section class="blog-single pt-80 pb-80">
    <div class="container">
        <div class="row">

            {{-- Main Content Column --}}
            <div class="col-lg-8">

                <div class="bl-hero-img">
                    <img src="{{ $post->featured_image_url }}"
                         alt="{{ $post->image_alt ?: $post->title }}"
                         onerror="this.onerror=null;this.src='{{ asset('assets/images/blog/inorganic-chemicals-manufacturer.png') }}'">
                </div>

                <div class="bl-meta">
                    @if($post->published_date)
                        <span><i class="icon-calendar"></i> {{ $post->published_date->format('F j, Y') }}</span>
                    @endif
                    <span><i class="icon-user"></i> {{ $post->author ?: 'S R Chemicals' }}</span>
                    @if($post->category)
                        <span class="bl-badge">{{ $post->category }}</span>
                    @endif
                </div>

                @if($post->is_migrated)
                    {!! \App\Models\Post::localizeHtmlAssets($post->content) !!}
                @else
                    @if(!empty($post->excerpt))
                        <div class="bl-excerpt mb-30 p-3 bg-light border-start border-4 border-primary rounded">
                            <p class="bl-p mb-0 fst-italic fw-500">{{ $post->excerpt }}</p>
                        </div>
                    @endif

                    <div class="bl-content-body">
                        {!! \App\Models\Post::localizeHtmlAssets($post->content) !!}
                    </div>

                    <hr class="bl-hr my-40">

                    {{-- USP Cards --}}
                    <div class="row mb-30">
                        <div class="col-md-6 mb-20">
                            <div class="bl-usp-card">
                                <div class="bl-usp-icon">🏢</div>
                                <h4 class="bl-usp-title">Direct Panoli GIDC Manufacturer</h4>
                                <p class="bl-usp-p">25+ years in continuous synthesis of sodium, potassium, and ammonium phosphate compounds.</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-20">
                            <div class="bl-usp-card">
                                <div class="bl-usp-icon">🔬</div>
                                <h4 class="bl-usp-title">Strict Batch-Level QC Testing</h4>
                                <p class="bl-usp-p">Full in-house laboratory testing ensuring tight compliance with international industry benchmarks.</p>
                            </div>
                        </div>
                    </div>

                    {{-- CTA --}}
                    <div class="bl-cta">
                        <h3 class="bl-cta-title">Request a Certificate of Analysis (COA) or Bulk Quote</h3>
                        <p class="bl-cta-p">Partner with S R Chemicals for consistent quality, moisture-proof export packaging, and competitive factory-direct pricing.</p>
                        <div class="bl-cta-contact">
                            <div>📩 Email: <a href="mailto:info@srchems.com" class="bl-cta-link">info@srchems.com</a></div>
                            <div>📱 Sales Line: <a href="tel:+919913645555" class="bl-cta-link">+91 9913645555</a></div>
                        </div>
                        <a href="{{ route('contact_us') }}" class="bl-cta-btn">Request a Quote <i class="icon-arrow-right"></i></a>
                    </div>
                @endif

            </div><!-- /.col-lg-8 -->

            {{-- Sidebar Column --}}
            <div class="col-lg-4">
                @if(!empty($post->sidebar_html))
                    {!! \App\Models\Post::localizeHtmlAssets($post->sidebar_html) !!}
                @else
                    <div class="bl-sidebar-contact mb-30">
                        <div class="bl-sc-header">Quick Contact</div>
                        <div class="bl-sc-body">
                            <div class="bl-sc-row"><i class="icon-email bl-sc-icon"></i><a href="mailto:info@srchems.com" class="bl-sc-text">info@srchems.com</a></div>
                            <div class="bl-sc-row"><i class="icon-phone bl-sc-icon"></i><a href="tel:+919913645555" class="bl-sc-text">+91 9913645555</a></div>
                            <a href="{{ route('contact_us') }}" class="bl-sc-btn">Contact Us</a>
                        </div>
                    </div>

                    <div class="bl-sidebar-card mb-30">
                        <div class="bl-sidebar-card-title">Phosphate Products</div>
                        <ul class="bl-sidebar-list">
                            <li><a href="{{ route('sodium_phosphate') }}" class="bl-sidebar-link">Sodium Phosphate Series <i class="icon-arrow-right"></i></a></li>
                            <li><a href="{{ route('potassium_phosphate') }}" class="bl-sidebar-link">Potassium Phosphate Series <i class="icon-arrow-right"></i></a></li>
                            <li><a href="{{ route('ammonium_phosphate') }}" class="bl-sidebar-link">Ammonium Phosphate Series <i class="icon-arrow-right"></i></a></li>
                            <li><a href="{{ route('di_potassium_phosphate') }}" class="bl-sidebar-link">Di Potassium Phosphate (DKP) <i class="icon-arrow-right"></i></a></li>
                            <li><a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-sidebar-link">Sodium Hexameta Phosphate (SHMP) <i class="icon-arrow-right"></i></a></li>
                            <li><a href="{{ route('our_products') }}" class="bl-sidebar-link bl-sidebar-link-primary">View All Products <i class="icon-arrow-right"></i></a></li>
                        </ul>
                    </div>

                    @php
                        $recentPosts = \App\Models\Post::published()
                            ->where('id', '!=', $post->id)
                            ->orderBy('published_date', 'desc')
                            ->limit(6)
                            ->get();
                    @endphp
                    @if($recentPosts->isNotEmpty())
                        <div class="bl-sidebar-card">
                            <div class="bl-sidebar-card-title">More Blog Posts</div>
                            <ul class="bl-sidebar-blog-list">
                                @foreach($recentPosts as $rp)
                                    <li><a href="{{ url('/blog/' . $rp->slug) }}">{{ $rp->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif
            </div><!-- /.col-lg-4 -->

        </div>
    </div>
</section>

@if($post->is_migrated)
    @if(!empty($post->related_html))
        {!! \App\Models\Post::localizeHtmlAssets($post->related_html) !!}
    @endif
@else
    <section class="bl-related-section">
        <div class="container">
            <div class="text-center mb-40">
                <h2 class="bl-related-title">Explore Related Products</h2>
                <p class="bl-related-sub">Browse our high-purity inorganic phosphate salts manufactured at GIDC Panoli, Gujarat.</p>
            </div>
            <div class="row text-center">
                <div class="col-6 col-md-4 col-lg-3 mb-20"><a href="{{ route('di_potassium_phosphate') }}" class="bl-product-tile"><span class="bl-pt-icon">🧪</span>Di Potassium Phosphate</a></div>
                <div class="col-6 col-md-4 col-lg-3 mb-20"><a href="{{ route('tetra_potassium_pyro_phosphate') }}" class="bl-product-tile"><span class="bl-pt-icon">⚗️</span>Tetra Potassium Pyro</a></div>
                <div class="col-6 col-md-4 col-lg-3 mb-20"><a href="{{ route('sodium_hexameta_phosphate') }}" class="bl-product-tile"><span class="bl-pt-icon">🧪</span>Sodium Hexameta Phosphate</a></div>
                <div class="col-6 col-md-4 col-lg-3 mb-20"><a href="{{ route('ammonium_phosphate') }}" class="bl-product-tile"><span class="bl-pt-icon">⚗️</span>Ammonium Phosphate</a></div>
            </div>
        </div>
    </section>
@endif

@endsection
