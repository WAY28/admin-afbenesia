<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MailLog extends Model
{
    protected $table = 'mails';
    protected $guarded = ['id'];
    protected $fillable = [
        'client_id',
        'from_name',
        'from_email',
        'recipient',
        'subject',
        'status',
        'content',
        'attach1',
        'attach2',
        'attach3',
        'error_message',
        'api_response', // Tambahkan ini agar respons API bisa disimpan nanti
        'sent_at',
    ];

    protected $casts = [
        'api_response' => 'array', // Otomatis convert JSON ke Array saat diakses
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function attachments()
    {
        // Parameter kedua 'mail_log_id' harus sama dengan nama kolom di tabel mail_attachments
        return $this->hasMany(MailAttachment::class, 'mail_log_id');
    }
}