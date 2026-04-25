<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Transaksi - HOMEVISIT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        :root {
            --primary: #2e7a60;
            --secondary: #e8f0ef;
            --text-dark: #1e2e30;
            --text-light: #6b8a91;
            --white: #ffffff;
            --danger: #ef4444;
            --warning: #f4b400;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #f8fafb;
            color: var(--text-dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
        }

        .btn-back {
            background: var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: #24614d;
            transform: translateY(-2px);
        }

        .history-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(30, 46, 48, 0.05);
            overflow: hidden;
            border: 1px solid #edf2f2;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f1f5f5;
            padding: 20px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-light);
            font-weight: 700;
        }

        td {
            padding: 20px;
            border-bottom: 1px solid #f1f5f5;
            font-size: 0.95rem;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff8e1;
            color: #b78103;
        }

        .status-approved {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-rejected {
            background: #ffebee;
            color: #c62828;
        }

        .order-id {
            font-family: monospace;
            font-weight: 600;
            color: var(--primary);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: #d1dcdd;
            margin-bottom: 20px;
        }

        .empty-state p {
            color: var(--text-light);
            font-size: 1.1rem;
        }

        .btn-action {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            background: var(--secondary);
            color: var(--primary);
            transition: all 0.2s;
        }

        .btn-action:hover {
            background: var(--primary);
            color: white;
        }

        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Riwayat Pembayaran</h1>
        <a href="{{ url('/') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    <div class="history-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Layanan / Dokter</th>
                        <th>Jadwal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $pendaftaran)
                        <tr>
                            <td><span class="order-id">{{ $pendaftaran->order_id ?? 'N/A' }}</span></td>
                            <td>
                                <strong>Home Visit</strong><br>
                                <small style="color: var(--text-light)">Dokter: {{ $pendaftaran->dokter ?? '-' }}</small>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($pendaftaran->tanggal_konsultasi)->format('d M Y') }}<br>
                                <small style="color: var(--text-light)">{{ $pendaftaran->waktu_konsultasi }}</small>
                            </td>
                            <td><strong>Rp {{ number_format($pendaftaran->total_harga, 0, ',', '.') }}</strong></td>
                            <td>
                                <span class="status-badge status-{{ $pendaftaran->status_pendaftaran }}">
                                    {{ $pendaftaran->status_pendaftaran }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pendaftaran.sukses', $pendaftaran->id) }}" class="btn-action">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-receipt"></i>
                                    <p>Belum ada riwayat transaksi.</p>
                                    <a href="{{ route('pendaftaran.form') }}" class="btn-back" style="display: inline-flex; margin-top: 20px;">Mulai Daftar Sekarang</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination">
        {{ $pendaftarans->links() }}
    </div>
</div>

</body>
</html>
