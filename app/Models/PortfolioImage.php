<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    protected $appends = ['url'];

    protected function casts(): array
    {
        return [
            'is_cover' => 'boolean',
            'order_number' => 'integer',
        ];
    }

    public function getUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return asset('assets/images/hero/hero-image.png');
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        return Storage::url($this->image_path);
    }

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class);
    }
}