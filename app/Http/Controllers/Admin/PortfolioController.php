<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the portfolios.
     */
    public function index(Request $request)
    {
        $query = Portfolio::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('client_name', 'like', "%{$search}%");
        }

        $portfolios = $query->orderBy('order', 'asc')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.portfolios.index', compact('portfolios'));
    }

    /**
     * Show the form for creating a new portfolio.
     */
    public function create()
    {
        return view('admin.portfolios.create');
    }

    /**
     * Store a newly created portfolio in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'client_name' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'url' => 'nullable|url|max:255',
            'technologies' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]);

        // Generate unique slug
        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $count = 1;
        while (Portfolio::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }
        $validated['slug'] = $slug;
        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['order'] = $validated['order'] ?? 0;

        $uploadPath = public_path('uploads/portfolios');

        // Handle Cover Image Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . time() . '.' . $image->getClientOriginalExtension();

            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true, true);
            }

            $image->move($uploadPath, $filename);
            $validated['image'] = 'uploads/portfolios/' . $filename;
        } else {
            $validated['image'] = 'images/compro/porto1.png';
        }

        // Handle Gallery Uploads
        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true, true);
            }

            foreach ($request->file('gallery') as $index => $galleryFile) {
                $gFilename = Str::slug(pathinfo($galleryFile->getClientOriginalName(), PATHINFO_FILENAME)) . '-g' . ($index + 1) . '-' . time() . '.' . $galleryFile->getClientOriginalExtension();
                $galleryFile->move($uploadPath, $gFilename);
                $galleryPaths[] = 'uploads/portfolios/' . $gFilename;
            }
        }
        $validated['gallery'] = $galleryPaths;

        Portfolio::create($validated);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified portfolio.
     */
    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    /**
     * Update the specified portfolio in storage.
     */
    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'client_name' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'gallery_order' => 'nullable|array',
            'url' => 'nullable|url|max:255',
            'technologies' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]);

        // Update slug if title changed
        if ($validated['title'] !== $portfolio->title) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $count = 1;
            while (Portfolio::where('slug', $slug)->where('id', '!=', $portfolio->id)->exists()) {
                $slug = "{$originalSlug}-{$count}";
                $count++;
            }
            $validated['slug'] = $slug;
        }

        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['order'] = $validated['order'] ?? $portfolio->order;

        $uploadPath = public_path('uploads/portfolios');

        // Handle Cover Image Upload
        if ($request->hasFile('image')) {
            if ($portfolio->image && Str::startsWith($portfolio->image, 'uploads/portfolios/')) {
                $oldPath = public_path($portfolio->image);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $image = $request->file('image');
            $filename = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . time() . '.' . $image->getClientOriginalExtension();

            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true, true);
            }

            $image->move($uploadPath, $filename);
            $validated['image'] = 'uploads/portfolios/' . $filename;
        }

        // Manage Existing & Reordered Gallery
        $currentGallery = [];
        if ($request->has('gallery_order') && is_array($request->gallery_order)) {
            $currentGallery = $request->gallery_order;
        } elseif (is_array($portfolio->gallery)) {
            $currentGallery = $portfolio->gallery;
        }

        // Remove marked images from gallery
        if ($request->has('remove_gallery') && is_array($request->remove_gallery)) {
            foreach ($request->remove_gallery as $imgToRemove) {
                if (($key = array_search($imgToRemove, $currentGallery)) !== false) {
                    unset($currentGallery[$key]);
                    $filePath = public_path($imgToRemove);
                    if (File::exists($filePath) && Str::startsWith($imgToRemove, 'uploads/portfolios/')) {
                        File::delete($filePath);
                    }
                }
            }
            $currentGallery = array_values($currentGallery);
        }

        // Handle Additional Gallery Files Upload
        if ($request->hasFile('gallery')) {
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true, true);
            }

            foreach ($request->file('gallery') as $index => $galleryFile) {
                $gFilename = Str::slug(pathinfo($galleryFile->getClientOriginalName(), PATHINFO_FILENAME)) . '-g' . ($index + 1) . '-' . time() . '.' . $galleryFile->getClientOriginalExtension();
                $galleryFile->move($uploadPath, $gFilename);
                $currentGallery[] = 'uploads/portfolios/' . $gFilename;
            }
        }

        $validated['gallery'] = array_values($currentGallery);

        $portfolio->update($validated);

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio berhasil diperbarui!');
    }

    /**
     * Remove the specified portfolio from storage.
     */
    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->image && Str::startsWith($portfolio->image, 'uploads/portfolios/')) {
            $oldPath = public_path($portfolio->image);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }

        if (is_array($portfolio->gallery)) {
            foreach ($portfolio->gallery as $gImg) {
                if (Str::startsWith($gImg, 'uploads/portfolios/')) {
                    $gPath = public_path($gImg);
                    if (File::exists($gPath)) {
                        File::delete($gPath);
                    }
                }
            }
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio berhasil dihapus!');
    }
}
