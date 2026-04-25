<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil</title>
    <link rel="stylesheet" href="{{ asset('front_end/pendaftaran.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        .summary-card {
            background: #e8f0ef;
            border-radius: 18px;
            padding: 30px;
            width: 100%;
            margin-top: 20px;
            box-shadow: 0 4px 24px rgba(30,46,48,0.10);
        }
        .status-badge {
            display: inline-block;
            padding: 10px 25px;
            border-radius: 999px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 25px;
            font-size: 0.9rem;
        }
        .status-approved {
            background: #2e7a60;
            color: #ffffff;
        }
        .status-pending {
            background: #f4b400;
            color: #ffffff;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            text-align: left;
        }
        .info-item label {
            display: block;
            font-size: 0.8rem;
            color: #6b8a91;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .info-item p {
            font-size: 1rem;
            color: #1e2e30;
            font-weight: 600;
        }
        .divider {
            height: 1px;
            background: #d1dcdd;
            margin: 20px 0;
            grid-column: span 2;
        }
        @media (max-width: 600px) {
            .info-grid { grid-template-columns: 1fr; }
            .divider { grid-column: span 1; }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- STEPPER (ALL FINISHED) -->
    <div class="stepper">
        <div class="step"><span>1</span><p>Input Data</p></div>
        <div class="step"><span>2</span><p>pilih dokter</p></div>
        <div class="step"><span>3</span><p>pembayaran</p></div>
        <div class="step"><span>4</span><p>dokumen</p></div>
    </div>

    <h1>RINKASAN PENDAFTARAN</h1>

    <div class="summary-card">
        @if($pendaftaran->status_pendaftaran == 'approved')
            <div class="status-badge status-approved">PEMBAYARAN BERHASIL</div>
        @else
            <div class="status-badge status-pending">MENUNGGU PEMBAYARAN / DIPROSES</div>
        @endif

        <div class="info-grid">
            <div class="info-item">
                <label>Order ID</label>
                <p>{{ $pendaftaran->order_id ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>Nama Pasien</label>
                <p>{{ $pendaftaran->nama }}</p>
            </div>
            <div class="info-item">
                <label>NIK</label>
                <p>{{ $pendaftaran->nik }}</p>
            </div>
            <div class="info-item">
                <label>No. Telepon</label>
                <p>{{ $pendaftaran->no_telepon }}</p>
            </div>

            <div class="divider"></div>

            <div class="info-item">
                <label>Dokter</label>
                <p>{{ $pendaftaran->dokter }}</p>
            </div>
            <div class="info-item">
                <label>Jadwal Konsultasi</label>
                <p>{{ \Carbon\Carbon::parse($pendaftaran->tanggal_konsultasi)->format('d M Y') }} ({{ $pendaftaran->waktu_konsultasi }})</p>
            </div>

            <div class="divider"></div>

            <div class="info-item">
                <label>Area Kunjungan</label>
                <p>{{ $pendaftaran->pembayaran }}</p>
            </div>
            <div class="info-item">
                <label>Total Harga</label>
                <p>Rp {{ number_format($pendaftaran->total_harga, 0, ',', '.') }}</p>
            </div>
        </div>

        <div style="margin-top: 40px;">
            <a href="{{ url('/') }}" class="btn-proses" style="text-decoration: none; display: inline-block; width: auto; padding: 15px 40px;">KEMBALI KE BERANDA</a>
        </div>
    </div>
</div>

</body>
</html>
