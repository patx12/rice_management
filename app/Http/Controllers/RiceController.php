<?php
namespace App\Http\Controllers;
use App\Models\Rice;
use Illuminate\Http\Request;

class RiceController extends Controller {
    public function index() {
        $rices = Rice::all();
        return view('rice.index', compact('rices'));
    }
    public function create() {
        return view('rice.create');
    }
    public function store(Request $request) {
        $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);
        Rice::create($request->all());
        return redirect()->route('rice.index')->with('success', 'Rice added!');
    }
    public function edit(Rice $rice) {
        return view('rice.edit', compact('rice'));
    }
    public function update(Request $request, Rice $rice) {
        $rice->update($request->all());
        return redirect()->route('rice.index')->with('success', 'Rice updated!');
    }
    public function destroy(Rice $rice) {
        $rice->delete();
        return redirect()->route('rice.index')->with('success', 'Rice deleted!');
    }
}