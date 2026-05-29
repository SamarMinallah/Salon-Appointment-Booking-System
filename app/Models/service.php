<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class service extends Model
{
    protected $table = 'services';
public function staff()
{
    return $this->belongsToMany(
        Staff::class,
        'service_staff',
        'service_id',
        'staff_id'
    );
}
}
