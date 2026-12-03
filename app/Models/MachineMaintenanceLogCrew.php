<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineMaintenanceLogCrew extends Model
{
    protected $table = 'b0156_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'phone_no', 'active_crew', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
