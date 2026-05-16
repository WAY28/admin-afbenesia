<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    use HasFactory;

    

    /**
     * Atribut yang boleh diisi secara massal (mass assignable).
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'body',
        'image_path',
        'image_caption',
        'keywords',
        'published_at',
    ];

    /**
     * Tipe data (casting) untuk atribut tertentu.
     */
    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Mendefinisikan relasi "milik" (belongs to) ke User.
     * Satu artikel hanya dimiliki oleh satu user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}