<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\ImageManager;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class LanguageController extends Controller
{
    /**
     * storage/app/public/flag/<slug-of-name>.<ext>
     * public URL: /storage/flag/<slug-of-name>.<ext>
     */
    private const DISK      = 'public';
    private const IMAGE_DIR = 'flag';

    public function index(): View
    {
        $languages = Language::all();

        return view('admin.language.index', compact('languages'));
    }

    public function create(): View
    {
        return view('admin.language.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10',
            'flag' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        Language::create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'flag' => $this->uploadFlag(
                $request->file('flag'),
                $validated['name'],
                $validated['code']
            ),
        ]);

        return redirect()->back()->with('success', 'Language created successfully');
    }

    public function edit($id): View
    {
        $language = Language::findOrFail($id);

        return view('admin.language.edit', compact('language'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $language = Language::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10',
            'flag' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // Replace flag only when a new file is uploaded.
        if ($request->hasFile('flag')) {
            $oldFile = $language->flag ? basename($language->flag) : null;

            // Upload FIRST (may overwrite the old file if the name is unchanged).
            $newFile = $this->uploadFlag(
                $request->file('flag'),
                $validated['name'],
                $validated['code']
            );

            // Only delete if the filename changed — otherwise we'd wipe the
            // file we just wrote.
            if ($oldFile && $newFile && $oldFile !== $newFile) {
                $this->deleteFlag($oldFile);
            }

            $language->flag = $newFile;
        }

        $language->name = $validated['name'];
        $language->code = $validated['code'];
        $language->save();

        return redirect()->route('admin.lang.index')->with('success', 'Language Updated Successfully');
    }

    public function delete($id): RedirectResponse
    {
        $language = Language::findOrFail($id);
        $this->deleteFlag($language->flag);
        $language->delete();

        return redirect()->back()->with('success', 'Language Deleted Successfully');
    }

    /* ------------------------------------------------------------------ */
    /* Flag helpers                                                       */
    /* ------------------------------------------------------------------ */

    /**
     * Store a flag image on the public disk and return the filename only.
     * Filename = slug(name) + original extension, e.g. "english.png".
     */
    private function uploadFlag(?UploadedFile $file, string $name, string $code = ''): ?string
    {
        if (!$file) {
            return null;
        }

        $ext = strtolower(
            $file->getClientOriginalExtension() ?: $file->extension() ?: 'png'
        );

        $fileName = $this->buildFileName($name, $code, $ext);

        Storage::disk(self::DISK)->putFileAs(self::IMAGE_DIR, $file, $fileName);

        $path = self::IMAGE_DIR . '/' . $fileName;

        // SVG can't go through Intervention/Imagick safely — optimizer only
        if ($ext !== 'svg') {
            $this->resizeFlag($path);
        }

        $this->optimizeFlag($path);

        return $fileName;
    }

    /**
     * Deterministic filename derived from the language name.
     * Falls back to the code, then to a random slug, if the name
     * slugifies to an empty string (e.g. all-Arabic names).
     */
    private function buildFileName(string $name, string $code, string $ext): string
    {
        $base = Str::slug($name);

        if ($base === '') {
            $base = Str::slug($code);
        }

        if ($base === '') {
            $base = 'lang_' . Str::random(6);
        }

        return $base . '.' . $ext;
    }

    private function deleteFlag(?string $fileName): void
    {
        if (!$fileName) {
            return;
        }

        // Tolerate old DB values that include the folder prefix.
        $path = self::IMAGE_DIR . '/' . basename($fileName);

        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    private function resizeFlag(string $relativePath): void
    {
        $absolute = Storage::disk(self::DISK)->path($relativePath);

        if (!is_file($absolute)) {
            return;
        }

        try {
            $image = ImageManager::imagick()->read($absolute);

            // Flags should stay small — cap width at 256px, never upscale.
            if ($image->width() > 256) {
                $image->scale(width: 256);
                $image->save($absolute);
            }
        } catch (\Throwable $e) {
            Log::warning('Flag resize failed: ' . $e->getMessage(), [
                'path' => $relativePath,
            ]);
        }
    }

    private function optimizeFlag(string $relativePath): void
    {
        $absolute = Storage::disk(self::DISK)->path($relativePath);

        if (is_file($absolute)) {
            OptimizerChainFactory::create()->optimize($absolute);
        }
    }
}