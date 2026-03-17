<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Bantuan extends Model
{
    protected $table = 'bantuan';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'nama_bantuan', 'deskripsi', 'max_pinjaman', 'min_pinjaman',
        'bunga_persen', 'max_tenor', 'syarat', 'status',
    ];

    protected function casts(): array
    {
        return [
            'max_pinjaman' => 'decimal:2',
            'min_pinjaman' => 'decimal:2',
            'bunga_persen' => 'float',
            'max_tenor' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($model) => $model->id = $model->id ?: (string) Str::uuid());
    }

    public function ticketings()
    {
        return $this->hasMany(Ticketing::class);
    }
}
