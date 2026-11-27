<?php

namespace App\Http\Controllers\Employee;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupons;
use App\Models\Language;
use App\Models\Stores;
use Livewire\Attributes\Validate;
use Illuminate\Support\Str;

class CouponsController extends Controller
{

    public function index(Request $request)
    {
        // Count total coupons (for dashboard or stats)
        $coupon_count = Coupons::count();

        // Handle AJAX request
        if ($request->ajax()) {

            $storeId = $request->input('store_id');

            $couponsQuery = Coupons::query();

            if (!empty($storeId)) {
                $couponsQuery->where('store_id', $storeId);
            }

            $coupons = $couponsQuery
                ->orderBy('store_id', 'asc')
                ->orderByRaw('CAST(`order` AS SIGNED) ASC')
                ->limit(100)
                ->get();

            return response()->json([
                'coupons' => $coupons,
                'coupon_count' => $coupon_count
            ]);
        }

        // For normal page load
        $couponstore = Coupons::select('store_id')->distinct()->get();
        $selectedCoupon = $request->input('store_id');

        $productsQuery = Coupons::query();

        if (!empty($selectedCoupon)) {
            $productsQuery->where('store_id', $selectedCoupon);
        }

        $coupons = $productsQuery
            ->orderBy('store_id', 'asc')
            ->orderByRaw('CAST(`order` AS SIGNED) ASC')
            ->limit(100)
            ->get();

        return view('employee.coupons.index', compact(
            'coupons',
            'couponstore',
            'selectedCoupon',
            'coupon_count'
        ));
    }

    public function create() {
        $stores = Stores::all();
        $langs = Language::all();
        return view('employee.coupons.create', compact('stores','langs'));
    }

    public function store(Request $request) {
        // Define validation rules
        $request->validate([
            'name' => 'required|string|max:255',
            'language_id' =>'nullable|integer',
            'description' => 'nullable|string|max:1000',
            'code' => 'nullable|string|max:100',
            'destination_url' => 'nullable|url',
            'ending_date' => 'nullable|date|after_or_equal:today',
            'authentication' => 'nullable|array',
            'authentication.*' => 'string',
            'store_id' => 'nullable|integer',
            'top_coupons' => 'nullable|integer|min:0',


        ]);

        // Create coupon using validated data
        Coupons::create([
            'name' => $request->name,
            'language_id' => $request->input('language_id'),
            'description' => $request->description,
            'code' => $request->code,
            'destination_url' => $request->destination_url,
            'ending_date' => $request->ending_date,
            'status' => $request->status,
            'authentication' => isset($request->authentication) ? json_encode($request->authentication) : "No Auth",
            'store_id' => $request->store_id,
            'top_coupons' => $request->top_coupons,
        ]);

       return redirect()->back()->withInput()->with(['success' => 'Coupon created Successfully!', 'show_modal' => true]);
    }


    public function edit($id) {
        $coupons = Coupons::find($id);
        $stores = Stores::all();
        $langs = Language::all();
        return view('employee.coupons.edit', compact('coupons', 'stores', 'langs'));
    }

    public function update(Request $request, $id) {
        // Find the coupon by its ID
        $coupons = Coupons::find($id);

        // Define validation rules
        $request->validate([
            'name' => 'required|string|max:255',
            'language_id' => 'nullable|integer',
            'description' => 'nullable|string|max:1000',
            'code' => 'nullable|string|max:100',
            'destination_url' => 'nullable',
            'ending_date' => 'nullable|date|after_or_equal:today',
            'authentication' => 'nullable|array',
            'authentication.*' => 'string',
            'store_id' => 'nullable|string|max:255', 
            'top_coupons' => 'nullable|integer|min:0',
        ]);
        $coupons->update([
            'name' => $request->name,
            'language_id' => $request->input('language_id', $coupons->language_id),
            'description' => $request->description,
            'code' => $request->code,
            'destination_url' => $request->destination_url,
            'ending_date' => $request->ending_date,
            'status' => $request->status,
            'authentication' => isset($request->authentication) ? json_encode($request->authentication) : "No Auth",
            'store_id' => $request->input('store_id', $coupons->store_id),
            'top_coupons' => $request->top_coupons,
        ]);
      if ($request->filled('ending_date')) {
            Coupons::where('store_id', $coupons->store_id)
                ->update([
                    'ending_date' => $request->ending_date,
                ]);
        }
        $store = Stores::where('id', $coupons->store_id)->first();
        if ($store) {
            $url = route('employee.store.show',$store->id);
            return redirect($url)->with('success', 'Coupon Updated Successfully');
        }

        return redirect()->back()->with('error', 'Store not found.');

    }


    public function delete($id) {
        Coupons::find($id)->delete();
        return redirect()->back()->with('success', 'Coupon Deleted Successfully');
    }

public function deleteSelected(Request $request)
{
    $couponIds = $request->input('selected_coupons');

    if ($couponIds) {
        Coupons::whereIn('id', $couponIds)->delete();
        return redirect()->back()->with('success', 'Selected coupons deleted successfully');
    } else {
        return redirect()->back()->with('error', 'No coupons selected for deletion');
    }
}

public function openCoupon($couponId)
{
    $coupon = Coupons::find($couponId);
    if ($coupon) {
        // Increment click count
        $coupon->clicks++;
        $coupon->save();

        // Assuming you have a route named 'store.detail' that shows the store detail page
        return redirect()->route('store.detail', ['id' => $coupon->store_id]);
    }
    // Handle case where coupon is not found
    return redirect()->back()->with('error', 'Coupon not found.');
}

public function updateClicks(Request $request)
{
    $couponId = $request->input('coupon_id');
    $coupon = Coupons::find($couponId);
    if ($coupon) {
        $coupon->clicks++;
        $coupon->save();
        return redirect()->back()->with('success', 'Coupon Click added');
    }
    return response()->json(['success' => false, 'message' => 'Coupon not found.']);
}


public function updateOrder(Request $request)
{
    try {
        $orderData = $request->order;

        // Loop through the order data and update the order column for each coupon
        foreach ($orderData as $order) {
            $coupon = Coupons::find($order['id']);
            $coupon->order = $order['position'];
            $coupon->save();
        }

        return response()->json(['status' => 'success', 'message' => 'Update Successfully.']);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

}
