<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioImage extends Model
{
    public const TYPE_BEFORE = 'before';
    public const TYPE_AFTER = 'after';

    protected $fillable = [
        'portfolio_id',
        'image_path',
        'type',
        'is_cover',
        'order_number',
    ];

    protected function casts(): array
    {
        return [
            'is_cover' => 'boolean',
            'order_number' => 'integer',
        ];
    }

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class);
    }
}