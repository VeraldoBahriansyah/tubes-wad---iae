<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengeluaran</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 4px 6px; }
        th { background: #f3f3f3; }
        h1 { font-size: 16px; margin: 0; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Pengeluaran</h1>
    <p>Dicetak: {{ $generatedAt->format('d M Y H:i') }}</p>
    <p>Total bulan ini: <strong>Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</strong></p>

    @foreach($grouped as $tanggal => $rows)
        <h3 style="margin-top:15px;">Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</h3>
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Metode</th>
                    <th>Akun</th>
                    <th class="right">Nominal</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $row->kategori }}</td>
                        <td>{{ $row->metode }}</td>
                        <td>{{ optional($row->account)->name }}</td>
                        <td class="right">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                        <td>{{ $row->catatan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</body>
</html>
