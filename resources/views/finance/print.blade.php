<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan {{ $laporan->periode }}</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { width: 100%; max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 20px; }
        .header h1 { font-size: 24px; margin-bottom: 5px; }
        .header p { color: #666; }
        .section { margin-bottom: 30px; }
        .section-title { font-size: 16px; font-weight: bold; margin-bottom: 15px; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
        .summary-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .summary-card { border: 1px solid #ddd; padding: 15px; text-align: center; }
        .summary-card .label { color: #666; font-size: 12px; margin-bottom: 5px; }
        .summary-card .value { font-size: 18px; font-weight: bold; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table thead { background-color: #f0f0f0; }
        table th { border: 1px solid #ddd; padding: 10px; text-align: left; font-weight: bold; }
        table td { border: 1px solid #ddd; padding: 10px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { text-align: center; margin-top: 40px; color: #666; font-size: 12px; }
        @media print { body { padding: 0; margin: 0; } }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>SI-UMKM PINTAR</h1>
            <p>Laporan Keuangan</p>
            <p style="font-weight: bold;">Periode: {{ $laporan->periode }}</p>
            <p>Tanggal Cetak: {{ now()->locale('id')->format('d F Y H:i') }}</p>
        </div>

        <!-- Summary Cards -->
        <div class="summary-grid">
            <div class="summary-card">
                <div class="label">TOTAL PENDAPATAN</div>
                <div class="value">Rp {{ number_format($laporan->total_pendapatan, 0, ',', '.') }}</div>
            </div>
            <div class="summary-card">
                <div class="label">TOTAL PENGELUARAN</div>
                <div class="value">Rp {{ number_format($laporan->total_pengeluaran, 0, ',', '.') }}</div>
            </div>
            <div class="summary-card">
                <div class="label">LABA BERSIH</div>
                <div class="value">Rp {{ number_format($laporan->laba_bersih, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Transactions -->
        <div class="section">
            <div class="section-title">Daftar Transaksi</div>
            <table>
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Metode Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan->transaksi as $transaksi)
                        <tr>
                            <td>#{{ $transaksi->id_transaksi }}</td>
                            <td>{{ $transaksi->tgl_transaksi->format('d/m/Y H:i') }}</td>
                            <td>{{ $transaksi->pelanggan->nama_pelanggan }}</td>
                            <td class="text-right">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td class="text-center">{{ ucfirst($transaksi->pembayaran->metode_pembayaran) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Laporan ini dicetak secara otomatis oleh SI-UMKM Pintar</p>
            <p>&copy; {{ now()->year }} All Rights Reserved</p>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>
</body>
</html>
