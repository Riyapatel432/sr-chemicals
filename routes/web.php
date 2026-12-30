<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProductFrontendController;
use App\Http\Controllers\LocationFrontendController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::controller(App\Http\Controllers\UserController::class)->group(function() {
    Route::get('/', 'index')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/our-products', 'our_products')->name('our_products');
    Route::get('/blog', 'blog')->name('blog');

    Route::redirect('/pure-grade-chemical-exporter-supplier-thailand', '/srchems-chemical-exporter-supplier-thailand', 301);
    Route::redirect('/chemical-exporter-supplier-thailand', '/srchems-chemical-exporter-supplier-thailand', 301);
    Route::get('/contact-us', 'contact_us')->name('contact_us');
    Route::get('/thank-you', 'thank_you')->name('thank_you');
    Route::get('/sitemap', 'sitemap')->name('sitemap');
});

// =========================================================================
// Dynamic Export Location Routes (Database-driven via LocationFrontendController)
// Exact route names & URLs preserved for zero SEO impact
// =========================================================================
Route::get('/chemical-exporter-supplier-vietnam', [LocationFrontendController::class, 'show'])->defaults('slug', 'chemical-exporter-supplier-vietnam')->name('chemical_exporter_supplier_vietnam');
Route::get('/srchems-chemical-exporter-supplier-thailand', [LocationFrontendController::class, 'show'])->defaults('slug', 'srchems-chemical-exporter-supplier-thailand')->name('chemical_exporter_supplier_thailand');
Route::get('/chemical-exporter-supplier-north-america', [LocationFrontendController::class, 'show'])->defaults('slug', 'chemical-exporter-supplier-north-america')->name('chemical_exporter_supplier_north_america');
Route::get('/chemical-exporter-supplier-south-america', [LocationFrontendController::class, 'show'])->defaults('slug', 'chemical-exporter-supplier-south-america')->name('chemical_exporter_supplier_south_america');

