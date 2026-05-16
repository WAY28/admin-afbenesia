<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailAttachment extends Model
{
    protected $table = 'mail_attachments';
    protected $guarded = ['id'];
    
    protected $fillable = [
        'file_url',    // PERBAIKAN: Harus 'file_url' sesuai kodingan di Controller
        'file_name',
        'file_type',
    ];
    public function getDownloadLinkAttribute()
    {
        // Cek apakah data file_url ada
        if ($this->file_url) {
            // Gunakan asset() agar otomatis menyesuaikan http/https dan domain
            return asset('storage/' . $this->file_url);
        }

        return null; // Atau return default image jika perlu
    }
}   