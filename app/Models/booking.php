<?php

namespace App\Models;
use App\Models\Appointment;

use Illuminate\Database\Eloquent\Model;

class bookings extends Model
{
    public function Appointment(){
        return $this->belongToMany(Appointment::class);
    }
}
