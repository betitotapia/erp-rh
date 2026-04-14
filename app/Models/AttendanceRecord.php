<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    protected $fillable = [
    'employee_id',
    'device_uid',
    'device_sn',
    'type',
    'registered_at',
    'source',
    'photo_path',
    'device_ip',
    'ip_address',
    'user_agent',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
