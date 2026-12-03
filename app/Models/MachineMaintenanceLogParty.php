<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineMaintenanceLogParty extends Model
{
    protected $table = 'b0156_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'since_on', 'balance_due', 'renewal_on'];

    protected $casts = ['since_on' => 'date', 'balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
