<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'customer_name', 'transaction_date', 'total', 'note'])]
class Transaction extends Model
{
    /** @use HasFactory<\Database\Factories\TransactionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
        ];
    }

    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /** Contoh: TRX-001 */
    public function code(): string
    {
        return 'TRX-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    /** Contoh: 13 Nov 2026 */
    public function dateLabel(): string
    {
        $date = $this->transaction_date;

        return $date->day.' '.self::MONTHS[$date->month - 1].' '.$date->year;
    }

    public function totalRupiah(): string
    {
        return 'Rp'.number_format($this->total, 0, ',', '.');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
