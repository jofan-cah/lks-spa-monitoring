<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class Customer extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'role_id', 'name', 'email', 'password', 'phone',
        'nik', 'alamat', 'tgl_lahir',
        'foto_ktp', 'foto_rumah', 'foto_selfie',
        'status_verifikasi',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'tgl_lahir' => 'date',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($model) => $model->id = $model->id ?: (string) Str::uuid());
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function umkm()
    {
        return $this->hasMany(Umkm::class);
    }
}
