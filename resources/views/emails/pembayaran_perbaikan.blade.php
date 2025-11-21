<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Perbaikan Pembayaran Diperlukan - SMK Bakti Nusantara 666</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px; }
        .warning-badge { background: #ffc107; color: #212529; padding: 10px 20px; border-radius: 25px; display: inline-block; margin: 20px 0; }
        .info-box { background: white; padding: 20px; border-left: 4px solid #ffc107; margin: 20px 0; }
        .catatan-box { background: #fff3cd; padding: 15px; border: 1px solid #ffeaa7; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SMK Bakti Nusantara 666</h1>
            <p>Penerimaan Peserta Didik Baru (PPDB)</p>
        </div>
        
        <div class="content">
            <div class="warning-badge">
                ⚠️ PERBAIKAN PEMBAYARAN DIPERLUKAN
            </div>
            
            <h2>Kepada Yth. Ananda {{ $nama }}</h2>
            
            <p>Terima kasih telah melakukan pembayaran untuk pendaftaran di SMK Bakti Nusantara 666. Namun, setelah kami verifikasi, terdapat <strong>MASALAH PADA PEMBAYARAN</strong> yang perlu diperbaiki.</p>
            
            <div class="info-box">
                <h3>📋 Detail Pembayaran:</h3>
                <ul>
                    <li><strong>Nomor Pendaftaran:</strong> {{ $noPendaftaran }}</li>
                    <li><strong>Program Keahlian:</strong> {{ $jurusan }}</li>
                    <li><strong>Status Pembayaran:</strong> PERLU PERBAIKAN</li>
                </ul>
            </div>
            
            @if($catatan)
            <div class="catatan-box">
                <h3>📝 Catatan dari Tim Keuangan:</h3>
                <p><strong>{{ $catatan }}</strong></p>
            </div>
            @endif
            
            <h3>🔄 Langkah Perbaikan:</h3>
            <ol>
                <li><strong>Login ke Website PPDB</strong> - Masuk ke akun pendaftaran Ananda</li>
                <li><strong>Periksa Catatan</strong> - Baca dengan teliti catatan dari tim keuangan</li>
                <li><strong>Perbaiki Pembayaran</strong> - Lakukan pembayaran ulang atau upload bukti yang benar</li>
                <li><strong>Upload Bukti Baru</strong> - Upload bukti pembayaran yang sudah diperbaiki</li>
                <li><strong>Tunggu Verifikasi</strong> - Tim keuangan akan melakukan verifikasi ulang</li>
            </ol>
            
            <h3>💡 Kemungkinan Masalah Pembayaran:</h3>
            <ul>
                <li>Jumlah pembayaran tidak sesuai</li>
                <li>Bukti transfer tidak jelas atau terpotong</li>
                <li>Nama pengirim tidak sesuai dengan data pendaftar</li>
                <li>Tanggal transfer tidak valid</li>
                <li>Format file bukti pembayaran tidak didukung</li>
            </ul>
            
            <p><strong>⏰ Batas Waktu:</strong> Harap melakukan perbaikan pembayaran dalam waktu <strong>7 hari</strong> setelah email ini diterima. Jika tidak, pendaftaran dapat dibatalkan.</p>
            
            <p>Untuk melakukan perbaikan pembayaran, silakan login ke website PPDB kami.</p>
            
            <p>Jika ada pertanyaan terkait pembayaran, silakan hubungi customer service kami.</p>
            
            <p>Terima kasih atas kerjasamanya.</p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem PPDB SMK Bakti Nusantara 666<br>
            Mohon tidak membalas email ini</p>
        </div>
    </div>
</body>
</html>