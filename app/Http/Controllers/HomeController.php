<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Language;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request, $lang = null)
    {
        $languageCode = $lang ?? 'en';
        app()->setLocale($languageCode);

        $language = Language::where('code', $languageCode)->firstOrFail();

        // Top blogs for hero section
        $topblogs = Blog::where('top', 1)
            ->where('language_id', $language->id)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Featured blogs
        $featuredBlogs = Blog::where('language_id', $language->id)
            ->orderBy('top', 'desc') 
            ->take(3)
            ->get();

        // Trending blogs
        $trendingBlogs = Blog::where('language_id', $language->id)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Latest blogs
        $latestblogs = Blog::where('language_id', $language->id)
            ->orderBy('created_at', 'desc')
            ->take(9)
            ->get();

        // Category specific blogs
        $fashionBlogs = Blog::whereHas('category', function ($q) {
                $q->where('slug', 'fashion');
            })
            ->where('language_id', $language->id)
            ->latest()
            ->take(4)
            ->get();

        $GiftBlogs = Blog::whereHas('category', function ($q) {
                $q->where('slug', 'Gifts-and-Flowers');
            })
            ->where('language_id', $language->id)
            ->latest()
            ->take(4)
            ->get();
        

        return view('welcome', compact(
            'topblogs',
            'featuredBlogs',
            'trendingBlogs', 
            'latestblogs',
            'fashionBlogs',
            'GiftBlogs'
        ));
    }
    public function coupons(Request $request, $lang = null)
    {
         $languageCode = $lang ?? 'en';
        app()->setLocale($languageCode);

        // Fetch the language, or default to 404 if not found
        $language = Language::where('code', $languageCode)->firstOr(function () {
            abort(404, 'Language not found');
        });

        // Get coupons for this language
        $coupons = Coupon::with('stores')->where('language_id', $language->id)
            ->orderBy('created_at', 'desc')->paginate(10);
        return view('front-end.coupons', compact('coupons'));

    }
    public function notfound()
    {
        $Coupons  = Coupon::whereIn('id', function($query) {
        $query->select(DB::raw('MAX(id)'))
        ->from('coupons')
        ->groupBy('store');
        })
        ->orderBy('created_at', 'desc')
        ->paginate(24);
        return view('errors.404', compact('Coupons'));
    }
    public function contact($lang = null)
    {
        $languageCode = $lang ;
        app()->setLocale($languageCode);
        return view('front-end.contact', compact('Coupons'));
    }

    public function search(Request $request) {
        $query = $request->input('query');
        $store = Store::where('name', $query)->first();
        if ($store) {
        return redirect()->route('store_details', ['name' => $store->name]);
        }
        $stores = Store::where('name', 'like', "$query%")->latest()->get();

        return view('front-end.search_results', compact('stores'));
    }
    public function blog(Request $request, $lang = null)
    {
        $languageCode = $lang ?? 'en';
        app()->setLocale($languageCode);
            $language = Language::where('code', $languageCode)->firstOr(function () {
                abort(404, 'Language not found');
            });
        $blogs = Blog::orderBy('created_at', 'desc')->where('language_id', $language->id)->paginate(5);
        $updatedblog = Blog::where('language_id', $language->id)->where('updated_at', '>=', now()->subYear())->count();
        $categories = Category::limit(10)->get();

        return view('front-end.blog', compact('blogs','updatedblog', 'categories'));
    }
    public function blog_detail($lang = 'en', $slug, Request $request)
    {
        app()->setLocale($lang);
        $slug = Str::slug($slug);
        $title = ucwords(str_replace('-', ' ', $slug));
        $blog = Blog::with('language')->where('slug', $title)->first();
        if (!$blog) {
        abort(404);
        }
        if (!$blog->language) {
        return response()->json(['error' => 'No language select for this store.'], 404);
        }
        if ($lang !== $blog->language->code) {
        return redirect()->route('blog-details.withLang', [ 'lang' => $blog->language->code,
        'slug' => $slug
        ]);
        }
        $relatedblogs = Blog::where('id', '!=', $blog->id)
        ->where('category_id',$blog->category_id)
        ->where('language_id', $blog->language_id)
        ->orderByDesc('created_at')->get();

        return view('front-end.blog_details', compact('blog', 'relatedblogs'));
    }

    public function stores(Request $request , $lang = 'en')
    {
        app()->setLocale($lang);
        $language = language::where('code', $lang)->first();
        if (!$language) {
            abort(404, 'Language not found');
        }
        $letter = $request->get('letter', 'all');
        $query = Store::withCount('coupons')
                        ->where('language_id', $language->id)
                        ->orderBy('name');
        
        if ($letter && $letter !== 'all') {
            if ($letter === '#') {
                $query->whereRaw("LOWER(SUBSTRING(name, 1, 1)) NOT REGEXP '^[a-z]'");
            } else {
                $query->where('name', 'LIKE', $letter . '%');
            }
        }
        
        if ($letter === 'all') {
            $allStores = $query->get();
            
            $stores = $query->paginate(40);
            
            $storesByLetter = [];
            $totalStoresCount = $allStores->count();
            
            foreach ($allStores as $store) {
                $firstChar = strtoupper(substr($store->name, 0, 1));
                $letterKey = preg_match('/[A-Z]/', $firstChar) ? $firstChar : '#';
                
                if (!isset($storesByLetter[$letterKey])) {
                    $storesByLetter[$letterKey] = [];
                }
                
                $storesByLetter[$letterKey][] = $store;
            }
            ksort($storesByLetter);
            
            $coupons = Coupon::count();
            $updatedStores = Store::where('language_id', $language->id)
            ->where('updated_at', '>=', now()->subYear())
            ->count();
            
            return view('front-end.stores', compact('stores', 'storesByLetter', 'letter', 'totalStoresCount', 'coupons', 'updatedStores'));
        }

        $stores = $query->paginate(40);
        $storesByLetter = null;
        $coupons = Coupon::count(); // Keep this line
        $updatedStores = Store::where('language_id', $language->id)
        ->where('updated_at', '>=', now()->subYear())
        ->count();

        
        return view('front-end.stores', compact('stores', 'storesByLetter', 'letter', 'coupons', 'updatedStores'));
    }

    public function StoreDetails($lang = 'en', $slug, Request $request)
    {
        // Set the app locale to the provided language or default to 'en'
        app()->setLocale($lang);

        // Normalize the slug
        $slug = Str::slug($slug);
        $title = ucwords(str_replace('-', ' ', $slug));

        // Fetch the store by slug and eager load the language relation
        $store = Store::with('language','categories')->where('slug', $title)->first();

        if (!$store) {
            abort(404); // Store not found
        }

        // Check if the store has an associated language
        if (!$store->language) {
            return response()->json(['error' => 'No language select for this store.'], 404);
        }

        // Redirect if the language code doesn't match the store's language
        if ($lang !== $store->language->code) {
            return redirect()->route('store_details.withLang', [
                'lang' => $store->language->code,
                'slug' => $slug
            ]);
        }

        // Sorting and fetching coupons
        $sort = $request->query('sort', 'all');
        if ($sort === 'codes') {
            $coupons = Coupon::where('store_id', $store->id)
                            ->whereNotNull('code')
                            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
                            ->where('language_id', $store->language_id)
                            ->get();
        } elseif ($sort === 'deals') {
            $coupons = Coupon::where('store_id', $store->id)
                            ->whereNull('code')
                            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
                            ->where('language_id', $store->language_id)
                            ->get();
        } else {
            $coupons = Coupon::where('store_id', $store->id)
                            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
                            ->get();
        }

        // Count the number of codes and deals
        $codeCount = Coupon::where('store_id', $store->id)
                            ->whereNotNull('code')
                            ->where('language_id', $store->language_id)
                            ->count();
        $dealCount = Coupon::where('store_id', $store->id)
                            ->whereNull('code')
                            ->where('language_id', $store->language_id)
                            ->count();

        // Fetch related stores based on the same category
        $relatedStores = Store::where('category_id', $store->categories->id)
                            ->where('id', '!=', $store->id)
                            ->where('language_id', $store->language_id)
                            ->get();
         $relatedblogs = Blog::where('store_id', $store->id)
                            ->where('language_id', $store->language_id)
                            ->get();    

        return view('front-end.store_details', compact('store', 'coupons', 'relatedStores', 'codeCount', 'dealCount', 'relatedblogs'));
    }
    public function categories(Request $request, $lang = null)
    {
    $categories = Category::all();
    return view('front-end.categories', compact('categories', ));
    }
    public function viewcategory($name) {
        $slug = Str::slug($name);
        $title = ucwords(str_replace('-', ' ', $slug));
        $category = Category::where('slug', $title)->first();
        if (!$category) {
            return redirect('404');
        }
     $stores = Store::where('category_id', $category->id)->orderBy('created_at','desc')->paginate(10);
     $blogs = Blog::where('category_id', $category->id)->orderBy('created_at','desc')->paginate(10);
     $explorecategories = Category::inRandomOrder()->limit(10)->get();
     return view('front-end.related_category', compact('category', 'stores', 'explorecategories', 'blogs'));
    }
}
