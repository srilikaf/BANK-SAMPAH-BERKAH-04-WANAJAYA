<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sampah extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'sampah';

    // Primary key
    protected $primaryKey = 'id';

    // Nonaktifkan auto-increment untuk ID
    public $incrementing = false;
    
    // Tipe data primary key
    protected $keyType = 'string';

    // Kolom yang dapat diisi
    protected $fillable = [
        'id',
        'jenis_sampah',
        'nama_sampah',
        'harga_per_kg',
    ];

    // Prefix berdasarkan jenis sampah
    private static function getPrefix($jenisSampah)
    {
        return match ($jenisSampah) {
            'Plastik' => 'SP',
            'Kaca' => 'SK',
            'Kertas' => 'SR',
            'Logam' => 'SL',
            default => 'SN', // Default untuk Lainnya
        };
    }

    // Membuat ID otomatis sebelum data disimpan
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $prefix = self::getPrefix($model->jenis_sampah);

                // Ambil ID terakhir dengan prefix yang sama
                $lastSampah = self::where('id', 'like', "{$prefix}%")
                    ->latest('id')
                    ->first();

                if ($lastSampah) {
                    $lastNumber = (int) substr($lastSampah->id, 2); // Ambil angka setelah prefix
                    $model->id = $prefix . str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT);
                } else {
                    $model->id = $prefix . '01'; // Jika belum ada data, mulai dari 01
                }
            }
        });
    }

}
