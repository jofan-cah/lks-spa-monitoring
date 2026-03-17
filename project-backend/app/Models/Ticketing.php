<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ticketing extends Model
{
    use SoftDeletes;

    protected $table = 'ticketings';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'umkm_id', 'bantuan_id', 'surveyor_id', 'admin_id',
        'nominal_diajukan', 'tenor_bulan', 'cicilan_perbulan', 'total_bayar',
        'status',
        'kondisi_usaha', 'omzet_aktual', 'aset_usaha', 'rekomendasi',
        'catatan_survey', 'foto_survey_ktp', 'foto_survey_rumah', 'foto_survey_usaha',
        'tgl_survey',
        'catatan_admin', 'tgl_approval', 'tgl_pencairan',
    ];

    protected function casts(): array
    {
        return [
            'nominal_diajukan' => 'decimal:2',
            'cicilan_perbulan' => 'decimal:2',
            'total_bayar' => 'decimal:2',
            'omzet_aktual' => 'decimal:2',
            'aset_usaha' => 'decimal:2',
            'tgl_survey' => 'date',
            'tgl_approval' => 'date',
            'tgl_pencairan' => 'date',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($model) => $model->id = $model->id ?: (string) Str::uuid());
    }

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }

    public function bantuan()
    {
        return $this->belongsTo(Bantuan::class);
    }

    public function surveyor()
    {
        return $this->belongsTo(User::class, 'surveyor_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
