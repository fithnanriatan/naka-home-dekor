<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category_tag',
        'subtitle',
        'description',
        'full_description',
        'image',
        'material',
        'colors',
        'finishing',
        'warranty',
        'estimation',
        'gallery_images',
        'order_number',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order_number' => 'integer',
            'gallery_images' => 'array',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->title);
            }
        });
    }

    // Accessors for rich fallbacks
    public function getCategoryTagAttribute($value)
    {
        if (!empty($value)) {
            return strtoupper($value);
        }

        $title = strtolower($this->title ?? '');
        if (str_contains($title, 'kitchen') || str_contains($title, 'dapur')) {
            return 'DAPUR MODERN';
        } elseif (str_contains($title, 'bed') || str_contains($title, 'kamar')) {
            return 'KAMAR TIDUR';
        } elseif (str_contains($title, 'living') || str_contains($title, 'tamu')) {
            return 'RUANG TAMU';
        } elseif (str_contains($title, 'restaur') || str_contains($title, 'dining') || str_contains($title, 'cafe')) {
            return 'RESTORAN & DINING';
        } elseif (str_contains($title, 'furniture') || str_contains($title, 'furnitur')) {
            return 'FURNITUR CUSTOM';
        }

        return 'INTERIOR LUXURY';
    }

    public function getSubtitleAttribute($value)
    {
        return $value ?: 'Modern • Minimalis • Luxury';
    }

    public function getMaterialAttribute($value)
    {
        return $value ?: 'Plywood Grade A 18mm & Blokboard Anti-Rayap';
    }

    public function getColorsAttribute($value)
    {
        return $value ?: 'Custom Palette (Woodgrain, Matte Black, White Marble & Gold Accent)';
    }

    public function getFinishingAttribute($value)
    {
        return $value ?: 'HPL High-Grade Taco / Cat Duco Semi-Gloss & Lacquer Premium';
    }

    public function getWarrantyAttribute($value)
    {
        return $value ?: 'Garansi Konstruksi 2 Tahun & Maintenance Free 6 Bulan';
    }

    public function getEstimationAttribute($value)
    {
        return $value ?: '14 - 21 Hari Kerja (Terjadwal & Tepat Waktu)';
    }

    public function getFullDescriptionAttribute($value)
    {
        return $value ?: ($this->description ?? 'Layanan pengerjaan interior & furnitur custom dengan standar kualitas tinggi, material pilihan, dan pengerjaan presisi oleh tim ahli NAKA Home Dekor.');
    }
}