// =========================================================================
// Dynamic Product & Category Routes (Database-driven via ProductFrontendController)
// Exact route names & URLs preserved for zero SEO impact
// =========================================================================
Route::get('/sodium-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'sodium-phosphate')->name('sodium_phosphate');
Route::get('/di-sodium-phosphate-crystal', [ProductFrontendController::class, 'show'])->defaults('slug', 'di-sodium-phosphate-crystal')->name('di_sodium_phosphate_crystal');
Route::get('/mono-sodium-phosphate-crystal', [ProductFrontendController::class, 'show'])->defaults('slug', 'mono-sodium-phosphate-crystal')->name('mono_sodium_phosphate_crystal');
Route::get('/di-sodium-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'di-sodium-phosphate')->name('di_sodium_phosphate');
Route::get('/di-sodium-phosphate-anhydrous-sr', [ProductFrontendController::class, 'show'])->defaults('slug', 'di-sodium-phosphate-anhydrous-sr')->name('di_sodium_phosphate_anhydrous_sr');
Route::get('/sodium-acid-pyrophosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'sodium-acid-pyrophosphate')->name('sodium_acid_pyrophosphate');
Route::get('/di-sodium-phosphate-anhydrous', [ProductFrontendController::class, 'show'])->defaults('slug', 'di-sodium-phosphate-anhydrous')->name('di_sodium_phosphate_anhydrous');
Route::get('/tetra-sodium-pyro-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'tetra-sodium-pyro-phosphate')->name('tetra_sodium_pyro_phosphate');
Route::get('/tri-sodium-phosphate-crystals', [ProductFrontendController::class, 'show'])->defaults('slug', 'tri-sodium-phosphate-crystals')->name('tri_sodium_phosphate_crystals');
Route::get('/sodium-hexameta-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'sodium-hexameta-phosphate')->name('sodium_hexameta_phosphate');
Route::get('/mono-sodium-phosphate-anhydrous-sr', [ProductFrontendController::class, 'show'])->defaults('slug', 'mono-sodium-phosphate-anhydrous-sr')->name('mono_sodium_phosphate_anhydrous_sr');
Route::get('/trisodium-phosphate-anhydrous', [ProductFrontendController::class, 'show'])->defaults('slug', 'trisodium-phosphate-anhydrous')->name('trisodium_phosphate_anhydrous');

Route::get('/potassium-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'potassium-phosphate')->name('potassium_phosphate');
Route::get('/tetra-potassium-pyro-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'tetra-potassium-pyro-phosphate')->name('tetra_potassium_pyro_phosphate');
Route::get('/di-potassium-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'di-potassium-phosphate')->name('di_potassium_phosphate');
Route::get('/mono-potassium-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'mono-potassium-phosphate')->name('mono_potassium_phosphate');
Route::get('/tri-potassium-phosphate-anhydrous', [ProductFrontendController::class, 'show'])->defaults('slug', 'tri-potassium-phosphate-anhydrous')->name('tri_potassium_phosphate_anhydrous');
Route::redirect('/tri-potassium-phosphate', '/tri-potassium-phosphate-anhydrous', 301);

Route::get('/ammonium-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'ammonium-phosphate')->name('ammonium_phosphate');
Route::get('/monoammonium-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'monoammonium-phosphate')->name('monoammonium_phosphate');
Route::get('/di-ammonium-phosphate', [ProductFrontendController::class, 'show'])->defaults('slug', 'di-ammonium-phosphate')->name('di_ammonium_phosphate');

// =========================================================================
// Dynamic Blog Routes (Database-driven via BlogController)
// Exact route names & URLs preserved for zero SEO impact
// =========================================================================
Route::get('/blog/pharma-grade-phosphate-salts', [BlogController::class, 'show'])->defaults('slug', 'pharma-grade-phosphate-salts')->name('blog_pharma_grade_phosphate');
Route::get('/blog/inorganic-chemicals-manufacturer-gidc-panoli', [BlogController::class, 'show'])->defaults('slug', 'inorganic-chemicals-manufacturer-gidc-panoli')->name('blog_inorganic_chemicals');
Route::get('/blog/mono-sodium-phosphate-anhydrous-vs-crystal', [BlogController::class, 'show'])->defaults('slug', 'mono-sodium-phosphate-anhydrous-vs-crystal')->name('blog_msp_anhydrous_vs_crystal');
Route::get('/blog/dipotassium-phosphate-industrial-water-treatment', [BlogController::class, 'show'])->defaults('slug', 'dipotassium-phosphate-industrial-water-treatment')->name('blog_dipotassium_phosphate_water_treatment');
Route::get('/blog/mono-sodium-phosphate-crystal-industrial-processes', [BlogController::class, 'show'])->defaults('slug', 'mono-sodium-phosphate-crystal-industrial-processes')->name('blog_msp_crystal_industrial');
Route::get('/blog/industrial-buyers-guide-potassium-phosphate', [BlogController::class, 'show'])->defaults('slug', 'industrial-buyers-guide-potassium-phosphate')->name('blog_potassium_phosphate_guide');
Route::get('/blog/sourcing-ammonium-phosphate-agriculture-industrial-research', [BlogController::class, 'show'])->defaults('slug', 'sourcing-ammonium-phosphate-agriculture-industrial-research')->name('blog_ammonium_phosphate_guide');
Route::get('/blog/industrial-buyers-guide-sodium-phosphates', [BlogController::class, 'show'])->defaults('slug', 'industrial-buyers-guide-sodium-phosphates')->name('blog_sodium_phosphates_guide');
Route::get('/blog/understanding-potassium-phosphate-uses-forms-applications', [BlogController::class, 'show'])->defaults('slug', 'understanding-potassium-phosphate-uses-forms-applications')->name('blog_understanding_potassium_phosphate');
Route::get('/blog/potassium-dihydrogen-phosphate-mkp-technical-grade', [BlogController::class, 'show'])->defaults('slug', 'potassium-dihydrogen-phosphate-mkp-technical-grade')->name('blog_potassium_dihydrogen_phosphate');
Route::get('/blog/di-potassium-phosphate-dkp-food-industrial-grade', [BlogController::class, 'show'])->defaults('slug', 'di-potassium-phosphate-dkp-food-industrial-grade')->name('blog_di_potassium_phosphate_dkp');
Route::get('/blog/tetra-potassium-pyrophosphate-tkpp-industrial-supplier', [BlogController::class, 'show'])->defaults('slug', 'tetra-potassium-pyrophosphate-tkpp-industrial-supplier')->name('blog_tetra_potassium_pyrophosphate_tkpp');
Route::get('/blog/sodium-hexametaphosphate-shmp-water-treatment-guide', [BlogController::class, 'show'])->defaults('slug', 'sodium-hexametaphosphate-shmp-water-treatment-guide')->name('blog_shmp_water_treatment_guide');
Route::get('/blog/food-grade-vs-industrial-grade-phosphates-differences', [BlogController::class, 'show'])->defaults('slug', 'food-grade-vs-industrial-grade-phosphates-differences')->name('blog_food_grade_vs_industrial_phosphates');
Route::get('/blog/tsp-dsp-metal-phosphating-surface-treatment', [BlogController::class, 'show'])->defaults('slug', 'tsp-dsp-metal-phosphating-surface-treatment')->name('blog_tsp_dsp_metal_phosphating');
Route::get('/blog/prevent-caking-in-bulk-phosphate-powder', [BlogController::class, 'show'])->defaults('slug', 'prevent-caking-in-bulk-phosphate-powder')->name('blog_prevent_caking_phosphate_powder');
Route::get('/blog/srchems-sodium-phosphates-textile-water-treatment-vietnam', [BlogController::class, 'show'])->defaults('slug', 'srchems-sodium-phosphates-textile-water-treatment-vietnam')->name('blog_srchems_sodium_phosphates_vietnam');
Route::redirect('/blog/pure-grade-sodium-phosphates-textile-water-treatment-vietnam', '/blog/srchems-sodium-phosphates-textile-water-treatment-vietnam', 301);
Route::get('/blog/bulk-srchems-phosphates-sourcing-guide-india-vietnam', [BlogController::class, 'show'])->defaults('slug', 'bulk-srchems-phosphates-sourcing-guide-india-vietnam')->name('blog_bulk_srchems_phosphates_sourcing_vietnam');
Route::redirect('/blog/bulk-pure-grade-phosphates-sourcing-guide-india-vietnam', '/blog/bulk-srchems-phosphates-sourcing-guide-india-vietnam', 301);
Route::get('/blog/srchems-phosphates-water-treatment-metal-cleaning-thailand', [BlogController::class, 'show'])->defaults('slug', 'srchems-phosphates-water-treatment-metal-cleaning-thailand')->name('blog_srchems_phosphates_thailand');
Route::redirect('/blog/pure-grade-phosphates-water-treatment-metal-cleaning-thailand', '/blog/srchems-phosphates-water-treatment-metal-cleaning-thailand', 301);
Route::get('/blog/bulk-srchems-phosphates-sourcing-guide-india-thailand', [BlogController::class, 'show'])->defaults('slug', 'bulk-srchems-phosphates-sourcing-guide-india-thailand')->name('blog_bulk_srchems_phosphates_sourcing_thailand');
Route::redirect('/blog/bulk-pure-grade-phosphates-sourcing-guide-india-thailand', '/blog/bulk-srchems-phosphates-sourcing-guide-india-thailand', 301);
Route::get('/blog/chemical-exporter-supplier-north-america', [BlogController::class, 'show'])->defaults('slug', 'chemical-exporter-supplier-north-america')->name('blog_trusted_inorganic_phosphate_manufacturer_exporter');
Route::get('/blog/trusted-inorganic-phosphate-manufacturer-exporter-south-america', [BlogController::class, 'show'])->defaults('slug', 'trusted-inorganic-phosphate-manufacturer-exporter-south-america')->name('blog_trusted_inorganic_phosphate_manufacturer_exporter_south_america');

// Dynamic blog post & product routes for database-managed items
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/product/{slug}', [ProductFrontendController::class, 'show'])->name('product.show');

Route::redirect('/login', '/admin/login')->name('login');

// Admin Authentication & CMS
Route::prefix('admin')->group(function () {
    Route::get('/login', [App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [App\Http\Controllers\Admin\AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
    Route::post('/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index']);

        Route::get('/blogs', [App\Http\Controllers\Admin\PostController::class, 'index'])->name('admin.posts.index');
        Route::get('/blogs/create', [App\Http\Controllers\Admin\PostController::class, 'create'])->name('admin.posts.create');
        Route::post('/blogs', [App\Http\Controllers\Admin\PostController::class, 'store'])->name('admin.posts.store');
        Route::get('/blogs/{post}/edit', [App\Http\Controllers\Admin\PostController::class, 'edit'])->name('admin.posts.edit');
        Route::put('/blogs/{post}', [App\Http\Controllers\Admin\PostController::class, 'update'])->name('admin.posts.update');
        Route::delete('/blogs/{post}', [App\Http\Controllers\Admin\PostController::class, 'destroy'])->name('admin.posts.destroy');
        Route::post('/blogs/{post}/toggle-status', [App\Http\Controllers\Admin\PostController::class, 'toggleStatus'])->name('admin.posts.toggle-status');
        Route::post('/blogs/upload-image', [App\Http\Controllers\Admin\PostController::class, 'uploadImage'])->name('admin.posts.upload-image');

        // Product Catalog Management
        Route::get('/products', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('admin.products.index');
        Route::get('/products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('admin.products.create');
        Route::post('/products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('admin.products.store');
        Route::get('/products/{product}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('admin.products.edit');
        Route::put('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('admin.products.update');
        Route::delete('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('admin.products.destroy');
        Route::post('/products/{product}/toggle-status', [App\Http\Controllers\Admin\ProductController::class, 'toggleStatus'])->name('admin.products.toggle-status');

        // Opening Website Popups
        Route::get('/popups', [App\Http\Controllers\Admin\PopupController::class, 'index'])->name('admin.popups.index');
        Route::get('/popups/create', [App\Http\Controllers\Admin\PopupController::class, 'create'])->name('admin.popups.create');
        Route::post('/popups', [App\Http\Controllers\Admin\PopupController::class, 'store'])->name('admin.popups.store');
        Route::get('/popups/{popup}/edit', [App\Http\Controllers\Admin\PopupController::class, 'edit'])->name('admin.popups.edit');
        Route::put('/popups/{popup}', [App\Http\Controllers\Admin\PopupController::class, 'update'])->name('admin.popups.update');
        Route::delete('/popups/{popup}', [App\Http\Controllers\Admin\PopupController::class, 'destroy'])->name('admin.popups.destroy');
        Route::post('/popups/{popup}/toggle-status', [App\Http\Controllers\Admin\PopupController::class, 'toggleStatus'])->name('admin.popups.toggle-status');

        // About Us Export Locations
        Route::get('/locations', [App\Http\Controllers\Admin\LocationController::class, 'index'])->name('admin.locations.index');
        Route::get('/locations/create', [App\Http\Controllers\Admin\LocationController::class, 'create'])->name('admin.locations.create');
        Route::post('/locations', [App\Http\Controllers\Admin\LocationController::class, 'store'])->name('admin.locations.store');
        Route::get('/locations/{location}/edit', [App\Http\Controllers\Admin\LocationController::class, 'edit'])->name('admin.locations.edit');
        Route::put('/locations/{location}', [App\Http\Controllers\Admin\LocationController::class, 'update'])->name('admin.locations.update');
        Route::delete('/locations/{location}', [App\Http\Controllers\Admin\LocationController::class, 'destroy'])->name('admin.locations.destroy');
        Route::post('/locations/{location}/toggle-status', [App\Http\Controllers\Admin\LocationController::class, 'toggleStatus'])->name('admin.locations.toggle-status');
    });
});

Route::post('sendmail', [MailController::class, 'sendEmail'])->name('sendmail');

Route::get('/clear-cache', function() {
    \Artisan::call('route:clear');
    \Artisan::call('view:clear');
    \Artisan::call('config:clear');
    return "Cache cleared successfully!";
});

// Fallback redirect for old URLs with underscores to new ones with hyphens
Route::get('/{any}', function ($any) {
    if (str_contains($any, '_')) {
        return redirect(str_replace('_', '-', $any), 301);
    }
    if ($product = \App\Models\Product::where('slug', $any)->first()) {
        return app(ProductFrontendController::class)->show($any);
    }
    if ($location = \App\Models\Location::where('slug', $any)->first()) {
        return app(LocationFrontendController::class)->show($any);
    }
    abort(404);
})->where('any', '.*');
