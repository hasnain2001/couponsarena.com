<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\ImageManager;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class CategoriesController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $categories = Category::select(
            'id', 
            'title', 
            'slug',
            'image', 
            'status', 
            'created_at',
            'updated_at'
        )
        ->orderBy('created_at', 'desc')
        ->get();

        return view('employee.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('employee.categories.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'meta_tag' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status' => 'nullable|in:enable,disable',
            'authentication' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Set default values
        $validated['status'] = $validated['status'] ?? 'enable';
        $validated['authentication'] = $validated['authentication'] ?? 'No Auth';

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadAndOptimizeImage($request->file('image'));
        }

        Category::create($validated);

        return redirect()
            ->route('employee.category.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('employee.categories.edit', compact('category'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id),
            ],
            'meta_tag' => 'nullable|string|max:255',
            'meta_keyword' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status' => 'nullable|in:enable,disable',
            'authentication' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            $this->deleteCategoryImage($category);
            // Upload new image
            $validated['image'] = $this->uploadAndOptimizeImage($request->file('image'));
        }

        $category->update($validated);

        return redirect()
            ->route('employee.category.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy($id)
    {
        $category = Categories::findOrFail($id);
        
        // Delete associated image
        $this->deleteCategoryImage($category);
        
        $category->delete();

        return redirect()
            ->route('employee.category.index')
            ->with('success', 'Category deleted successfully.');
    }

    /**
     * Delete multiple selected categories.
     */
    public function deleteSelected(Request $request)
    {
        $categoryIds = $request->input('selected_categories');

        if (empty($categoryIds)) {
            return redirect()
                ->back()
                ->with('error', 'No categories selected for deletion.');
        }

        $categories = Category::whereIn('id', $categoryIds)->get();

        foreach ($categories as $category) {
            // Delete associated image
            $this->deleteCategoryImage($category);
        }

        Category::whereIn('id', $categoryIds)->delete();

        return redirect()
            ->back()
            ->with('success', 'Selected categories deleted successfully.');
    }

    /**
     * Check if a slug exists (for AJAX validation).
     */
    public function checkSlug(Request $request)
    {
        $request->validate([
            'slug' => 'required|string',
            'category_id' => 'nullable|integer|exists:categories,id'
        ]);

        $query = Category::where('slug', $request->slug);

        // Exclude current category when updating
        if ($request->has('category_id') && $request->category_id) {
            $query->where('id', '!=', $request->category_id);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }

    /**
     * Upload and optimize a category image.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string The saved filename.
     */
    private function uploadAndOptimizeImage($file)
    {
        $filename = md5($file->getClientOriginalName() . time()) . '.' . $file->getClientOriginalExtension();
        $filePath = public_path('uploads/categories/' . $filename);

        // Ensure directory exists
        if (!file_exists(public_path('uploads/categories/'))) {
            mkdir(public_path('uploads/categories/'), 0755, true);
        }

        // Move the file
        $file->move(public_path('uploads/categories/'), $filename);

        // Check if file exists before processing
        if (file_exists($filePath)) {
            // Resize and optimize image
            $image = ImageManager::imagick()->read($filePath);
            
            // Resize to 300x200 while maintaining aspect ratio
            $image->resize(300, 200, function ($constraint) {
                $constraint->aspectRatio();
            });
            
            $image->save($filePath);

            // Optimize the image
            $optimizer = OptimizerChainFactory::create();
            $optimizer->optimize($filePath);
        }

        return $filename;
    }

    /**
     * Delete category image from storage.
     *
     * @param Category $category
     * @return void
     */
    private function deleteCategoryImage(Category $category)
    {
        if ($category->image && 
            $category->image !== 'No Category Image' &&
            file_exists(public_path('uploads/categories/' . $category->image))) {
            unlink(public_path('uploads/categories/' . $category->image));
        }
    }
}