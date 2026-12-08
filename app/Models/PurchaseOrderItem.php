<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrderItem extends Model
{
    protected $fillable = ['product_id', 'qty', 'cost'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
