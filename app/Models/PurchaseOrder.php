<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class PurchaseOrder extends Model
{
    public const STATUSES = ['draft' => 'Draf', 'ordered' => 'Dipesan', 'received' => 'Diterima', 'cancelled' => 'Dibatalkan'];
    public const TONES = ['draft' => 'neutral', 'ordered' => 'warn', 'received' => 'ok', 'cancelled' => 'danger'];

    protected $fillable = ['supplier_id', 'user_id', 'status', 'expected_at', 'received_at', 'note', 'created_at'];

    protected function casts(): array
    {
        return ['expected_at' => 'date', 'received_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (PurchaseOrder $po) {
            $year = now()->year;
            $n = static::where('code', 'like', "PO-$year-%")->count() + 1;
            $po->code = sprintf('PO-%d-%03d', $year, $n);
        });
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function total(): int
    {
        return $this->items->sum(fn ($i) => $i->qty * $i->cost);
    }

    /** Receiving books every line into stock and updates the product cost. */
    public function receive(User $user, $at = null): void
    {
        DB::transaction(function () use ($user, $at) {
            foreach ($this->items()->with('product')->get() as $line) {
                $line->product->move('in', $line->qty, $user, $this->code, 'Penerimaan '.$this->supplier->name, $at);
                $line->product->forceFill(['cost' => $line->cost])->save();
            }
            $this->update(['status' => 'received', 'received_at' => $at ?? now()]);
        });
    }
}
