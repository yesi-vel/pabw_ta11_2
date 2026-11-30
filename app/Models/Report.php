<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lokasi_sungai',
        'waktu_laporan',
        'kategori_pencemaran',
        'deskripsi',
        'status_penanganan',
        'bukti_path',
        'bukti_name',
    ];

    protected $hidden = [
        'bukti_path',
    ];

    protected $appends = [
        'bukti_url',
    ];

    protected function casts(): array
    {
        return [
            'waktu_laporan' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getBuktiUrlAttribute(): ?string
    {
        if (! $this->bukti_path) {
            return null;
        }

        return url("/api/reports/{$this->id}/bukti");
    }
}