<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('room.building')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('peminjam.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $rooms = Room::with(['building', 'facilities'])
            ->where('status', 'tersedia')
            ->orderBy('name')
            ->get();

        return view('peminjam.bookings.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'purpose' => 'required|string|max:255',
        ]);

        $room = Room::findOrFail($data['room_id']);
        if ($room->status !== 'tersedia') {
            return back()->withInput()->with('error', __('Ruangan sedang tidak tersedia.'));
        }

        if (Booking::hasConflict($data['room_id'], $data['booking_date'], $data['start_time'], $data['end_time'])) {
            return back()->withInput()->with('error', __('Ruangan sudah dipesan pada jam tersebut. Silakan pilih jam lain.'));
        }

        Booking::create($data + [
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', __('Pengajuan berhasil dikirim. Menunggu persetujuan petugas.'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== auth()->id() || $booking->status !== 'pending') {
            return back()->with('error', __('Pengajuan ini tidak bisa dibatalkan.'));
        }

        $booking->update(['status' => 'dibatalkan']);

        return back()->with('success', __('Pengajuan berhasil dibatalkan.'));
    }
}