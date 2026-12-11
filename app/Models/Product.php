<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'name', 'price', 'stock', 'unit', 'description', 'photo'])]
class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    /** Format harga sesuai Figma, contoh: Rp25.000 */
    public function rupiah(): string
    {
        return 'Rp'.number_format($this->price, 0, ',', '.');
    }

    /** Contoh: 24 unit */
    public function stockLabel(): string
    {
        return $this->stock.' '.($this->unit ?: 'unit');
    }

    /** Pencarian nama dan filter kategori untuk katalog (P03, P04). */
    public function scopeFilter(Builder $query, ?string $search = null, ?int $categoryId = null): Builder
    {
        return $query
            ->when($search, fn (Builder $q) => $q->where('name', 'like', '%'.$search.'%'))
            ->when($categoryId, fn (Builder $q) => $q->where('category_id', $categoryId));
    }
}
