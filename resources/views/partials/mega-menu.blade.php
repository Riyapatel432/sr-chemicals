@php
    $catalog = $menuCatalog ?? \App\Models\Product::getMenuCatalog();
    $menuCategories = $catalog['categories'];
    $totalCategories = count($menuCategories);

    // Grid sizing:
    // 3 categories: col-lg-4 (1 row of 3)
    // 4 categories: col-lg-3 (1 row of 4)
    // 5+ categories: col-lg-4 col-md-6 (perfect 3-column multi-row grid)
    if ($totalCategories <= 3) {
        $colClass = 'col-lg-4 src-megamenu-col';
    } elseif ($totalCategories === 4) {
        $colClass = 'col-lg-3 src-megamenu-col';
    } else {
        $colClass = 'col-lg-4 col-md-6 src-megamenu-col mb-4';
    }
@endphp

<!-- Mega Menu Dropdown Content for Desktop -->
<div class="dropdown-menu src-megamenu-menu shadow-lg" aria-labelledby="productsDropdown">
    <div class="row g-4">
        @foreach($menuCategories as $idx => $cat)
            <div class="{{ $colClass }}">
                <div class="src-megamenu-cat-title">
                    <a href="{{ $cat['url'] }}">{{ $cat['name'] }}</a>
                    <span class="badge bg-light text-primary border">{{ $cat['count'] }} {{ Str::plural('Product', $cat['count']) }}</span>
                </div>
                <ul class="src-megamenu-list">
                    @foreach($cat['items'] as $item)
                        <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>

                @if($idx === 1 && $totalCategories <= 4)
                    <div class="mt-4 p-3 bg-light rounded-3 border">
                        <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-bold small">
                            <i class="bi bi-shield-check"></i> High Purity Formulation
                        </div>
                        <p class="small text-muted mb-0" style="font-size: 0.8rem; line-height: 1.5;">
                            Crystalline and powder forms manufactured in Panoli GIDC for pharmaceutical, agriculture and water treatment applications.
                        </p>
                    </div>
                @endif

                @if($idx === 2 && $totalCategories === 3)
                    <div class="mt-4 p-3 rounded-3" style="background: linear-gradient(135deg, #0c1e3d 0%, #1a4fa0 100%); color: #ffffff;">
                        <div class="fw-bold small mb-1 text-warning">
                            <i class="bi bi-box-seam me-1"></i> Bulk Export Packing
                        </div>
                        <p class="small mb-3 text-light" style="font-size: 0.8rem; line-height: 1.5; opacity: 0.9;">
                            Custom moisture-proof packaging options with fast container dispatch from Gujarat ports.
                        </p>
                        <a href="{{ route('our_products') }}" class="btn btn-warning btn-sm fw-bold w-100" style="background:#e8792a; border:none; color:#fff;">
                            View All Products <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @endif
            </div>
        @endforeach

        @if($totalCategories === 4 || $totalCategories === 5)
            <div class="{{ $colClass }}">
                <div class="p-3 rounded-3 h-100 d-flex flex-column justify-content-between" style="background: linear-gradient(135deg, #0c1e3d 0%, #1a4fa0 100%); color: #ffffff; min-height: 180px;">
                    <div>
                        <div class="fw-bold small mb-2 text-warning d-flex align-items-center gap-1">
                            <i class="bi bi-box-seam fs-6"></i> Bulk Export Packing
                        </div>
                        <p class="small mb-3 text-light" style="font-size: 0.8rem; line-height: 1.5; opacity: 0.95;">
                            Custom moisture-proof packaging options with fast container dispatch from Gujarat ports.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('our_products') }}" class="btn btn-warning btn-sm fw-bold w-100" style="background:#e8792a; border:none; color:#fff;">
                            View All Products <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if($totalCategories >= 6)
        <div class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-3 bg-light p-3 rounded-3">
            <div class="d-flex align-items-center gap-2 text-navy-800 small">
                <span class="badge bg-primary text-white"><i class="bi bi-box-seam me-1"></i> Bulk Supply</span>
                <span class="fw-semibold">Custom moisture-proof packaging with fast international dispatch from Panoli GIDC.</span>
            </div>
            <a href="{{ route('our_products') }}" class="btn btn-warning btn-sm fw-bold px-4" style="background:#e8792a; border:none; color:#fff;">
                View Complete Product Catalog ({{ $catalog['totalPublished'] }}) <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    @endif
</div>
