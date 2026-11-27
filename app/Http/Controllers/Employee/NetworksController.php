<?php

namespace App\Http\Controllers\Employee;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Networks;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class NetworksController extends Controller
{
    public function index() {
        $networks = Networks::all();
        return view('employee.networks.index', compact('networks'));
    }

    public function create() {
        return view('employee.networks.create');
    }

    public function store(Request $request) {

        Networks::create([
            'title' => $request->title,
            'status' => $request->status,
            'user_id' => Auth::user()->id,
            
            
        ]);

        return redirect()->back()->with('success', 'Network Created Successfully');
    }

    public function edit($id) {
        $networks = Networks::find($id);
        return view('employee.networks.edit', compact('networks'));
    }

    public function update(Request $request, $id) {
        $networks = Networks::find($id);

        $networks->update([
            'title' => $request->title,
            'status' => $request->status,
            'updated_id' => Auth::user()->id,
        ]);

        return redirect()->route('employee.network.index')->with('success', 'Network Updated Successfully');
    }

    public function delete($id) {
        Networks::find($id)->delete();
        return redirect()->back()->with('success', 'Network Deleted Successfully');
    }
}
