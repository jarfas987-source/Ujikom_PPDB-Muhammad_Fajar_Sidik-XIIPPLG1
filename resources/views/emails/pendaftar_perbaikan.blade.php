<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Permintaan Perbaikan Data - SMK Bakti Nusantara 666</title>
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
                ⚠️ PERLU PERBAIKAN DATA
            </div>
            
            <h2>Kepada Yth. Ananda {{ $nama }}</h2>
            
            <p>Terima kasih atas minat Ananda untuk bergabung dengan SMK Bakti Nusantara 666. Setelah kami review, terdapat beberapa hal yang perlu <strong>DIPERBAIKI</strong> pada formulir pendaftaran Ananda.</p>
            
            <div class="info-box">
                <h3>📋 Detail Pendaftaran:</h3>
                <ul>
                    <li><strong>Nomor Pendaftaran:</strong> {{ $noPendaftaran }}</li>
                    <li><strong>Program Keahlian:</strong> {{ $jurusan }}</li>
                    <li><strong>Status:</strong> PERLU PERBAIKAN</li>
                </ul>
            </div>
            
            @if($catatan)
            <div class="catatan-box">
                <h3>📝 Catatan Perbaikan:</h3>
                <p><strong>{{ $catatan }}</strong></p>
            </div>
            @endif
            
            <h3>🔄 Langkah yang Harus Dilakukan:</h3>
            <ol>
                <li><strong>Login ke Website PPDB</strong> - Masuk ke akun pendaftaran Ananda</li>
                <li><strong>Perbaiki Data</strong> - Sesuaikan data/dokumen berdasarkan catatan di atas</li>
                <li><strong>Submit Ulang</strong> - Kirim kembali formulir yang sudah diperbaiki</li>
                <li><strong>Tunggu Verifikasi</strong> - Tim kami akan melakukan review ulang</li>
            </ol>
            
            <p><strong>⏰ Batas Waktu:</strong> Harap melakukan perbaikan dalam waktu <strong>7 hari</strong> setelah email ini diterima. Jika tidak, pendaftaran dapat dibatalkan.</p>
            
            <p>Untuk melakukan perbaikan, silakan login ke website PPDB kami.</p>
            
            <p>Jika ada pertanyaan terkait perbaikan yang diminta, silakan hubungi customer service kami.</p>
            
            <p>Terima kasih atas kerjasamanya.</p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem PPDB SMK Bakti Nusantara 666<br>
            Mohon tidak membalas email ini</p>
        </div>
    </div>
</body>
</html>