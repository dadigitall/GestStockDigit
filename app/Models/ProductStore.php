<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductStore extends Model
{
    protected $table = 'product_store';

    protected $fillable = [
        'product_id',
        'store_id',
        'stock_quantity',
        'reserved_stock',
        'damaged_stock',
        'blocked_stock',
        'min_stock',
        'max_stock',
        'is_sellable',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stock_quantity' => 'decimal:2',
            'reserved_stock' => 'decimal:2',
            'damaged_stock' => 'decimal:2',
            'blocked_stock' => 'decimal:2',
            'min_stock' => 'decimal:2',
            'max_stock' => 'decimal:2',
            'is_sellable' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
