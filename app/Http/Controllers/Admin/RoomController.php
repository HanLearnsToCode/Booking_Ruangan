<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    private function rules(): array
    {
        return [
            'building_id' => 'required|exists:buildings,id',
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'status' => 'required|in:tersedia,tidak tersedia',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id',
        ];
    }

    public function index()
    {
        $rooms = Room::with(['building', 'facilities'])->latest()->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.form', [
            'room' => new Room,
            'buildings' => Building::orderBy('name')->get(),
            'facilities' => Facility::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $room = Room::create(collect($data)->except('facilities')->all());
        $room->facilities()->sync($data['facilities'] ?? []);
        return redirect()->route('admin.rooms.index')->with('success', __('Ruangan berhasil ditambahkan.'));
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.form', [
            'room' => $room,
            'buildings' => Building::orderBy('name')->get(),
            'facilities' => Facility::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate($this->rules());
        $room->update(collect($data)->except('facilities')->all());
        $room->facilities()->sync($data['facilities'] ?? []);
        return redirect()->route('admin.rooms.index')->with('success', __('Ruangan berhasil diperbarui.'));
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', __('Ruangan berhasil dihapus.'));
    }
}