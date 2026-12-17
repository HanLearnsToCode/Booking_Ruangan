<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['building_id', 'name', 'capacity', 'description', 'status'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'facility_room');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}