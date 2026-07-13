<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    use HasFactory;

    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'customer_id',
        'name',
        'description',
        'address',
        'status',
        'start_date',
        'target_date',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'target_date' => 'date',
            'total_amount' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProjectItem::class)->orderBy('order_number');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ProjectVersion::class)->orderByDesc('version_number');
    }

    /**
     * Versi progres terbaru — inilah yang ditampilkan ke customer.
     */
    public function latestVersion(): HasOne
    {
        return $this->hasOne(ProjectVersion::class)->latestOfMany('version_number');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function portfolio(): HasOne
    {
        return $this->hasOne(Portfolio::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Total nominal yang sudah dibayarkan customer untuk proyek ini.
     */
    public function totalPaid(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    /**
     * Sisa tagihan berdasarkan total_amount dikurangi total yang sudah dibayar.
     */
    public function remainingBalance(): float
    {
        return (float) ($this->total_amount ?? 0) - $this->totalPaid();
    }

    /**
     * Menghitung ulang total_amount dari penjumlahan seluruh item pekerjaan.
     */
    public function recalculateTotalAmount(): void
    {
        $this->total_amount = $this->items()->sum('amount');
        $this->save();
    }
}
