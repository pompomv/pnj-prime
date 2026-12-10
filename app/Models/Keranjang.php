<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    public $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'inovasi_id',
        'kuantitas',
        'catatan',
    ];

    protected $casts = [
        'kuantitas' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function inovasi()
    {
        return $this->belongsTo(Inovasi::class, 'inovasi_id');
    }

    public function getSubtotalAttribute(): float
    {
        return (float) ($this->inovasi->harga_jual ?? 0) * (int) $this->kuantitas;
    }
}
