<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineMaintenanceLogCash extends Model
{
    protected $table = 'b0156_cash';

    protected $fillable = ['money_title', 'method_name', 'money_state', 'chase_on', 'currency_code', 'approved_flag'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean'];
}
