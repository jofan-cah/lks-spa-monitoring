<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Umkm extends Model
{
    use SoftDeletes;

    protected $table = 'umkm';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'customer_id', 'nama_usaha', 'jenis_usaha', 'sektor_usaha',
        'alamat_usaha', 'omzet_perbulan',
        'foto_usaha', 'foto_ijin_usaha', 'foto_dalam_usaha', 'status',
    ];

    protected function casts(): array
    {
        return [
            'omzet_perbulan' => 'decimal:2',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($model) => $model->id = $model->id ?: (string) Str::uuid());
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function ticketings()
    {
        return $this->hasMany(Ticketing::class);
    }
}
