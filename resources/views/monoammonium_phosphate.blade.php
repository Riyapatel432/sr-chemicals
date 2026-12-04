@extends('layouts.app')

@section('seo')
<title>Monoammonium Phosphate (MAP) Supplier | SR Chems</title>
    <meta name="description" content="Premium Monoammonium Phosphate manufactured to global industry standards. Perfect for agricultural fertilizers and dry chemical fire extinguishers. Buy in bulk.">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Monoammonium Phosphate (MAP) Supplier | SR Chems">
    <meta property="og:description" content="Premium Monoammonium Phosphate manufactured to global industry standards. Perfect for agricultural fertilizers and dry chemical fire extinguishers. Buy in bulk.">
    <meta property="og:url" content="https://www.srchems.com/monoammonium-phosphate">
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
            <a href="{{ route('ammonium_phosphate') }}">Ammonium Phosphate</a>
            <i class="bi bi-chevron-right small text-white-50"></i>
            <span class="active">Mono ammonium Phosphate</span>
        </div>
        <div class="row align-items-center justify-content-between g-4">
            <div class="col-lg-8">
                <div class="src-hero-tag mb-3">
                    <i class="bi bi-shield-check"></i> Agricultural & Flame Retardant • (NH4)H2PO4 • CAS 7722-76-1
                </div>
                <h1 class="src-page-title">Mono ammonium Phosphate</h1>
                <p class="text-white-50 mt-3 mb-0 fs-5" style="max-width: 720px;">
                    Manufacturer and bulk exporter of high-purity Mono ammonium Phosphate for industrial processing, pharmaceutical buffers, and specialty manufacturing.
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
                    <h3 class="src-section-title">Mono ammonium Phosphate</h3>
                </div>
                <div class="src-product-img-card">
                    <span class="src-prod-pill">Technical &amp; Pure Grade • Panoli GIDC</span>
                    <img src="{{ asset('assets/images/product/mono_ammonium_phosphate.png') }}" alt="about" loading="lazy">
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="src-quick-details-card">
                    <h5 class="pricing-title">Product Details:</h5>
                    <ul class="pricing-list">
                        <li><span>Other Names</span><span>Ammonium Dihydrogen Phosphate, Ammonium phosphate Monobasic, Mono Ammonium Orthophosphate</span></li>
                        <li><span>Grade</span><span>Technical &amp; Pure</span></li>
                        <li><span>Chemical Formula</span><span>NH<sub>4</sub>H<sub>2</sub>PO<sub>4</sub></span></li>
                        <li><span>Molecular Weight</span><span>115 g/ Mol</span></li>
                        <li><span>CAS No</span><span>7722-76-1</span></li>
                        <li><span>Appearance</span><span>White Crystals</span></li>
                        <li><span>pH (5% w/v Aq. Sol.)</span><span>4.0 - 4.8</span></li>
                        <li><span>Phosphate (as P<sub>2</sub>O<sub>5</sub>)</span><span>60.00% Min. (Tech) / 61.00% Min. (Pure)</span></li>
                        <li><span>Total Nitrogen as N</span><span>12.0% Min.</span></li>
                        <li><span>Assay (Dry Basis)</span><span>98.00% Min. (Tech) / 99.00% Min. (Pure)</span></li>
                        <li><span>Packaging</span><span>25, 50 Kgs HDPE Bags</span></li>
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
            <ul class="nav nav-tabs src-spec-nav-tabs" id="monoammonium-phosphateSpecsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-monoammonium-phosphate-spec-0-btn" data-bs-toggle="tab" data-bs-target="#tab-monoammonium-phosphate-spec-0" type="button" role="tab" aria-controls="tab-monoammonium-phosphate-spec-0" aria-selected="true">
                        <i class="bi bi-tag-fill"></i> Price And Quantity
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-monoammonium-phosphate-spec-1-btn" data-bs-toggle="tab" data-bs-target="#tab-monoammonium-phosphate-spec-1" type="button" role="tab" aria-controls="tab-monoammonium-phosphate-spec-1" aria-selected="false">
                        <i class="bi bi-patch-check-fill"></i> Pure Grade Specification
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-monoammonium-phosphate-spec-2-btn" data-bs-toggle="tab" data-bs-target="#tab-monoammonium-phosphate-spec-2" type="button" role="tab" aria-controls="tab-monoammonium-phosphate-spec-2" aria-selected="false">
                        <i class="bi bi-card-checklist"></i> Technical Grade Specification
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-monoammonium-phosphate-spec-3-btn" data-bs-toggle="tab" data-bs-target="#tab-monoammonium-phosphate-spec-3" type="button" role="tab" aria-controls="tab-monoammonium-phosphate-spec-3" aria-selected="false">
                        <i class="bi bi-truck"></i> Trade Information
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-monoammonium-phosphate-spec-4-btn" data-bs-toggle="tab" data-bs-target="#tab-monoammonium-phosphate-spec-4" type="button" role="tab" aria-controls="tab-monoammonium-phosphate-spec-4" aria-selected="false">
                        <i class="bi bi-file-text"></i> Product Description
                    </button>
                </li>
            </ul>

            <!-- Tab Content Panes -->
            <div class="tab-content src-spec-tab-content" id="monoammonium-phosphateSpecsTabsContent">
                <div class="tab-pane fade show active src-spec-block-tab" id="tab-monoammonium-phosphate-spec-0" role="tabpanel" aria-labelledby="tab-monoammonium-phosphate-spec-0-btn">
                    <h6 class="heading-title">Price And Quantity</h6>
                    <div class="table-responsive">
                        <table>
                            <tr>
                                <td>Minimum Order Quantity</td>
                                <td>100 Kilograms</td>
                            </tr>
                            <tr>
                                <td>Available Grades</td>
                                <td>Pure Grade &amp; Technical Grade</td>
                            </tr>
                            <tr>
                                <td>Packaging</td>
                                <td>25, 50 Kgs HDPE Bags</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade src-spec-block-tab" id="tab-monoammonium-phosphate-spec-1" role="tabpanel" aria-labelledby="tab-monoammonium-phosphate-spec-1-btn">
                    <div class="heading-title">Pure Grade Specification</div>
                    <div class="table-responsive mb-4">
                        <table>
                            <tr><td><strong>Product Name</strong></td><td>Mono Ammonium Phosphate</td><td><strong>Other Names</strong></td><td>Ammonium Dihydrogen Phosphate, Ammonium phosphate Monobasic, Mono Ammonium Orthophosphate</td></tr>
                            <tr><td><strong>Grade</strong></td><td>Pure</td><td><strong>Chemical Formula</strong></td><td>NH<sub>4</sub>H<sub>2</sub>PO<sub>4</sub></td></tr>
                            <tr><td><strong>Molecular Weight</strong></td><td>115 g/ Mol</td><td><strong>Packaging</strong></td><td>25, 50 Kgs HDPE Bags</td></tr>
                        </table>
                    </div>
                    <div class="table-responsive mb-3">
                        <table>
                            <thead>
                                <tr><th>Sr. No.</th><th>Parameters</th><th>Specifications</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>1.</td><td>Appearance</td><td>White Crystals</td></tr>
                                <tr><td>2.</td><td>pH of 5% Sol. (w/v aqueous solution)</td><td>4.0 - 4.8</td></tr>
                                <tr><td>3.</td><td>Phosphate (as P<sub>2</sub>O<sub>5</sub>) on dry basis</td><td>61.00% Min.</td></tr>
                                <tr><td>4.</td><td>Chloride (as Cl)</td><td>0.01 % Max.</td></tr>
                                <tr><td>5.</td><td>Clarity of 10% sol.</td><td>Clear and Colorless</td></tr>
                                <tr><td>6.</td><td>Total Nitrogen as N</td><td>12.0% Min.</td></tr>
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
                        <strong>Storage Condition:</strong> Store Mono Ammonium Phosphate in its original, tightly closed packaging in a cool, dry place. Protect from moisture and direct sunlight. Reseal opened bags after use.
                    </div>
                </div>
                <div class="tab-pane fade src-spec-block-tab" id="tab-monoammonium-phosphate-spec-2" role="tabpanel" aria-labelledby="tab-monoammonium-phosphate-spec-2-btn">
                    <div class="heading-title">Technical Grade Specification</div>
                    <div class="table-responsive mb-4">
                        <table>
                            <tr><td><strong>Product Name</strong></td><td>Mono Ammonium Phosphate</td><td><strong>Other Names</strong></td><td>Ammonium Dihydrogen Phosphate, Ammonium phosphate Monobasic, Mono Ammonium Orthophosphate</td></tr>
                            <tr><td><strong>Grade</strong></td><td>Technical</td><td><strong>Chemical Formula</strong></td><td>NH<sub>4</sub>H<sub>2</sub>PO<sub>4</sub></td></tr>
                            <tr><td><strong>Molecular Weight</strong></td><td>115 g/ Mol</td><td><strong>Packaging</strong></td><td>25, 50 Kgs HDPE Bags</td></tr>
                        </table>
                    </div>
                    <div class="table-responsive mb-3">
                        <table>
                            <thead>
                                <tr><th>Sr. No.</th><th>Parameters</th><th>Specifications</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>1.</td><td>Appearance</td><td>White Crystals</td></tr>
                                <tr><td>2.</td><td>pH of 5% Sol. (w/v aqueous solution)</td><td>4.0 - 4.8</td></tr>
                                <tr><td>3.</td><td>Phosphate (as P<sub>2</sub>O<sub>5</sub>) on dry basis</td><td>60.00% Min.</td></tr>
                                <tr><td>4.</td><td>Chloride (as Cl)</td><td>0.06 % Max.</td></tr>
                                <tr><td>5.</td><td>Clarity of 10% sol.</td><td>Clear and Colorless</td></tr>
                                <tr><td>6.</td><td>Total Nitrogen as N</td><td>12.0% Min.</td></tr>
                                <tr><td>7.</td><td>Iron as Fe</td><td>0.001% Max.</td></tr>
                                <tr><td>8.</td><td>Sulphate as (SO<sub>4</sub>)</td><td>0.005% Max.</td></tr>
                                <tr><td>9.</td><td>Assay (on dry basis)</td><td>98.00 % Min.</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 bg-light border rounded-3 small text-secondary">
                        <strong>Storage Condition:</strong> Store Mono Ammonium Phosphate in its original, tightly closed packaging in a cool, dry place. Protect from moisture and direct sunlight. Reseal opened bags after use.
                    </div>
                </div>
                <div class="tab-pane fade src-spec-block-tab" id="tab-monoammonium-phosphate-spec-3" role="tabpanel" aria-labelledby="tab-monoammonium-phosphate-spec-3-btn">
                    <h6 class="heading-title">Trade Information</h6>
                    <div class="table-responsive">
                        <table>
                            <tr>
            <td>Payment Terms</td>
            <td>Cheque</td>
            <td>Supply Ability</td>
            <td>50 Kilograms Per Month</td>      
          </tr>      
          <tr>
            <td>Delivery Time</td>
            <td>3 Days</td>
            <td>Supply Available</td>
            <td>Yes</td>
          </tr>
          <tr> 
            <td>Sample Policy</td>
            <td>Contact us for information regarding<br> our sample policy</td>
            <td>Packaging Details</td>
            <td>25, 50 Kgs HDPE Bags</td>
          </tr>
          <tr>
            <td> </td>
            <td> </td>
            <td>Main Domestic Market</td>
            <td> All India</td>
          </tr>
          <tr>
            <td>Certifications</td>
            <td> iso 9001: 2008</td>
          </tr>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade src-spec-block-tab" id="tab-monoammonium-phosphate-spec-4" role="tabpanel" aria-labelledby="tab-monoammonium-phosphate-spec-4-btn">
                    <h6 class="heading-title">Product Description</h6>
                    <div class="table-responsive">
                        <table>
                            <tr class="color-white">
            <td>
            <p> 
              We are widely engaged in manufacturing and supplying an effective Monoammonium Phosphate. Provided range is extensively used and demanded among clients. Due to its great water solubility and less alkalinity, this product is extensively demanded by our dear clients. Offered range is processed by using supreme grade chemical substances in compliance with set industry parameters. Also, we offer this Monoammonium Phosphate in safe packaging options and industry leading price.
            </p>
            <p class="mb-0">
              <strong>Storage Condition:</strong> Store Mono Ammonium Phosphate in its original, tightly closed packaging in a cool, dry place. Protect from moisture and direct sunlight. Reseal opened bags after use.
            </p>
          </td> 
          </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
            <!-- Related Products Navigation Switcher -->
            <ul class="nav nav-tabs src-rel-nav-tabs" id="monoammonium-phosphateRelTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-monoammonium-phosphate-rel-0-btn" data-bs-toggle="tab" data-bs-target="#tab-monoammonium-phosphate-rel-0" type="button" role="tab" aria-controls="tab-monoammonium-phosphate-rel-0" aria-selected="true">
                        <span class="rel-tab-badge">Ammonium</span>
                        <span>Monoammonium Phosphate</span>
                    </button>
                </li>
            </ul>

            <!-- Tab Panes (Exact H5 headings strictly preserved for SEO) -->
            <div class="tab-content src-rel-tab-content" id="monoammonium-phosphateRelTabsContent">
                <div class="tab-pane fade show active src-rel-showcase-card" id="tab-monoammonium-phosphate-rel-0" role="tabpanel" aria-labelledby="tab-monoammonium-phosphate-rel-0-btn">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <h5 class="heading-title mb-0">Monoammonium Phosphate</h5>
                        <a href="{{ route('contact_us') }}" class="src-btn-cta py-2 px-3 fs-6">
                            <span>Request Quote</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="row g-4 align-items-center">
                        <div class="col-12 col-lg-4">
                            <div class="src-rel-img-box">
                                <img src="{{ asset('assets/images/product/mono_ammonium_phosphate.png') }}" alt="about" loading="lazy">
                            </div>
                        </div>
                        <div class="col-12 col-lg-8">
                            <ul class="src-rel-specs-list">
                                <li><b>Minimum Order Quantity :</b><span>1000</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
