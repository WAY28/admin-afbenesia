<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'email',
        'is_active',      
        // Tambahkan field baru ini:
        'first_name',
        'last_name',
        'city',
        'state',
        'country',
        'company',
        'phone',
        'mobile',
    ];

    // Relasi: Satu client punya banyak log mail
    
    public function mails(): HasMany
    {
        return $this->hasMany(MailLog::class, 'client_id');
    }
}