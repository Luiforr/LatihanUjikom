<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; vertical-align: middle; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Transaksi Produk</h1>
    <div class="date-range">
        @if($fromDate && $untilDate)
            Dari Tanggal: {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
            Sampai Tanggal: {{ \Carbon\Carbon::parse($untilDate)->format('d M Y') }}
        @elseif($fromDate)
            Dari Tanggal: {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }}
        @elseif($untilDate)
            Sampai Tanggal: {{ \Carbon\Carbon::parse($untilDate)->format('d M Y') }}
        @else
            Tanggal Laporan: {{ now()->format('d M Y') }} 
        @endif
    </div>
    <br/>
    <table>
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Nama</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Jumlah</th>
                <th>Status Bayar</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
            <tr>
                <td>{{ $record->booking_trx_id }}</td>
                <td>{{ $record->name }}</td>
                <td>{{ $record->phone }}</td>
                <td>{{ $record->email }}</td>
                <td>{{ $record->quantity }}</td>
                <td>{{ $record->is_paid ? 'Selesai' : 'Belum' }}</td>
                <td>IDR {{ number_format($record->grand_total_amount, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
