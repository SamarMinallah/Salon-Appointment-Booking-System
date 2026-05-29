<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class staff extends Model
{
     protected $table = 'staffs';
    public function services()
{
    return $this->belongsToMany(
        Service::class,
        'service_staff',
        'staff_id',
        'service_id'
    );
}
}
