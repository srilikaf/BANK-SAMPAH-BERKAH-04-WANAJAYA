<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiSetor extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'transaksi_setor';

    // Primary key
    protected $primaryKey = 'id';

    // Non-auto increment untuk primary key
    public $incrementing = false;

    // Tipe primary key
    protected $keyType = 'string';

    // Kolom yang dapat diisi
    protected $fillable = [
        'tanggal',
        'id_nasabah',
        'nama_sampah',
        'berat',
        'harga_per_kg',
        'total_harga',
    ];

    // Relasi ke tabel Nasabah
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class, 'id_nasabah', 'id');
    }

    // Relasi ke tabel Tabungan
    public function tabungan()
    {
        return $this->belongsTo(Tabungan::class, 'id_tabungan');
    }


    // Membuat ID otomatis sebelum data disimpan
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                // Cari ID terakhir berdasarkan urutan
                $latestTransaksiSetor = self::latest('id')->first();

                if ($latestTransaksiSetor) {
                    // Ambil angka terakhir dari ID, lalu tambahkan 1
                    $lastNumber = (int) substr($latestTransaksiSetor->id, 3);
                    $model->id = 'TST' . str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT);
                } else {
                    // Jika belum ada data, mulai dari TB01
                    $model->id = 'TST01';
                }
            }
        });
    }

    protected static function booted()
    {
        // Hitung total harga sebelum menyimpan
        static::saving(function ($model) {
            $model->total_harga = $model->berat * $model->harga_per_kg;
        });

        // Tambahkan saldo ke tabel Tabungan setelah transaksi dibuat
        static::created(function ($TransaksiSetor) {
            // Ambil atau buat tabungan untuk nasabah
            $tabungan = Tabungan::firstOrCreate(
                ['id_nasabah' => $TransaksiSetor->id_nasabah],
                [
                    'nama' => '' . $TransaksiSetor->nasabah->nama_lengkap,
                    'saldo' => 0
                ] // Jika tidak ada, buat saldo awal 0
            );

            // Tambahkan total_harga ke saldo tabungan
            $tabungan->saldo += $TransaksiSetor->total_harga;
            $tabungan->save();
        });

        // Kurangi saldo tabungan jika transaksi dihapus
        static::deleting(function ($TransaksiSetor) {
            $tabungan = Tabungan::where('id', $TransaksiSetor->id_nasabah)->first();

            if ($tabungan) {
                $tabungan->saldo -= $TransaksiSetor->total_harga;
                $tabungan->save();
            }
        });

        // Saat transaksi setor disimpan
        static::saved(function ($transaksi) {
            $tabungan = $transaksi->tabungan;
            if ($tabungan) {
                // Hitung ulang saldo berdasarkan total transaksi
                $tabungan->saldo = $tabungan->transaksis()->sum('jumlah_setor');
                $tabungan->save();
            }
        });

         // Saat transaksi setor dihapus
        static::deleted(function ($transaksi) {
            $tabungan = $transaksi->tabungan;
            if ($tabungan) {
                // Hitung ulang saldo setelah transaksi dihapus
                $tabungan->saldo = $tabungan->transaksis()->sum('jumlah_setor');
                $tabungan->save();
            }
        });
    }
}
