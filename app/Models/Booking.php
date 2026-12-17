<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'room_id', 'approved_by', 'booking_date',
        'start_time', 'end_time', 'purpose', 'status', 'reject_reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public static function hasConflict($roomId, $date, $start, $end, $ignoreId = null): bool
{
    return static::where('room_id', $roomId)
        ->whereDate('booking_date', $date)
        ->where('status', 'disetujui')
        ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
        ->where('start_time', '<', $end)
        ->where('end_time', '>', $start)
        ->exists();
}
}