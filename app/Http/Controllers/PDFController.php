<?php

namespace App\Http\Controllers;

use App\Models\TransaksiSetor;
use App\Models\TransaksiPenarikan;
use Barryvdh\DomPDF\Facade as PDF;  // Hanya import ini
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;


class PDFController extends Controller
{
    public function generatePDF($id)
    {
        $data = TransaksiPenarikan::with('nasabah')->findOrFail($id);

        // Render view dengan data
        $pdf = FacadePdf::loadView('pdf.transaksi-penarikan', compact('data'));

        return $pdf->download('transaksi-penarikan-' . $data->id . '.pdf');
    }

    public function generateTransaksiSetorPDF($id)
    {
        $data = TransaksiSetor::with('nasabah')->findOrFail($id); // Pastikan relasi nasabah di-load

        // Render view ke PDF
        $pdf = FacadePdf::loadView('pdf.transaksi-setor', compact('data'));

        return $pdf->download('transaksi-setor-' . $data->id . '.pdf');
    }
}
