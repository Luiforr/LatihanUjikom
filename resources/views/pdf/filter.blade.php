{{-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Filter Laporan PDF</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="date"] { padding: 8px; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Filter Laporan Transaksi</h1>


    <form action="{{ route('transaksi.laporan.pdf') }}" method="GET">
        <div class="form-group">
            <label for="from">Dari Tanggal:</label>
            <input type="date" id="from" name="from" value="{{ request('from') }}">
        </div>
        <div class="form-group">
            <label for="until">Sampai Tanggal:</label>
            <input type="date" id="until" name="until" value="{{ request('until') }}">
        </div>
        <button type="submit">Filter & Unduh PDF</button>
    </form>
</body>
</html>

 ->headerActions([
               Action::make('print_pdf')
                ->label('Buka Halaman Filter PDF')
                ->url(fn () => route('transaksi.filter.form')) 
                ->openUrlInNewTab()
                ->button()
            ])
--}}
