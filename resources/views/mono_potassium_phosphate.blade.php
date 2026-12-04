@extends('layouts.app')

@section('seo')
<title>Mono-Potassium Phosphate (MKP) Manufacturer | SR Chems</title>
    <meta name="description" content="Water-soluble Mono-Potassium Phosphate optimized for agricultural fertigation and advanced food processing applications. Get a technical data sheet.">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Mono-Potassium Phosphate (MKP) Manufacturer | SR Chems">
    <meta property="og:description" content="Water-soluble Mono-Potassium Phosphate optimized for agricultural fertigation and advanced food processing applications. Get a technical data sheet.">
    <meta property="og:url" content="https://www.srchems.com/mono-potassium-phosphate">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://www.srchems.com/assets/images/logo/logo.1.jpg">
@endsection

@section('content')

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
            <i class="bi bi-chevron-right small text-white-50"></i>
            <a href="{{ route('potassium_phosphate') }}">Potassium Phosphate</a>
            <i class="bi bi-chevron-right small text-white-50"></i>
            <span class="active">Mono Potassium Phosphate</span>
        </div>
        <div class="row align-items-center justify-content-between g-4">
            <div class="col-lg-8">
                <div class="src-hero-tag mb-3">
                    <i class="bi bi-shield-check"></i> Pure &amp; Technical Grade Fertilizer &amp; Buffer • KH2PO4 • CAS 7778-77-0
                </div>
                <h1 class="src-page-title">Mono Potassium Phosphate</h1>
                <p class="text-white-50 mt-3 mb-0 fs-5" style="max-width: 720px;">
                    Manufacturer and bulk exporter of high-purity Mono Potassium Phosphate Anhydrous (Technical &amp; Pure grades) for industrial processing, pharmaceutical buffers, and specialty manufacturing.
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
                    <h3 class="src-section-title">Mono Potassium Phosphate</h3>
                </div>
                <div class="src-product-img-card">
                    <span class="src-prod-pill">Technical &amp; Pure Grade • Panoli GIDC</span>
                    <img src="{{ asset('assets/images/product/tetra_sodium_pyro_phoshpate.png') }}" alt="about" loading="lazy">
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="src-quick-details-card">
                    <h5 class="pricing-title">Product Details:</h5>
                    <ul class="pricing-list">
                        <li><span>Chemical Name</span><span>Mono Potassium Phosphate Anhydrous</span></li>
                        <li><span>Other Names</span><span>Potassium Dihydrogen Phosphate, Potassium phosphate Monobasic, Mono potassium Orthophosphate</span></li>
                        <li><span>Grade</span><span>Technical &amp; Pure</span></li>
                        <li><span>Chemical Formula</span><span>KH<sub>2</sub>PO<sub>4</sub></span></li>
                        <li><span>Molecular Weight</span><span>136 g/ Mol</span></li>
                        <li><span>CAS No</span><span>7778-77-0</span></li>
                        <li><span>Appearance</span><span>White Powder</span></li>
                        <li><span>pH of 2% Sol.</span><span>4.00 - 5.00</span></li>
                        <li><span>Phosphate (as P<sub>2</sub>O<sub>5</sub>)</span><span>50.00% Min. (Tech) / 51.00% Min. (Pure)</span></li>
                        <li><span>Assay (on dry basis)</span><span>98.00% Min. (Tech) / 99.00% Min. (Pure)</span></li>
                        <li><span>Packaging</span><span>25 Kgs HDPE Bags</span></li>
                        <li><span>Storage Condition</span><span>Cool, dry place; tightly closed packaging; protect from moisture &amp; direct sunlight</span></li>
                    </ul>
                    <a href="{{ route('contact_us') }}" class="btn-quick-inquire">
                        <i class="bi bi-envelope-fill"></i>
                        <span>Send Inquiry</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- ========================
            Tabbed Technical Specifications & Data Tables
        =========================== -->
        <div class="src-tabs-container mt-5">
            <!-- Tab Navigation Header -->
            <ul class="nav nav-tabs src-spec-nav-tabs" id="mono-potassium-phosphateSpecsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-mono-potassium-phosphate-spec-0-btn" data-bs-toggle="tab" data-bs-target="#tab-mono-potassium-phosphate-spec-0" type="button" role="tab" aria-controls="tab-mono-potassium-phosphate-spec-0" aria-selected="true">
                        <i class="bi bi-card-checklist"></i> Technical Grade Specification
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-mono-potassium-phosphate-spec-1-btn" data-bs-toggle="tab" data-bs-target="#tab-mono-potassium-phosphate-spec-1" type="button" role="tab" aria-controls="tab-mono-potassium-phosphate-spec-1" aria-selected="false">
                        <i class="bi bi-patch-check-fill"></i> Pure Grade Specification
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-mono-potassium-phosphate-spec-2-btn" data-bs-toggle="tab" data-bs-target="#tab-mono-potassium-phosphate-spec-2" type="button" role="tab" aria-controls="tab-mono-potassium-phosphate-spec-2" aria-selected="false">
                        <i class="bi bi-tag-fill"></i> Specification
                    </button>
                </li>
            </ul>

            <!-- Tab Content Panes (Exact H6 heading order preserved for SEO) -->
            <div class="tab-content src-spec-tab-content" id="mono-potassium-phosphateSpecsTabsContent">
                <div class="tab-pane fade show active src-spec-block-tab" id="tab-mono-potassium-phosphate-spec-0" role="tabpanel" aria-labelledby="tab-mono-potassium-phosphate-spec-0-btn">
                    <div class="heading-title">Technical Grade Specification</div>
                    <div class="table-responsive mb-4">
                        <table>
                            <tr><td><strong>Product Name</strong></td><td>Mono Potassium Phosphate Anhydrous</td><td><strong>Other Names</strong></td><td>Potassium Dihydrogen Phosphate, Potassium phosphate Monobasic, Mono potassium Orthophosphate</td></tr>
                            <tr><td><strong>Grade</strong></td><td>Technical</td><td><strong>Chemical Formula</strong></td><td>KH<sub>2</sub>PO<sub>4</sub></td></tr>
                            <tr><td><strong>Molecular Weight</strong></td><td>136 g/ Mol</td><td><strong>Packaging</strong></td><td>25 Kgs HDPE Bags</td></tr>
                        </table>
                    </div>
                    <div class="table-responsive mb-3">
                        <table>
                            <thead>
                                <tr><th>Sr. No.</th><th>Parameters</th><th>Specifications</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>1.</td><td>Appearance</td><td>White Powder</td></tr>
                                <tr><td>2.</td><td>pH of 2% Sol.</td><td>4.00 - 5.00</td></tr>
                                <tr><td>3.</td><td>Phosphate (as P<sub>2</sub>O<sub>5</sub>) on dry basis</td><td>50.00% Min.</td></tr>
                                <tr><td>4.</td><td>Loss on Drying 105°C for 4Hrs.</td><td>0.50 % Max.</td></tr>
                                <tr><td>5.</td><td>Chloride (as Cl)</td><td>0.06 % Max.</td></tr>
                                <tr><td>6.</td><td>Clarity of 10% sol.</td><td>Clear and Colorless</td></tr>
                                <tr><td>7.</td><td>Iron as Fe</td><td>0.001% Max.</td></tr>
                                <tr><td>8.</td><td>Sulphate as (SO<sub>4</sub>)</td><td>0.005% Max.</td></tr>
                                <tr><td>9.</td><td>Assay (on dry basis)</td><td>98.00 % Min.</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 bg-light border rounded-3 small text-secondary">
                        <strong>Storage Condition:</strong> Store Mono Potassium Phosphate Anhydrous in its original, tightly closed packaging in a cool, dry place. Protect from moisture and direct sunlight. Reseal opened bags promptly after use to minimise moisture absorption and caking.
                    </div>
                </div>
                <div class="tab-pane fade src-spec-block-tab" id="tab-mono-potassium-phosphate-spec-1" role="tabpanel" aria-labelledby="tab-mono-potassium-phosphate-spec-1-btn">
                    <div class="heading-title">Pure Grade Specification</div>
                    <div class="table-responsive mb-4">
                        <table>
                            <tr><td><strong>Product Name</strong></td><td>Mono Potassium Phosphate Anhydrous</td><td><strong>Other Names</strong></td><td>Potassium Dihydrogen Phosphate, Potassium phosphate Monobasic, Mono potassium Orthophosphate</td></tr>
                            <tr><td><strong>Grade</strong></td><td>Pure</td><td><strong>Chemical Formula</strong></td><td>KH<sub>2</sub>PO<sub>4</sub></td></tr>
                            <tr><td><strong>Molecular Weight</strong></td><td>136 g/ Mol</td><td><strong>Packaging</strong></td><td>25 Kgs HDPE Bags</td></tr>
                        </table>
                    </div>
                    <div class="table-responsive mb-3">
                        <table>
                            <thead>
                                <tr><th>Sr. No.</th><th>Parameters</th><th>Specifications</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>1.</td><td>Appearance</td><td>White Powder</td></tr>
                                <tr><td>2.</td><td>pH of 2% Sol.</td><td>4.00 - 5.00</td></tr>
                                <tr><td>3.</td><td>Phosphate (as P<sub>2</sub>O<sub>5</sub>) on dry basis</td><td>51.00% Min.</td></tr>
                                <tr><td>4.</td><td>Loss on Drying 105°C for 4Hrs.</td><td>0.50 % Max.</td></tr>
                                <tr><td>5.</td><td>Chloride (as Cl)</td><td>0.01 % Max.</td></tr>
                                <tr><td>6.</td><td>Clarity of 10% sol.</td><td>Clear and Colorless</td></tr>
                                <tr><td>7.</td><td>Iron as Fe</td><td>0.001% Max.</td></tr>
                                <tr><td>8.</td><td>Heavy Metals (as Pb)</td><td>0.001% Max.</td></tr>
                                <tr><td>9.</td><td>Arsenic (as As)</td><td>0.0003% Max.</td></tr>
                                <tr><td>10.</td><td>Fluoride (as F)</td><td>0.001% Max.</td></tr>
                                <tr><td>11.</td><td>Sulphate as (SO<sub>4</sub>)</td><td>0.002% Max.</td></tr>
                                <tr><td>12.</td><td>Assay (on dry basis)</td><td>99.00 % Min.</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 bg-light border rounded-3 small text-secondary">
                        <strong>Storage Condition:</strong> Store Mono Potassium Phosphate Anhydrous in its original, tightly closed packaging in a cool, dry place. Protect from moisture and direct sunlight. Reseal opened bags promptly after use to minimise moisture absorption and caking.
                    </div>
                </div>
                <div class="tab-pane fade src-spec-block-tab" id="tab-mono-potassium-phosphate-spec-2" role="tabpanel" aria-labelledby="tab-mono-potassium-phosphate-spec-2-btn">
                    <h6 class="heading-title">Specification</h6>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr><th>Grade</th><th>Appearance</th><th>pH of 2% Sol.</th><th>Phosphate (as P<sub>2</sub>O<sub>5</sub>)</th><th>Loss on Drying</th><th>Assay (on dry basis)</th><th>Packaging</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>Technical Grade</td><td>White Powder</td><td>4.00 - 5.00</td><td>50.00% Min.</td><td>0.50 % Max.</td><td>98.00 % Min.</td><td>25 Kgs HDPE Bags</td></tr>
                                <tr><td>Pure Grade</td><td>White Powder</td><td>4.00 - 5.00</td><td>51.00% Min.</td><td>0.50 % Max.</td><td>99.00 % Min.</td><td>25 Kgs HDPE Bags</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
