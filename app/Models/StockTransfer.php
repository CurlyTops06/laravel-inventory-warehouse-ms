<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockTransfer extends Model
{
    protected $fillable = ['from_warehouse_id', 'to_warehouse_id', 'transfer_date', 'transferred_by', 'status',];
    public function items(): HasMany
    {
        return $this->hasMany(StockTransferItem::class);
    }
}
