<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePopup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PopupController extends Controller
{
    /**
     * Display all configured opening popups.
     */
    public function index()
    {
        $popups = SitePopup::orderBy('is_active', 'desc')
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('admin.popups.index', compact('popups'));
    }

    /**
     * Show the form for creating a new popup banner.
     */
    public function create()
    {
        $popup = new SitePopup([
            'show_on' => 'home',
            'frequency' => 'every_load',
            'delay_ms' => 400,
            'is_active' => true,
        ]);

        return view('admin.popups.form', compact('popup'));
    }

    /**
     * Store a newly created popup banner.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePopup($request, true);
        $validated['image'] = $this->handleUpload($request) ?? ($validated['image'] ?? '');
        unset($validated['image_file']);

        $popup = SitePopup::create($validated);

        return redirect()->route('admin.popups.index')
            ->with('success', "Popup banner '" . ($popup->title ?: "#{$popup->id}") . "' created successfully!");
    }

    /**
     * Show the form for editing an existing popup banner.
     */
    public function edit(SitePopup $popup)
    {
        return view('admin.popups.form', compact('popup'));
    }

    /**
     * Update the specified popup banner.
     */
    public function update(Request $request, SitePopup $popup)
    {
        $validated = $this->validatePopup($request, false);
        if ($uploadedPath = $this->handleUpload($request, $popup->image)) {
            $validated['image'] = $uploadedPath;
        } elseif (empty($validated['image'])) {
            $validated['image'] = $popup->image;
        }
        unset($validated['image_file']);

        $popup->update($validated);

        return redirect()->route('admin.popups.index')
            ->with('success', "Popup banner '" . ($popup->title ?: "#{$popup->id}") . "' updated successfully!");
    }

    /**
     * Remove the specified popup banner and clean up uploaded file.
     */
    public function destroy(SitePopup $popup)
    {
        $label = $popup->title ?: "#{$popup->id}";
        $this->deleteLocalUpload($popup->image);
        $popup->delete();

        return redirect()->route('admin.popups.index')
            ->with('success', "Popup banner '{$label}' deleted.");
    }

    /**
     * Quickly toggle active/inactive status from the index table.
     */
    public function toggleStatus(SitePopup $popup)
    {
        $popup->is_active = !$popup->is_active;
        $popup->save();

        $stateLabel = $popup->is_active ? 'activated' : 'deactivated';

        return redirect()->route('admin.popups.index')
            ->with('success', "Popup banner '" . ($popup->title ?: "#{$popup->id}") . "' {$stateLabel}.");
    }

    /**
     * Validate popup inputs consistently for create and update actions.
     */
    protected function validatePopup(Request $request, bool $requireImage): array
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'image_file' => ($requireImage && !$request->filled('image') ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'image' => 'nullable|string|max:255',
            'link_url' => 'nullable|string|max:500',
            'open_in_new_tab' => 'nullable|boolean',
            'show_on' => 'required|in:all,home',
            'frequency' => 'required|in:once_per_session,once_per_day,every_load',
            'delay_ms' => 'nullable|integer|min:0|max:15000',
            'is_active' => 'nullable|boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ], [
            'image_file.required' => 'Please upload a popup banner image (JPG, PNG, WebP, or GIF).',
            'image_file.image' => 'The uploaded popup file must be a valid image.',
            'image_file.max' => 'The popup image must not exceed 5MB.',
            'ends_at.after_or_equal' => 'End date must be on or after the start date.',
        ]);

        $validated['open_in_new_tab'] = $request->boolean('open_in_new_tab');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['delay_ms'] = (int) ($validated['delay_ms'] ?? 400);

        return $validated;
    }

    /**
     * Save uploaded popup banner under public/uploads/popups and remove old uploaded file if replaced.
     */
    protected function handleUpload(Request $request, ?string $oldImagePath = null): ?string
    {
        if (!$request->hasFile('image_file')) {
            return null;
        }

        $file = $request->file('image_file');
        $uploadDir = public_path('uploads/popups');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'popup';
        $filename = time() . '_' . $baseName . '.' . $file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);

        $this->deleteLocalUpload($oldImagePath);

        return 'uploads/popups/' . $filename;
    }

    /**
     * Safely remove an uploaded file under public/uploads/popups.
     */
    protected function deleteLocalUpload(?string $path): void
    {
        if (!empty($path) && Str::startsWith($path, 'uploads/popups/')) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
