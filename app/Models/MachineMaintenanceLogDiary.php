<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineMaintenanceLogDiary extends Model
{
    protected $table = 'b0156_diary';

    protected $fillable = ['location_name', 'closed_flag', 'attachment_ref', 'cost_impact', 'happened_on', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
