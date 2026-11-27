<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store;
use App\Models\Coupon;
use App\Models\Network;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::user()->id; // current logged‑in employee ID

        // Only fetch records created by this employee
        $stores    = Store::where('user_id', $userId)->with('user')->get();
        $coupons   = Coupon::where('user_id', $userId)->with('user')->get();
        $blogs     = Blog::where('user_id', $userId)->with('user')->get();
        $categories = Category::where('user_id', $userId)->with('user')->get();
        $networks  = Network::where('user_id', $userId)->with('user')->get();

        return view('employee.dashboard', compact('stores', 'coupons', 'blogs', 'categories', 'networks'));
    }
}