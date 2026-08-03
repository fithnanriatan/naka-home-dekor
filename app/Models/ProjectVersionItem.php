<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectVersionItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'project_version_id',
        'project_item_id',
        'description',
        'quantity',
        'unit',
        'unit_price',
        'amount',
        'status',
        'order_number',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(ProjectVersion::class, 'project_version_id');
    }

    /**
     * Item asli — bisa null jika item sudah dihapus dari project_items.
     */
    public function originalItem(): BelongsTo
    {
        return $this->belongsTo(ProjectItem::class, 'project_item_id');
    }
}
