<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Intervention\Image\ImageManager;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class CategoriesController extends Controller
{
    /**
     * Public disk root:  storage/app/public
     * Category images live under: storage/app/public/categories
     */
    private const DISK      = 'public';
    private const IMAGE_DIR = 'categories';
    private const MAX_WIDTH = 1200;   // cap very large uploads on upload

    public function index(): View
    {
        $categories = Category::all();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:categories,slug',
            'meta_title'         => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'status'           => 'nullable|string|in:enable,disable',
            'authentication'   => 'nullable|string|max:255',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        Category::create([
            'name'            => $validated['name'],
            'slug'             => $validated['slug'],
            'meta_title'         => $validated['meta_title'] ?? null,
            'meta_keyword'     => $validated['meta_keyword'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'status'           => $validated['status'] ?? null,
            'authentication'   => $validated['authentication'] ?? 'No Auth',
            'image'            => $this->uploadImage($request->file('image'), $validated['slug']),
        ]);

        return redirect()->route('admin.category.index')->with('success', 'Category Created Successfully');
    }

    public function edit($id): View
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'slug'             => [
                'required', 'string', 'max:255',
                Rule::unique('categories')->ignore($category->id),
            ],
            'meta_title'         => 'nullable|string|max:255',
            'meta_keyword'     => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'status'           => 'nullable|string|in:enable,disable',
            'authentication'   => 'nullable|string|max:255',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $newImage = $this->uploadImage($request->file('image'), $validated['slug']);
            $this->deleteImage($category->image);
            $category->image = $newImage;
        }

        $category->fill([
            'name'            => $validated['name'],
            'slug'             => $validated['slug'],
            'meta_title'         => $validated['meta_title'] ?? null,
            'meta_keyword'     => $validated['meta_keyword'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'status'           => $validated['status'] ?? null,
            'authentication'   => $validated['authentication'] ?? 'No Auth',
        ]);

        $category->save();

        return redirect()->back()->with('success', 'Category Updated Successfully');
    }

    public function delete($id): RedirectResponse
    {
        $category = Category::findOrFail($id);
        $this->deleteImage($category->image);
        $category->delete();

        return redirect()->back()->with('success', 'Category Deleted Successfully');
    }

    public function deleteSelected(Request $request): RedirectResponse
    {
        $ids = $request->input('selected_categories', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No categories selected for deletion');
        }

        Category::whereIn('id', $ids)->get()->each(function (Category $category) {
            $this->deleteImage($category->image);
            $category->delete();
        });

        return redirect()->back()->with('success', 'Selected categories deleted successfully');
    }

    /* ------------------------------------------------------------------ */
    /* Helpers                                                            */
    /* ------------------------------------------------------------------ */

    /**
     * Store a category image on the public disk.
     *
     * @return string|null  Filename only (e.g. "my-category_1700000001_a1b2.jpg").
     *                      That's what goes into `categories.image`.
     */
    private function uploadImage(?UploadedFile $file, string $slug): ?string
    {
        if (!$file) {
            return null;
        }

        $fileName = Str::slug($slug)
                  . '_' . time()
                  . '_' . Str::random(4)
                  . '.' . strtolower($file->getClientOriginalExtension());

        // storage/app/public/categories/<fileName>
        Storage::disk(self::DISK)->putFileAs(self::IMAGE_DIR, $file, $fileName);

        $path = self::IMAGE_DIR . '/' . $fileName;
        $this->resizeImage($path);
        $this->optimizeImage($path);

        return $fileName;
    }

    /**
     * @param string|null $fileName  Filename from DB (no folder prefix).
     *                               Tolerant of old values like
     *                               "uploads/categories/abc.jpg".
     */
    private function deleteImage(?string $fileName): void
    {
        if (!$fileName || $fileName === 'No Category Image') {
            return;
        }

        $path = self::IMAGE_DIR . '/' . basename($fileName);

        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /**
     * Downscale images wider than MAX_WIDTH — never upscales.
     * Uses Intervention Image v3 (Imagick driver — matches your import).
     */
    private function resizeImage(string $relativePath): void
    {
        $absolute = Storage::disk(self::DISK)->path($relativePath);

        if (!is_file($absolute)) {
            return;
        }

        try {
            $image = ImageManager::imagick()->read($absolute);

            if ($image->width() > self::MAX_WIDTH) {
                $image->scale(width: self::MAX_WIDTH);
                $image->save($absolute);
            }
        } catch (\Throwable $e) {
            // Imagick extension missing or unsupported format — optimizer
            // will still compress. Don't fail the whole request.
            Log::warning('Category image resize failed: ' . $e->getMessage(), [
                'path' => $relativePath,
            ]);
        }
    }

    private function optimizeImage(string $relativePath): void
    {
        $absolute = Storage::disk(self::DISK)->path($relativePath);

        if (is_file($absolute)) {
            OptimizerChainFactory::create()->optimize($absolute);
        }
    }
}