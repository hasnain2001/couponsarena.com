<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Network;

class NetworksController extends Controller
{
    public function index() {
        $networks = Network::all();
        return view('admin.networks.index', compact('networks'));
    }

    public function create() {
        return view('admin.networks.create');
    }

    public function store(Request $request) {

        Network::create([
            'title' => $request->title,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Network Created Successfully');
    }

    public function edit($id) {
        $networks = Network::find($id);
        return view('admin.networks.edit', compact('networks'));
    }

    public function update(Request $request, $id) {
        $networks = Network::find($id);

        $networks->update([
            'title' => $request->title,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Network Updated Successfully');
    }

    public function delete($id) {
        Network::find($id)->delete();
        return redirect()->back()->with('success', 'Network Deleted Successfully');
    }
}
