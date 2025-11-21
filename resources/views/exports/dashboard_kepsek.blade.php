<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Dashboard Kepsek</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .subtitle { font-size: 14px; margin-bottom: 20px; }
        .stats-grid { display: table; width: 100%; margin-bottom: 40px; }
        .stats-item { display: table-cell; width: 25%; text-align: center; padding: 15px; border: 1px solid #ddd; }
        .stats-number { font-size: 24px; font-weight: bold; color: #007bff; }
        .stats-label { font-size: 12px; color: #666; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; margin-top: 10px; }
        .table th, .table td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        .table th { background-color: #f5f5f5; font-weight: bold; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LAPORAN PPDB</div>
        <div class="subtitle">SMK Bakti Nusantara 666</div>
        <div>Periode: {{ date('d/m/Y') }}</div>
    </div>

    <h3 style="margin-bottom: 15px;">Statistik Pendaftaran :</h3>
    <div class="stats-grid">
        <div class="stats-item">
            <div class="stats-number">{{ $stats['total_pendaftar'] }}</div>
            <div class="stats-label">Total Pendaftar</div>
        </div>
        <div class="stats-item">
            <div class="stats-number">{{ $stats['selesai'] }}</div>
            <div class="stats-label">Selesai</div>
        </div>
        <div class="stats-item">
            <div class="stats-number">{{ $stats['rasio_kuota'] }}%</div>
            <div class="stats-label">Rasio Kuota</div>
        </div>
        <div class="stats-item">
            <div class="stats-number">Rp {{ number_format($stats['total_pembayaran'], 0, ',', '.') }}</div>
            <div class="stats-label">Total Pembayaran</div>
        </div>
    </div>

    <h3 style="margin-bottom: 15px; margin-top: 40px;">Pendaftar per Jurusan :</h3>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Jurusan</th>
                <th>Jumlah Pendaftar</th>
                <th>Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftarPerJurusan as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->jurusan }}</td>
                <td class="text-right">{{ $item->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($item->total_pembayaran ?? 0, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f5f5f5;">
                <td colspan="3">Total Pembayaran :</td>
                <td class="text-right">Rp {{ number_format($pendaftarPerJurusan->sum('total_pembayaran'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    
    <h3 style="margin-bottom: 15px; margin-top: 40px;">Komposisi Wilayah (Top 5) :</h3>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Wilayah</th>
                <th>Jumlah</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stats['komposisi_wilayah'] as $index => $wilayah)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $wilayah->kecamatan }}, {{ $wilayah->kabupaten }}</td>
                <td class="text-right">{{ $wilayah->jumlah }}</td>
                <td class="text-right">{{ $stats['total_pendaftar'] > 0 ? round(($wilayah->jumlah / $stats['total_pendaftar']) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <h3 style="margin-bottom: 15px; margin-top: 40px;">Tren Pendaftaran Harian (7 Hari Terakhir) :</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jumlah Pendaftar</th>
                <th>Persentase dari Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stats['tren_harian'] as $tren)
            <tr>
                <td>{{ $tren['tanggal'] }}</td>
                <td class="text-right">{{ $tren['jumlah'] }}</td>
                <td class="text-right">{{ $stats['total_pendaftar'] > 0 ? round(($tren['jumlah'] / $stats['total_pendaftar']) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 50px; text-align: right;">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>