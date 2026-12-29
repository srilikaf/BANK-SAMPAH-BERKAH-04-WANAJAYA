<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Setor</title>
    <style>
        /* Mengatur font dan margin halaman */
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            position: relative;
        }

        /* Gambar latar belakang */
        .background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .background img {
            width: 90%; /* Sesuaikan ukuran gambar */
            height: auto;
            opacity: 0.3; /* Transparansi lebih jelas */
            position: absolute;
            top: 50%; /* Posisikan di tengah */
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* Header halaman */
        .headerr {
            text-align: center;
            font-weight: bold;
            font-size: 18pt;
            margin-bottom: 30px;
        }

        .header {
            text-align: center;
            font-weight: bold;
            font-size: 18pt;
            margin-bottom: 80px;
        }

        /* Konten utama */
        .content {
            margin-top: 20px;
            font-size: 12pt;
            padding: 20px;
            border-radius: 8px;
        }

        .content p {
            margin: 15px 0;
        }

        .label {
            display: inline-block;
            width: 150px;
            font-weight: bold;
        }

        /* Bagian footer */
        .footer {
            margin-top: 100px;
        }

        .footer p {
            margin: 0;
        }

        .footer .name {
            margin-top: 70px;
            text-decoration: underline;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Gambar Latar Belakang -->
    <div class="background">
        <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('image/banksampah.png'))) }}" alt="Background Image">
    </div>

    <!-- Header -->
    <div class="headerr">
        TRANSAKSI SETOR
    </div>

    <div class="header">
        BANK SAMPAH BERKAH 04 WANAJAYA
    </div>

    <!-- Konten -->
    <div class="content">
        <p><span class="label">ID SETOR</span>: {{ $data->id }}</p>
        <p><span class="label">TANGGAL</span>: {{ $data->tanggal }}</p>
        <p><span class="label">NAMA NASABAH</span>: {{ $data->nasabah->nama_lengkap }}</p>
        <p><span class="label">NAMA SAMPAH</span>: {{ $data->nama_sampah }}</p>
        <p><span class="label">BERAT (KG)</span>: {{ $data->berat }} kg</p>
        <p><span class="label">HARGA PER KG</span>: Rp {{ number_format($data->harga_per_kg, 2) }}</p>
        <p><span class="label">TOTAL HARGA</span>: Rp {{ number_format($data->total_harga, 2) }}</p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>ADMIN</p>
        <p class="name">(Budi Pramono)</p>
    </div>
</body>
</html>