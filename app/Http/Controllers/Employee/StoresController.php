<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupons;
use App\Models\DeleteStore;
use App\Models\Language;
use App\Models\Networks;
use App\Models\Stores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\ImageManager;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class StoresController extends Controller
{
    /**
     * Check if a slug already exists (AJAX).
     * Excludes the current store ID when provided (for updates).
     */
    public function checkSlug(Request $request)
    {
        $request->validate([
            'slug' => 'required|string',
            'store_id' => 'nullable|integer|exists:stores,id'
        ]);

        $query = Stores::where('slug', $request->slug);

        // Exclude current store when updating
        if ($request->has('store_id') && $request->store_id) {
            $query->where('id', '!=', $request->store_id);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }

    /**
     * Display a listing of stores.
     */
    public function index()
    {
        $stores = Stores::with(['language', 'category', 'network'])
            ->select('id', 'name', 'slug', 'status', 'created_at', 'updated_at', 'image', 'network_id', 'language_id', 'category_id')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employee.stores.index', compact('stores'));
    }

    /**
     * Show the form for creating a new store.
     */
    public function create()
    {
        $categories = Category::all();
        $networks = Networks::all();
        $langs = Language::all();

        return view('employee.stores.create', compact('categories', 'networks', 'langs'));
    }

    /**
     * Store a newly created store in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'slug'          => 'required|string|max:255|unique:stores,slug',
            'language_id'   => 'required|integer|exists:language,id',
            'category_id'   => 'required|integer|exists:categories,id',
            'network_id'    => 'required|integer|exists:networks,id',
            'top_store'     => 'nullable|integer|in:0,1',
            'description'   => 'required|string',
            'link' => 'nullable',
            'title'         => 'nullable|string|max:255',
            'meta_tag'      => 'nullable|string|max:255',
            'meta_keyword'  => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status'        => 'required|in:active,inactive',
            'authentication' => 'nullable|string|max:255',
            'about'         => 'nullable|string',
            'content'       => 'nullable|string',
            'image'   => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        // Generate slug if not provided
        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadAndOptimizeImage($request->file('image'));
        }

        // Set default values
        $validated['user_id'] = Auth::id();
        $validated['status'] = $validated['status'] ?? 'active';

        $store = Stores::create($validated);

        return redirect()->route('employee.store.show', $store->id)->with('success', 'Store created successfully.');
    }

    /**
     * Show the form for editing the specified store.
     */
    public function edit($id)
    {
        $store = Stores::findOrFail($id);
        $categories = Categories::all();
        $networks = Networks::all();
        $langs = Language::all();
        
        return view('employee.stores.edit', compact('store', 'categories', 'networks', 'langs'));
    }

    /**
     * Update the specified store in storage.
     */
    public function update(Request $request, $id)
    {
        $store = Stores::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('stores')->ignore($store->id)],
            'language_id' => 'required|integer',
            'network_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',
            'top_store' => 'nullable|integer',
            'description' => 'required|string',
            'about' => 'nullable|string',
            'link' => 'required|url',
            'title' => 'nullable|string',
            'meta_keyword' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'status' => 'nullable|in:enable,disable',
            'authentication' => 'nullable|string',
            'store_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'content' => 'nullable'
        ]);
        $slug = $request->slug;
        $storeImage = $store->store_image;
        if ($request->hasFile('store_image')) {
            $file = $request->file('store_image');
            $extension = $file->getClientOriginalExtension();
            $newImageName = $slug . "." . $extension;
            $newImagePath = public_path('uploads/stores/' . $newImageName);

            if ($storeImage && $storeImage !== $newImageName) {
                $oldPath = public_path('uploads/stores/' . $storeImage);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $file->move(public_path('uploads/stores/'), $newImageName);
            if (file_exists($newImagePath)) {
                $optimizer = OptimizerChainFactory::create();
                $optimizer->optimize($newImagePath);
            }

            $storeImage = $newImageName;
        }

        $store->update([
            'name' => $request->name,
            'slug' => $slug, 
            'language_id' => $request->language_id ?? $store->language_id,
            'top_store' => $request->top_store,
            'description' => $request->description,
            'about' => $request->about ?? $store->about,
            'link' => $request->link,
            'category_id' => $request->category_id ?? $store->category_id,
            'title' => $request->title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'status' => $request->status,
            'authentication' => $request->authentication ?? 'No Auth',
            'network_id' => $request->network_id ?? $store->network_id,
            'store_image' => $storeImage,
            'content' => $request->content ?? $store->content,
            'updated_id' => Auth::id(),
        ]);

        return redirect()
            ->route('employee.store.show', $store->id)
            ->with('success', 'Store Updated Successfully');
    }

    /**
     * Display the specified store.
     */
    public function show($id)
    {
        $store = Stores::with(['language', 'category', 'network'])->findOrFail($id);
        $stores = Stores::orderByDesc('created_at')->get();
        $langs = Language::all();
        $categories = Category::all();
        $networks = Networks::all();
        $relatedStores = Stores::orderBy('name','asc')->get();
        $coupons = Coupons::where('store_id', $store->id)
            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
            ->get();

        $relatedStores = Stores::where('category_id', $store->category_id)
            ->where('id', '!=', $store->id)
            ->get();

        return view('employee.stores.store-detail', compact('store', 'coupons', 'relatedStores','stores', 'langs', 'categories', 'networks'));
    }

    /**
     * Remove the specified store from storage.
     */
 public function delete($id)
    {
        // Find the store by ID
        $store = Stores::find($id);

        if ($store) {
            // Log the store deletion attempt in the delete_store table
            DeleteStore::create([
                'store_id' => $store->id,
                'store_name' => $store->name,
                'deleted_by' => Auth::id(),

            ]);

            // Delete associated coupons with the same store name
            Coupons::where('store_id', $store->id)->delete();

            // Delete the store (soft delete if the SoftDeletes trait is used)
            $store->delete();

            return redirect()->route('employee.store.index')->with('success', 'Store and associated coupons marked for deletion.');
        }

        return redirect()->back()->with('error', 'Store not found.');
    }

    /**
     * Delete multiple selected stores.
     */
    public function deleteSelected(Request $request)
    {
        $storeIds = $request->input('selected_stores');

        if (empty($storeIds)) {
            return redirect()->back()->with('error', 'No stores selected for deletion.');
        }

        // Log each deletion
        foreach ($storeIds as $id) {
            $store = Stores::find($id);
            if ($store) {
                // Delete store image
                if ($store->store_image) {
                    $imagePath = public_path('uploads/stores/' . $store->store_image);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }

                DeleteStore::create([
                    'store_id'   => $store->id,
                    'store_name' => $store->name,
                    'deleted_by' => Auth::id(),
                ]);
                Coupons::where('store_id', $store->id)->delete();
            }
        }

        Stores::whereIn('id', $storeIds)->delete();

        return redirect()->back()->with('success', 'Selected stores deleted successfully.');
    }

    /**
     * Upload and optimize a store image.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string  The saved filename.
     */
    private function uploadAndOptimizeImage($file)
    {
        $filename = md5($file->getClientOriginalName() . time()) . '.' . $file->getClientOriginalExtension();
        $filePath = public_path('uploads/stores/') . $filename;

        // Ensure directory exists
        if (!file_exists(public_path('uploads/stores/'))) {
            mkdir(public_path('uploads/stores/'), 0755, true);
        }

        // Move the file
        $file->move(public_path('uploads/stores/'), $filename);

        // Optimize and resize
        $image = ImageManager::imagick()->read($filePath);
        $image->resize(300, 200);
        $image->resize(null, 200, function ($constraint) {
            $constraint->aspectRatio();
        });
        $image->save($filePath);

        // Optimize (compress)
        $optimizer = OptimizerChainFactory::create();
        $optimizer->optimize($filePath);

        return $filename;
    }
}