<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pembayaran Selesai! - SMK Bakti Nusantara 666</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px; }
        .success-badge { background: #28a745; color: white; padding: 10px 20px; border-radius: 25px; display: inline-block; margin: 20px 0; }
        .info-box { background: white; padding: 20px; border-left: 4px solid #28a745; margin: 20px 0; }
        .download-btn { background: #007bff; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 15px 0; }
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
            <div class="success-badge">
                ✅ PEMBAYARAN SELESAI!
            </div>
            
            <h2>Kepada Yth. Ananda {{ $nama }}</h2>
            
            <p>Selamat! Kami dengan senang hati memberitahukan bahwa <strong>PEMBAYARAN ANDA TELAH BERHASIL DIVERIFIKASI</strong> dan proses pendaftaran Ananda di SMK Bakti Nusantara 666 telah <strong>SELESAI</strong>.</p>
            
            <div class="info-box">
                <h3>📋 Detail Pembayaran:</h3>
                <ul>
                    <li><strong>Nomor Pendaftaran:</strong> {{ $noPendaftaran }}</li>
                    <li><strong>Program Keahlian:</strong> {{ $jurusan }}</li>
                    <li><strong>Status Pembayaran:</strong> LUNAS</li>
                    <li><strong>Status Pendaftaran:</strong> SELESAI</li>
                </ul>
            </div>
            
            <h3>🎉 Selamat Datang di Keluarga SMK Bakti Nusantara 666!</h3>
            <p>Ananda resmi menjadi bagian dari keluarga besar SMK Bakti Nusantara 666. Kami bangga menyambut Ananda sebagai siswa baru kami.</p>
            
            <h3>📄 Download Bukti Pendaftaran:</h3>
            <p>Kini Ananda dapat mendownload bukti pendaftaran resmi sebagai tanda bahwa proses pendaftaran telah selesai.</p>
            
            <p>Untuk mendownload bukti pendaftaran, silakan login ke website PPDB kami dan klik tombol "Download Bukti Pendaftaran" di halaman <strong>Status Pendaftaran</strong>.</p>
            
            <h3>📅 Informasi Selanjutnya:</h3>
            <ul>
                <li>Informasi orientasi siswa baru akan diberitahukan kemudian</li>
                <li>Jadwal pengambilan seragam akan diinformasikan melalui website sekolah</li>
                <li>Simpan bukti pendaftaran dengan baik untuk keperluan administrasi</li>
            </ul>
            
            <p>Jika ada pertanyaan, silakan hubungi customer service kami.</p>
            
            <p>Sekali lagi, selamat dan terima kasih telah memilih SMK Bakti Nusantara 666!</p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem PPDB SMK Bakti Nusantara 666<br>
            Mohon tidak membalas email ini</p>
        </div>
    </div>
</body>
</html>