<?php

namespace App\Models;
use App\Models\booking;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [

        'customer_name',

        'phone_number',

        'staff_id',

        'appointment_date',

        'appointment_time',

        'notes',

        'status'
    ];

    /*
    Services
    */

    public function services()
    {
        return $this->belongsToMany(Service::class);
    }

    /*
    Staff
    */

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
    public function booking(){
        return $this->belongsToMany(booking::class);
    }
}