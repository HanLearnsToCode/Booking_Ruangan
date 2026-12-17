<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function index()
    {
        $buildings = Building::withCount('rooms')->latest()->paginate(10);
        return view('admin.buildings.index', compact('buildings'));
    }

    public function create()
    {
        return view('admin.buildings.form', ['building' => new Building]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
        ]);
        Building::create($data);
        return redirect()->route('admin.buildings.index')->with('success', __('Gedung berhasil ditambahkan.'));
    }

    public function edit(Building $building)
    {
        return view('admin.buildings.form', compact('building'));
    }

    public function update(Request $request, Building $building)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
        ]);
        $building->update($data);
        return redirect()->route('admin.buildings.index')->with('success', __('Gedung berhasil diperbarui.'));
    }

    public function destroy(Building $building)
    {
        $building->delete();
        return redirect()->route('admin.buildings.index')->with('success', __('Gedung berhasil dihapus.'));
    }
}