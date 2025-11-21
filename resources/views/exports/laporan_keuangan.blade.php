<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .subtitle { font-size: 14px; margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; margin-top: 10px; }
        .table th, .table td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        .table th { background-color: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background-color: #e9ecef; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LAPORAN KEUANGAN PPDB</div>
        <div class="subtitle">SMK Bakti Nusantara 666</div>
        <div>Periode: {{ date('d/m/Y') }}</div>
    </div>

    <h3>Rekap Pembayaran per Gelombang</h3>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Gelombang</th>
                <th>Tahun</th>
                <th>Jumlah Pendaftar</th>
                <th>Total Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekapGelombang as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->gelombang }}</td>
                <td>{{ $item->tahun }}</td>
                <td class="text-right">{{ $item->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4">Total :</td>
                <td class="text-right">Rp {{ number_format($rekapGelombang->sum('total'), 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <h3 style="margin-bottom: 15px; margin-top: 40px;">Rekap Pembayaran per Jurusan :</h3>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Jurusan</th>
                <th>Jumlah Pendaftar</th>
                <th>Total Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekapJurusan as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->jurusan }}</td>
                <td class="text-right">{{ $item->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4">Total :</td>
                <td class="text-right">Rp {{ number_format($rekapJurusan->sum('total'), 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <h3 style="margin-bottom: 15px; margin-top: 40px;">Rekap Pembayaran per Periode :</h3>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Periode</th>
                <th>Jumlah Pendaftar</th>
                <th>Total Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekapPeriode as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ date('F Y', mktime(0, 0, 0, $item->bulan, 1, $item->tahun)) }}</td>
                <td class="text-right">{{ $item->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3">Total :</td>
                <td class="text-right">Rp {{ number_format($rekapPeriode->sum('total'), 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 40px; padding: 15px; background-color: #f8f9fa; border: 2px solid #007bff; border-radius: 10px;">
        <h4 style="margin: 0; text-align: center; color: #007bff;">TOTAL PEMASUKAN KESELURUHAN</h4>
        <h2 style="margin: 10px 0 0 0; text-align: center; color: #007bff;">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</h2>
    </div>



    <div style="margin-top: 50px; text-align: right;">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>