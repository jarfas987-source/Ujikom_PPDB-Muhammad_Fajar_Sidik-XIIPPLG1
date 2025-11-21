<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Pendaftaran</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .subtitle { font-size: 14px; margin-bottom: 20px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table td { padding: 8px; border: 1px solid #ddd; }
        .label { font-weight: bold; background-color: #f5f5f5; width: 30%; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 14px; font-weight: bold; margin-bottom: 10px; color: #333; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">BUKTI PENDAFTARAN</div>
        <div class="subtitle">SMK Bakti Nusantara 666</div>
        <div>No. Pendaftaran: {{ $pendaftar->no_pendaftaran }}</div>
    </div>

    <div class="section">
        <div class="section-title">Data Siswa</div>
        <table class="info-table">
            <tr><td class="label">NISN</td><td>{{ $pendaftar->dataSiswa->nisn ?? '-' }}</td></tr>
            <tr><td class="label">Nama</td><td>{{ $pendaftar->dataSiswa->nama ?? '-' }}</td></tr>
            <tr><td class="label">Jenis Kelamin</td><td>{{ $pendaftar->dataSiswa->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><td class="label">Tempat, Tanggal Lahir</td><td>{{ $pendaftar->dataSiswa->tempat_lahir ?? '-' }}, {{ $pendaftar->dataSiswa->tanggal_lahir ?? '-' }}</td></tr>
            <tr><td class="label">Agama</td><td>{{ $pendaftar->dataSiswa->agama ?? '-' }}</td></tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Data Pendaftaran</div>
        <table class="info-table">
            <tr><td class="label">Jurusan</td><td>{{ $pendaftar->jurusan->nama ?? '-' }}</td></tr>
            <tr><td class="label">Gelombang</td><td>{{ $pendaftar->gelombang->nama ?? '-' }} ({{ $pendaftar->gelombang->tahun ?? '-' }})</td></tr>
            <tr><td class="label">Wilayah</td><td>{{ $pendaftar->wilayah->kabupaten ?? '-' }}, {{ $pendaftar->wilayah->kecamatan ?? '-' }}</td></tr>
            <tr><td class="label">Status</td><td>{{ $pendaftar->status == 'SELESAI' ? 'SELESAI' : $pendaftar->status }}</td></tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Data Orang Tua</div>
        <table class="info-table">
            <tr><td class="label">Nama Ayah</td><td>{{ $pendaftar->dataOrtu->nama_ayah ?? '-' }}</td></tr>
            <tr><td class="label">Pekerjaan Ayah</td><td>{{ $pendaftar->dataOrtu->pekerjaan_ayah ?? '-' }}</td></tr>
            <tr><td class="label">Nama Ibu</td><td>{{ $pendaftar->dataOrtu->nama_ibu ?? '-' }}</td></tr>
            <tr><td class="label">Pekerjaan Ibu</td><td>{{ $pendaftar->dataOrtu->pekerjaan_ibu ?? '-' }}</td></tr>
        </table>
    </div>

    <div style="margin-top: 50px; text-align: right;">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>