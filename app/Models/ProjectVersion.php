<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ProjectVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'version_number',
        'notes',
        'created_by',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Snapshot seluruh item pekerjaan pada saat versi ini dibuat.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ProjectVersionItem::class)->orderBy('order_number');
    }

    /**
     * Foto dokumentasi yang diunggah untuk versi ini (polymorphic).
     */
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model', 'model_type', 'model_id');
    }

    /**
     * Nomor versi berikutnya untuk sebuah proyek (dipakai saat membuat versi baru).
     */
    public static function nextVersionNumber(int $projectId): int
    {
        $last = static::where('project_id', $projectId)->max('version_number');

        return ($last ?? 0) + 1;
    }
}
