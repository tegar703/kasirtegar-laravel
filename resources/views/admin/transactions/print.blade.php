<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - Loka Coffee Space</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 13px; color: #333; }
        .container { width: 100%; max-width: 800px; margin: auto; }
        .header { text-align: center; border-bottom: 2px double #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; text-transform: uppercase; font-size: 24px; }
        .header p { margin: 2px 0; }
        .meta { margin-bottom: 20px; display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background-color: #f0f0f0; font-weight: bold; text-transform: uppercase; }
        .text-end { text-align: right; }
        .total-row td { font-weight: bold; background-color: #fafafa; font-size: 14px; }
        .footer { margin-top: 40px; text-align: right; }
        .signature { margin-top: 60px; display: inline-block; text-align: center; border-top: 1px solid #000; width: 200px; padding-top: 5px; }
        
        @media print {
            .no-print { display: none !important; }
            body { padding: 0.5cm; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <div class="no-print" style="margin-bottom: 20px; padding: 10px; background: #fffde7; border: 1px solid #ffd54f; border-radius: 5px;">
            <strong>Pro Tip:</strong> Gunakan Ctrl+P dan simpan sebagai PDF jika ingin mencetak ke file.
            <div style="margin-top: 5px;">
                <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer;">Cetak Sekarang</button>
                <button onclick="window.close()" style="padding: 5px 15px; cursor: pointer;">Tutup Halaman</button>
            </div>
        </div>

        <div class="header">
            <h1>Loka Coffee Space</h1>
            <p>Jalan Kopi No. 123, Indonesia</p>
            <p>Telp: (021) 1234-5678 | Email: cafe@loka.com</p>
        </div>

        <div style="text-align: center; margin-bottom: 20px;">
            <h3 style="margin: 0; text-decoration: underline;">LAPORAN PENJUALAN</h3>
            @if(request('start_date') || request('end_date'))
                <p>Periode: {{ request('start_date') ?: 'Awal' }} s/d {{ request('end_date') ?: 'Hari Ini' }}</p>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>ID Order</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>Pelanggan</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @php $totalSemua = 0; @endphp
                @forelse($orders as $order)
                    @php $totalSemua += $order->total; @endphp
                    <tr>
                        <td align="center">{{ $loop->iteration }}</td>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->user?->name ?: 'System' }}</td>
                        <td>{{ $order->customer_name ?: 'Guest' }}</td>
                        <td class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" align="center">Tidak ada data transaksi ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="5" class="text-end">GRAND TOTAL PENDAPATAN</td>
                    <td class="text-end">Rp {{ number_format($totalSemua, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
            <p>Admin Operasional,</p>
            <div class="signature">
                ( {{ Auth::user()->name }} )
            </div>
        </div>
    </div>
</body>
</html>
