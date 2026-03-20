<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'admin_id',
        'vehicle_id',
        'driver_id',
        'approver_1_id',
        'approver_2_id',
        'start_date',
        'status_1',
        'status_2',
    ];

    public function vehicle() {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver() {
        return $this->belongsTo(User::class, 'driver_id');
    }
}