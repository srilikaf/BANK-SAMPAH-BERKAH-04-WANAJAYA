<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nasabah extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'nasabah';

    // Primary key
    protected $primaryKey = 'id';

    // Nonaktifkan auto-increment untuk ID
    public $incrementing = false;
    
    // Tipe data primary key
    protected $keyType = 'string';

    // Kolom yang dapat diisi
    protected $fillable = [
        'id',
        'nama_depan',
        'nama_belakang',
        'alamat',
        'telpon',
        'saldo',
    ];

    // Relasi ke tabel tabungan
    public function tabungan()
    {
        return $this->hasMany(Tabungan::class, 'id_nasabah', 'id'); 
    }

    // Relasi ke Transaksi Setor
    public function transaksiSetor()
    {
        return $this->hasMany(TransaksiSetor::class, 'id_nasabah', 'id');
    }

    // Relasi ke Transaksi Setor
    public function transaksiPenarikan()
    {
        return $this->hasMany(TransaksiPenarikan::class, 'id_nasabah', 'id');
    }

     /**
     * Accessor untuk mendapatkan nama lengkap
     */
    public function getNamaLengkapAttribute()
    {
        return trim("{$this->nama_depan} {$this->nama_belakang}");
    }

    
    // Membuat ID otomatis sebelum data disimpan
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $latestNasabah = self::latest('id')->first();

                if ($latestNasabah) {
                    // Ambil angka terakhir dari ID, lalu tambahkan 1
                    $lastNumber = (int) substr($latestNasabah->id, 2);
                    $model->id = 'NS' . str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT);
                } else {
                    // Jika belum ada data, mulai dari EB01
                    $model->id = 'NS01';
                }
            }
        });

        static::updated(function ($nasabah) {
            // Jika kolom nama berubah
            if ($nasabah->isDirty('nama')) {
                $nasabah->tabungan()->update([
                    'nama_nasabah' => $nasabah->nama,
                ]);
            }
        });
    }

    // Hitung total saldo dari tabungan yang dimiliki nasabah
    public function getSaldoAttribute()
    {
        return $this->tabungan()->sum('saldo');
    }

}
