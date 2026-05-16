<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $table = 'trainings';

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image_main',
        'image_hover',
        'duration',
        'path',
        'features',
        'color',
    ];
    protected $appends = [
        'image_main_url', 
        'image_hover_url'
    ];

    // 1. Accessor untuk Image Main
    // Cara panggil: $training->image_main_url
    public function getImageMainUrlAttribute()
    {
        if ($this->image_main) {
            return asset('storage/' . $this->image_main);
        }
        // Return placeholder atau null jika tidak ada gambar
        return null; 
    }

    // 2. Accessor untuk Image Hover
    // Cara panggil: $training->image_hover_url
    public function getImageHoverUrlAttribute()
    {
        if ($this->image_hover) {
            return asset('storage/' . $this->image_hover);
        }
        return null;
    }
    // Mengubah JSON di database menjadi Array PHP secara otomatis
    protected $casts = [
        'features' => 'array',
    ];
}