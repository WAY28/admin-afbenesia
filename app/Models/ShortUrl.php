<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShortUrl extends Model
{
    use HasFactory;

    
    protected $table = '_url';

    /**
     * Atribut yang boleh diisi secara massal (mass assignable).
     */
    protected $fillable = [
        'url_id',
        'title',
        'long_url',
        'short_url',
        'short_code'
    ];

    /**
     * Tipe data (casting) untuk atribut tertentu.
     */
    protected $casts = [
        'published_at' => 'datetime',
    ];

}