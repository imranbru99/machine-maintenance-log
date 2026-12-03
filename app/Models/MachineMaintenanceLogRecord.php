<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineMaintenanceLogRecord extends Model
{
    protected $table = 'b0156_record';

    protected $fillable = ['asset_code', 'fault_title', 'reported_on', 'batch_code', 'released', 'handler_name'];

    protected $casts = ['reported_on' => 'date', 'released' => 'boolean'];
}
