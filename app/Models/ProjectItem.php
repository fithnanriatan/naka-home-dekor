<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectItem extends Model
{
    use HasFactory;

    public const STATUS_PERSIAPAN = 'persiapan';
    public const STATUS_PROSES = 'proses';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DITUNDA = 'ditunda';

    protected $fillable = [
        'project_id',
        'description',
        'quantity',
        'unit',
        'unit_price',
        'amount',
        'status',
        'notes',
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

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Snapshot item ini di setiap versi progres (untuk histori).
     */
    public function versionSnapshots(): HasMany
    {
        return $this->hasMany(ProjectVersionItem::class);
    }
}
