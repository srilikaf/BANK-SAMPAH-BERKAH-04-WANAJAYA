<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tabungan extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'tabungan';

    // Primary key
    protected $primaryKey = 'id';

    // Non-auto increment untuk primary key
    public $incrementing = false;

    // Tipe primary key
    protected $keyType = 'string';

    // Kolom yang dapat diisi (mass assignable)
    protected $fillable = [
        'id',
        'id_nasabah',
        'nama',
        'saldo',
        'riwayat'
    ];

    // Konversi JSON riwayat ke array
    protected $casts = [
        'riwayat' => 'array', 
    ];

    // Relasi ke tabel nasabah
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class, 'id_nasabah', 'id');
    }

    // Membuat ID otomatis sebelum data disimpan
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $latestTabungan = self::latest('id')->first();

                if ($latestTabungan) {
                    // Ambil angka terakhir dari ID, lalu tambahkan 1
                    $lastNumber = (int) substr($latestTabungan->id, 2);
                    $model->id = 'TB' . str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT);
                } else {
                    // Jika belum ada data, mulai dari TB01
                    $model->id = 'TB01';
                }
            }
        });
    }

}
