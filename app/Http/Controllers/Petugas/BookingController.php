<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'room.building'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.bookings.index', compact('bookings'));
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', __('Pengajuan ini sudah diproses.'));
        }

        if (Booking::hasConflict($booking->room_id, $booking->booking_date, $booking->start_time, $booking->end_time, $booking->id)) {
            return back()->with('error', __('Tidak bisa disetujui: jadwal bentrok dengan peminjaman lain yang sudah disetujui.'));
        }

        $booking->update([
            'status' => 'disetujui',
            'approved_by' => auth()->id(),
            'reject_reason' => null,
        ]);

        return back()->with('success', __('Pengajuan disetujui.'));
    }

    public function reject(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'reject_reason' => 'required|string|max:255',
        ]);

        if ($booking->status !== 'pending') {
            return back()->with('error', __('Pengajuan ini sudah diproses.'));
        }

        $booking->update([
            'status' => 'ditolak',
            'approved_by' => auth()->id(),
            'reject_reason' => $data['reject_reason'],
        ]);

        return back()->with('success', __('Pengajuan ditolak.'));
    }
}