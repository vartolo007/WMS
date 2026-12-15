<?php

namespace App\Models;

use Database\Factories\MovementItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One line of a movement. No company_id: it is always reached through its Movement (ARCHITECTURE 5.2).
 */
class MovementItem extends Model
{
    /** @use HasFactory<MovementItemFactory> */
    use HasFactory;

    protected $fillable = [
        'movement_id',
        'product_id',
        'quantity',
        'unit_price',
        'line_total',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function movement(): BelongsTo
    {
        return $this->belongsTo(Movement::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
