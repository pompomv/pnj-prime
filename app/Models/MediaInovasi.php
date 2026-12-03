<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MediaInovasi extends Model
{
    protected $table = 'media_inovasi';

    protected $primaryKey = 'id';
    public $keyType = 'string';
    public $incrementing = false;

    // Tabel ini tidak punya updated_at
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'id',
        'inovasi_id',
        'url_media',
        'tipe_media',
        'keterangan',
        'urutan',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
            if (empty($model->created_at)) {
                $model->created_at = now();
            }
        });
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function inovasi()
    {
        return $this->belongsTo(Inovasi::class);
    }

    /**
     * Ekstrak URL embed YouTube dari berbagai format link (watch?v=, youtu.be/, shorts/, embed/).
     */
    public static function extractYoutubeEmbedUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return null;
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        return static::extractYoutubeEmbedUrl($this->url_media);
    }
}
