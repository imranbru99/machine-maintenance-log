<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineMaintenanceLogSupply extends Model
{
    protected $table = 'b0156_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'preferred', 'quality_ok', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
