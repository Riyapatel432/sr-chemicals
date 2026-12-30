<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class LocationController extends Controller
{
    /**
     * Display all configured export locations.
     */
    public function index()
    {
        $locations = Location::ordered()->paginate(15);

        return view('admin.locations.index', compact('locations'));
    }

    /**
     * Show the form for creating a new location.
     */
    public function create()
    {
        $nextOrder = ((int) Location::max('sort_order')) + 1;
        $location = new Location([
            'badge_text' => 'Global Export Division',
            'badge_icon' => 'bi-globe2',
            'button_label' => 'Explore Export Services',
            'show_locations_breadcrumb' => true,
            'hero_card_label' => 'Direct Maritime Lines',
            'hero_card_title' => 'Nhava Sheva & Mundra',
            'meta_factory' => 'Factory: Panoli GIDC, Gujarat (India)',
            'meta_sailings' => 'Direct Maritime Lines: Nhava Sheva & Mundra',
            'meta_corridor' => 'Global Export Corridor',
            'portfolio_col_grade' => 'Available Export Grades',
            'cta_phone' => '+91 9913645555',
            'cta_phone_url' => 'tel:+919913645555',
            'cta_email' => 'info@srchems.com',
            'cta_address' => 'Plot No. 1917 & C-1/1918, G.I.D.C., Panoli, Dist.: Bharuch, Panoli - 394116, Gujarat, India',
            'cta_button_label' => 'Send Export Inquiry',
            'cta_button_url' => '/contact-us',
            'sidebar_phone' => '+91 9913645555',
            'sidebar_email' => 'info@srchems.com',
            'sidebar_location' => 'Panoli GIDC, Bharuch, Gujarat, India',
            'related_subheading' => 'International Trade Portfolio',
            'related_heading' => 'Explore Phosphate Compounds for Export',
            'related_subtitle' => 'Browse SR Chems inorganic salts available for bulk international orders.',
            'sort_order' => $nextOrder,
            'is_active' => true,
        ]);

        return view('admin.locations.form', compact('location'));
    }

    /**
     * Store a newly created location.
     */
    public function store(Request $request)
    {
        $validated = $this->validateLocation($request);

        // Unique slug generation
        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug('chemical-exporter-supplier-' . $validated['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (Location::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;
        $validated['page_url'] = !empty($validated['page_url']) ? $validated['page_url'] : ('/' . $slug);

        // Image uploads
        foreach (['image' => 'image_file', 'hero_bg_image' => 'hero_bg_file', 'banner_image' => 'banner_file'] as $field => $input) {
            if ($uploaded = $this->handleUpload($request, $input)) {
                $validated[$field] = $uploaded;
            }
        }

        $this->applySeoDefaults($validated);
        $this->stripTransientFields($validated);

        $location = Location::create($validated);

        return redirect()->route('admin.locations.edit', $location)
            ->with('success', "Location '{$location->name}' created successfully!");
    }

    /**
     * Show the form for editing an existing location.
     */
    public function edit(Location $location)
    {
        return view('admin.locations.form', compact('location'));
    }

    /**
     * Update the specified location.
     */
    public function update(Request $request, Location $location)
    {
        $validated = $this->validateLocation($request, $location->id);

        if (!empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['slug']);
        } else {
            $validated['slug'] = $location->slug ?: Str::slug('chemical-exporter-supplier-' . $validated['name']);
        }
        if (empty($validated['page_url'])) {
            $validated['page_url'] = '/' . $validated['slug'];
        }

        // Image uploads & optional removals
        foreach (['image' => ['image_file', 'remove_image'], 'hero_bg_image' => ['hero_bg_file', 'remove_hero_bg_image'], 'banner_image' => ['banner_file', 'remove_banner_image']] as $field => [$input, $removeFlag]) {
            if ($uploaded = $this->handleUpload($request, $input, $location->$field)) {
                $validated[$field] = $uploaded;
            } elseif ($request->boolean($removeFlag)) {
                $this->deleteLocalUpload($location->$field);
                $validated[$field] = null;
            } elseif (empty($validated[$field])) {
                $validated[$field] = $location->$field;
            }
        }

        $this->applySeoDefaults($validated);
        $this->stripTransientFields($validated);

        $location->update($validated);

        return redirect()->route('admin.locations.edit', $location)
            ->with('success', "Location '{$location->name}' updated successfully!");
    }

    /**
     * Delete the specified location.
     */
    public function destroy(Location $location)
    {
        $name = $location->name;
        $this->deleteLocalUpload($location->image);
        $this->deleteLocalUpload($location->hero_bg_image);
        $this->deleteLocalUpload($location->banner_image);
        $location->delete();

        return redirect()->route('admin.locations.index')
            ->with('success', "Location '{$name}' deleted.");
    }

    /**
     * Toggle active/inactive status from the index table.
     */
    public function toggleStatus(Location $location)
    {
        $location->is_active = !$location->is_active;
        $location->save();

        $stateLabel = $location->is_active ? 'activated' : 'deactivated';

        return redirect()->route('admin.locations.index')
            ->with('success', "Location '{$location->name}' {$stateLabel}.");
    }

    /**
     * Validate and normalize all location fields (About card + full page + SEO).
     */
    protected function validateLocation(Request $request, ?int $ignoreId = null): array
    {
        $slugRule = 'nullable|string|max:255|unique:locations,slug' . ($ignoreId ? ',' . $ignoreId : '');

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => $slugRule,
            'badge_text' => 'nullable|string|max:120',
            'badge_icon' => 'nullable|string|max:80',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2500',
            'hubs_text' => 'nullable|string|max:1000',
            'button_label' => 'nullable|string|max:120',
            'page_url' => 'nullable|string|max:500',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'remove_image' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',

            // Hero
            'hero_badge' => 'nullable|string|max:255',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:1000',
            'hero_bg_image' => 'nullable|string|max:255',
            'hero_bg_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'remove_hero_bg_image' => 'nullable|boolean',
            'hero_card_label' => 'nullable|string|max:255',
            'hero_card_title' => 'nullable|string|max:255',
            'hero_card_subtitle' => 'nullable|string|max:255',
            'breadcrumb_label' => 'nullable|string|max:255',
            'show_locations_breadcrumb' => 'nullable|boolean',

            // Banner & Meta Bar
            'banner_image' => 'nullable|string|max:255',
            'banner_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'remove_banner_image' => 'nullable|boolean',
            'banner_alt' => 'nullable|string|max:255',
            'meta_factory' => 'nullable|string|max:255',
            'meta_sailings' => 'nullable|string|max:255',
            'meta_corridor' => 'nullable|string|max:255',

            // Intro
            'intro_heading' => 'nullable|string|max:255',
            'intro_paragraphs_json' => 'nullable|string',
            'port_badges_json' => 'nullable|string',

            // Industries
            'industries_heading' => 'nullable|string|max:255',
            'industries_subtitle' => 'nullable|string|max:1500',
            'industries_json' => 'nullable|string',

            // Portfolio
            'portfolio_heading' => 'nullable|string|max:255',
            'portfolio_subtitle' => 'nullable|string|max:1500',
            'portfolio_col_grade' => 'nullable|string|max:150',
            'portfolio_col_app' => 'nullable|string|max:150',
            'portfolio_rows_json' => 'nullable|string',

            // USPs
            'usps_heading' => 'nullable|string|max:255',
            'usps_subtitle' => 'nullable|string|max:1500',
            'usps_json' => 'nullable|string',

            // CTA
            'cta_heading' => 'nullable|string|max:255',
            'cta_description' => 'nullable|string|max:1500',
            'cta_phone' => 'nullable|string|max:100',
            'cta_phone_url' => 'nullable|string|max:255',
            'cta_email' => 'nullable|string|max:150',
            'cta_address' => 'nullable|string|max:500',
            'cta_hours' => 'nullable|string|max:255',
            'cta_button_label' => 'nullable|string|max:120',
            'cta_button_url' => 'nullable|string|max:500',

            // Tags
            'tags_json' => 'nullable|string',

            // Sidebar
            'sidebar_desk_title' => 'nullable|string|max:150',
            'sidebar_phone' => 'nullable|string|max:100',
            'sidebar_email' => 'nullable|string|max:150',
            'sidebar_location' => 'nullable|string|max:255',
            'sidebar_hubs_title' => 'nullable|string|max:150',
            'sidebar_hubs_json' => 'nullable|string',
            'sidebar_products_json' => 'nullable|string',
            'sidebar_about_text' => 'nullable|string|max:1500',

            // Related section
            'related_subheading' => 'nullable|string|max:150',
            'related_heading' => 'nullable|string|max:255',
            'related_subtitle' => 'nullable|string|max:500',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:1000',
            'canonical_url' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_url' => 'nullable|string|max:500',
            'og_image' => 'nullable|string|max:500',
            'schema_markup' => 'nullable|string',
        ], [
            'name.required' => 'Please enter a location name (e.g. Vietnam, Middle East).',
            'title.required' => 'Please enter an About Us card headline for this location.',
            'slug.unique' => 'This URL slug is already used by another location.',
        ]);

        // Parse simple comma-separated About Us hubs
        $validated['hubs'] = array_values(array_filter(array_map('trim', explode(',', (string) ($validated['hubs_text'] ?? '')))));

        // Parse structured repeater JSON payloads
        $jsonFields = [
            'intro_paragraphs_json' => 'intro_paragraphs',
            'port_badges_json' => 'port_badges',
            'industries_json' => 'industries',
            'portfolio_rows_json' => 'portfolio_rows',
            'usps_json' => 'usps',
            'tags_json' => 'tags',
            'sidebar_hubs_json' => 'sidebar_hubs',
            'sidebar_products_json' => 'sidebar_products',
        ];
        foreach ($jsonFields as $src => $dest) {
            if ($request->has($src)) {
                $decoded = json_decode((string) $request->input($src), true);
                $validated[$dest] = is_array($decoded) ? array_values($decoded) : [];
            }
        }

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['show_locations_breadcrumb'] = $request->boolean('show_locations_breadcrumb');
        $validated['badge_icon'] = $validated['badge_icon'] ?: 'bi-globe2';
        $validated['button_label'] = $validated['button_label'] ?: 'Explore Export Services';

        return $validated;
    }

    protected function applySeoDefaults(array &$validated): void
    {
        if (empty($validated['hero_title'])) {
            $validated['hero_title'] = $validated['title'];
        }
        if (empty($validated['meta_title'])) {
            $validated['meta_title'] = 'Chemical Supplier & Exporter to ' . $validated['name'] . ' | S R Chemicals';
        }
        if (empty($validated['meta_description']) && !empty($validated['description'])) {
            $validated['meta_description'] = Str::limit(strip_tags($validated['description']), 160);
        }
        if (empty($validated['canonical_url'])) {
            $validated['canonical_url'] = 'https://srchems.com/' . $validated['slug'];
        }
        if (empty($validated['og_title'])) {
            $validated['og_title'] = $validated['meta_title'];
        }
        if (empty($validated['og_description'])) {
            $validated['og_description'] = $validated['meta_description'];
        }
        if (empty($validated['og_url'])) {
            $validated['og_url'] = 'https://srchems.com/' . $validated['slug'];
        }
    }

    protected function stripTransientFields(array &$validated): void
    {
        unset(
            $validated['image_file'],
            $validated['hero_bg_file'],
            $validated['banner_file'],
            $validated['remove_image'],
            $validated['remove_hero_bg_image'],
            $validated['remove_banner_image'],
            $validated['hubs_text'],
            $validated['intro_paragraphs_json'],
            $validated['port_badges_json'],
            $validated['industries_json'],
            $validated['portfolio_rows_json'],
            $validated['usps_json'],
            $validated['tags_json'],
            $validated['sidebar_hubs_json'],
            $validated['sidebar_products_json']
        );
    }

    protected function handleUpload(Request $request, string $inputName, ?string $oldImagePath = null): ?string
    {
        if (!$request->hasFile($inputName)) {
            return null;
        }

        $file = $request->file($inputName);
        $uploadDir = public_path('uploads/locations');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'location';
        $filename = time() . '_' . $inputName . '_' . $baseName . '.' . $file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);

        $this->deleteLocalUpload($oldImagePath);

        return 'uploads/locations/' . $filename;
    }

    protected function deleteLocalUpload(?string $path): void
    {
        if (!empty($path) && Str::startsWith($path, 'uploads/locations/')) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
