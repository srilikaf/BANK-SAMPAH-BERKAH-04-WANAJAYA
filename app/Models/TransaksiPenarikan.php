<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiPenarikan extends Model
{
    use HasFactory;

    // Nama Tabel
    protected $table = 'transaksi_penarikan';

    // Primary key
    protected $primaryKey = 'id';

    // Non-auto increment untuk primary key
    public $incrementing = false;

    // Tipe primary key
    protected $keyType = 'string';

    // Kolom yang dapat diisi
    protected $fillable = [
        'id',
        'tanggal',
        'id_nasabah',
        'jumlah',
        'saldo_tersisa',
    ];

    // Relasi ke tabel Nasabah
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class, 'id_nasabah');
    }

    // Membuat ID otomatis sebelum data disimpan
    protected static function boot()
    {
        parent::boot();

        // Generate ID custom sebelum model dibuat
        static::creating(function ($model) {
            $model->id = $model->generateCustomId();
        });

        // Validasi dan pengurangan saldo tabungan
        static::creating(function ($transaksiPenarikan) {
            $transaksiPenarikan->handleSaldo();
        });
    }

    // Fungsi untuk menghasilkan ID custom
    public function generateCustomId(): string
    {
        // Ambil ID terakhir di database
        $lastId = self::orderBy('id', 'desc')->first()?->id;

        // Jika belum ada ID, mulai dari TRP01
        if (!$lastId) {
            return 'TRP01';
        }

        // Ambil angka dari ID terakhir, contoh: TRP05 -> 5
        $number = (int) substr($lastId, 3);

        // Tambahkan 1 ke angka terakhir, lalu format ulang menjadi TRP dengan padding 2 digit
        return 'TRP' . str_pad($number + 1, 2, '0', STR_PAD_LEFT);
    }

    // Fungsi untuk validasi saldo dan pengurangan saldo tabungan
    protected function handleSaldo()
    {
        $tabungan = Tabungan::where('id_nasabah', $this->id_nasabah)->first();

        if (!$tabungan) {
            throw new \Exception("Tabungan tidak ditemukan untuk nasabah ini.");
        }

        // Validasi saldo mencukupi
        if ($tabungan->saldo < $this->jumlah) {
            throw new \Exception("Saldo tidak mencukupi untuk melakukan penarikan.");
        }

        // Hitung saldo tersisa
        $this->saldo_tersisa = $tabungan->saldo - $this->jumlah;

        // Update saldo tabungan
        $tabungan->saldo = $this->saldo_tersisa;
        $tabungan->save();
    }

     // Fungsi untuk mengembalikan saldo ketika transaksi dihapus
     protected function restoreSaldo()
     {
         $tabungan = Tabungan::where('id_nasabah', $this->id_nasabah)->first();
 
         if ($tabungan) {
             // Tambahkan kembali jumlah penarikan ke saldo
             $tabungan->saldo += $this->jumlah;
             $tabungan->save();
         } else {
             throw new \Exception("Tabungan tidak ditemukan untuk nasabah ini.");
         }
     }

}
