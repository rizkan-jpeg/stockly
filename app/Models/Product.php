<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Product extends Model
{
    public const CATEGORIES = ['Minuman', 'Makanan ringan', 'Bahan pokok', 'Kebersihan', 'Perawatan diri', 'Alat tulis'];
    public const UNITS = ['pcs', 'dus', 'pak', 'botol', 'kg', 'liter'];

    protected $fillable = ['sku', 'name', 'category', 'unit', 'supplier_id', 'cost', 'price', 'min_stock', 'location'];

    public function getRouteKeyName(): string
    {
        return 'sku';
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest()->latest('id');
    }

    public function scopeLow($q)
    {
        return $q->whereColumn('stock', '<=', 'min_stock');
    }

    public function isLow(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function level(): string
    {
        return $this->stock === 0 ? 'empty' : ($this->isLow() ? 'low' : 'ok');
    }

    /**
     * Record a stock movement atomically. "in"/"out" take a positive quantity;
     * "adjust" takes the counted stock and records the difference.
     */
    public function move(string $type, int $qty, User $user, ?string $reference = null, ?string $note = null, $at = null): StockMovement
    {
        return DB::transaction(function () use ($type, $qty, $user, $reference, $note, $at) {
            $fresh = static::whereKey($this->id)->lockForUpdate()->first();
            $delta = match ($type) {
                'in' => $qty,
                'out' => -$qty,
                'adjust' => $qty - $fresh->stock,
            };
            if ($fresh->stock + $delta < 0) {
                throw ValidationException::withMessages(['qty' => "Stok {$fresh->name} hanya {$fresh->stock} {$fresh->unit}."]);
            }
            if ($delta === 0 && $type !== 'adjust') {
                throw ValidationException::withMessages(['qty' => 'Jumlah tidak boleh nol.']);
            }
            $fresh->forceFill(['stock' => $fresh->stock + $delta])->save();
            $this->stock = $fresh->stock;

            return $this->movements()->create([
                'user_id' => $user->id, 'type' => $type, 'qty' => $delta, 'stock_after' => $fresh->stock,
                'reference' => $reference, 'note' => $note, 'created_at' => $at ?? now(), 'updated_at' => $at ?? now(),
            ]);
        });
    }
}
