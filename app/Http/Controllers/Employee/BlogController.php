<?php

namespace App\Http\Controllers\Employee;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Language;
use App\Models\Store;
use DOMDocument;
use DOMElement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class BlogController extends Controller
{
    /**
     * Public disk root:  storage/app/public
     * Cover + inline images all live under: storage/app/public/blogs
     */
    private const DISK      = 'public';
    private const IMAGE_DIR = 'blogs';

    /* ------------------------------------------------------------------ */
    /* CRUD                                                               */
    /* ------------------------------------------------------------------ */

    public function checkSlug(Request $request): JsonResponse
    {
        return response()->json([
            'exists' => Blog::where('slug', $request->slug)->exists(),
        ]);
    }

    public function index(): View
    {
        $blogs = Blog::with('language', 'category', 'store', 'user', 'updated_by')
            ->orderByDesc('created_at')
            ->get();

        return view('employee.blog.index', compact('blogs'));
    }

    public function create(): View
    {
        return view('employee.blog.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'            => 'required|string',
            'slug'             => 'required|string|max:255|unique:blogs,slug',
            'content'          => 'required|string',
            'image'            => 'required|image|mimes:jpeg,png,jpg,gif',
            'meta_title'       => 'nullable|string|max:355',
            'meta_description' => 'nullable|string|max:555',
            'meta_keyword'     => 'nullable|string|max:355',
            'top'              => 'nullable|integer',
            'category_id'      => 'nullable|integer',
            'language_id'      => 'required|integer',
            'store_id'         => 'required|integer',
            'status'           => 'nullable|string|in:enable,disabled',
        ]);

        $slug = $request->input('slug');

        $blog = new Blog();
        $blog->fill([
            'name'            => $request->input('name'),
            'slug'             => $slug,
            'image'            => $this->uploadImage($request->file('image'), $slug),
            'meta_title'       => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keyword'     => $request->input('meta_keyword'),
            'top'              => $request->input('top'),
            'category_id'      => $request->input('category_id'),
            'language_id'      => $request->input('language_id'),
            'store_id'         => $request->input('store_id'),
            'status'           => $request->input('status'),
            'user_id'          => Auth::id(),
        ]);

        $blog->content = $this->processContentImages($request->input('content'));
        $blog->save();

        return redirect()
            ->route('employee.blog.show', ['id' => $blog->id])
            ->with('success', 'Blog created successfully.');
    }

    public function show($id): View
    {
        $blog = Blog::findOrFail($id);

        return view('employee.blog.show', compact('blog'));
    }

    public function edit($id): View
    {
        $blog = Blog::with('language', 'category', 'store', 'user', 'updated_by')
            ->findOrFail($id);

        return view('employee.blog.edit', ['blog' => $blog] + $this->formData());
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'name'            => 'required',
            'slug'             => 'required|string|max:255|unique:blogs,slug,' . $id,
            'content'          => 'required|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'meta_title'       => 'nullable|string|max:355',
            'meta_description' => 'nullable|string|max:555',
            'meta_keyword'     => 'nullable|string|max:355',
            'top'              => 'nullable|integer',
            'category_id'      => 'nullable|integer',
            'language_id'      => 'nullable|integer',
            'store_id'         => 'nullable|integer',
            'status'           => 'nullable|string|in:enable,disabled',
        ]);

        $blog = Blog::findOrFail($id);
        $slug = $request->input('slug');

        // Upload new image FIRST → delete old only if upload succeeded.
        if ($request->hasFile('image')) {
            $newImage = $this->uploadImage($request->file('image'), $slug);
            $this->deleteImage($blog->image);
            $blog->image = $newImage;
        }

        $blog->fill([
            'name'            => $request->input('name'),
            'slug'             => $slug,
            'meta_title'       => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keyword'     => $request->input('meta_keyword'),
            'top'              => $request->input('top'),
            'category_id'      => $request->input('category_id', $blog->category_id),
            'language_id'      => $request->input('language_id', $blog->language_id),
            'store_id'         => $request->input('store_id', $blog->store_id),
            'status'           => $request->input('status', $blog->status),
            'updated_id'       => Auth::id(),
        ]);

        $blog->content = $this->processContentImages($request->input('content'));
        $blog->save();

        return redirect()
            ->route('employee.blog.show', ['id' => $id])
            ->with('success', 'Blog updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $blog = Blog::findOrFail($id);
        $this->deleteImage($blog->image);
        $blog->delete();

        return redirect()
            ->route('employee.blog.index')
            ->with('success', 'Blog deleted successfully.');
    }

    public function deleteSelected(Request $request): RedirectResponse
    {
        return $this->deleteMany($request->input('selected_blogs', []));
    }

    public function bulkDelete(Request $request): RedirectResponse
    {
        return $this->deleteMany($request->input('selected_blogs', []));
    }

    /* ------------------------------------------------------------------ */
    /* Helpers                                                            */
    /* ------------------------------------------------------------------ */

    private function formData(): array
    {
        return [
            'langs'      => Language::all(),
            'categories' => Category::all(),
            'stores'     => Store::orderByDesc('created_at')->get(),
        ];
    }

    private function deleteMany(array $ids): RedirectResponse
    {
        if (empty($ids)) {
            return back()->with('error', 'No blog entries selected for deletion.');
        }

        Blog::whereIn('id', $ids)->get()->each(function (Blog $blog) {
            $this->deleteImage($blog->image);
            $blog->delete();
        });

        return back()->with('success', 'Selected blog entries deleted successfully.');
    }

    /**
     * Store a cover image on the public disk.
     *
     * @return string|null  The filename only (e.g. "my-post_1700000001.jpg"),
     *                      which is what gets saved in `blogs.image`.
     */
    private function uploadImage(?UploadedFile $file, string $slug): ?string
    {
        if (!$file) {
            return null;
        }

        $fileName = Str::slug($slug)
                  . '_' . time()
                  . '.' . strtolower($file->getClientOriginalExtension());

        // storage/app/public/blogs/<fileName>
        Storage::disk(self::DISK)->putFileAs(self::IMAGE_DIR, $file, $fileName);

        $this->optimizeImage(self::IMAGE_DIR . '/' . $fileName);

        return $fileName;
    }

    /**
     * @param string|null $fileName  Filename stored in DB (no folder).
     */
    private function deleteImage(?string $fileName): void
    {
        if (!$fileName) {
            return;
        }

        $path = self::IMAGE_DIR . '/' . ltrim($fileName, '/');

        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    private function optimizeImage(string $relativePath): void
    {
        $absolute = Storage::disk(self::DISK)->path($relativePath);

        if (is_file($absolute)) {
            OptimizerChainFactory::create()->optimize($absolute);
        }
    }

    /**
     * Extract base64 <img> tags from CKEditor content, store them on disk,
     * and rewrite their src to the public URL.
     */
    private function processContentImages(string $content): string
    {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="UTF-8">' . $content,
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();

        /** @var DOMElement $img */
        foreach ($dom->getElementsByTagName('img') as $img) {
            $src = $img->getAttribute('src');

            if (!str_starts_with($src, 'data:image/')) {
                continue;
            }

            [$meta, $data] = array_pad(explode(',', $src, 2), 2, null);

            if (!$data) {
                continue;
            }

            $type   = explode('/', explode(';', $meta)[0])[1] ?? 'png';
            $binary = base64_decode($data);

            $fileName = Str::random(10) . '.' . $type;
            $path     = self::IMAGE_DIR . '/' . $fileName;

            Storage::disk(self::DISK)->put($path, $binary);
            $this->optimizeImage($path);

            $img->setAttribute('src', Storage::disk(self::DISK)->url($path));
        }

        return $dom->saveHTML();
    }
}