<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Selamat! Anda Diterima di SMK Bakti Nusantara 666</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px; }
        .success-badge { background: #28a745; color: white; padding: 10px 20px; border-radius: 25px; display: inline-block; margin: 20px 0; }
        .info-box { background: white; padding: 20px; border-left: 4px solid #007bff; margin: 20px 0; }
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
                🎉 SELAMAT! ANDA DITERIMA
            </div>
            
            <h2>Kepada Yth. Ananda {{ $nama }}</h2>
            
            <p>Dengan bangga kami sampaikan bahwa Ananda telah <strong>DITERIMA</strong> sebagai calon peserta didik baru di SMK Bakti Nusantara 666 untuk tahun ajaran {{ date('Y') }}/{{ date('Y')+1 }}.</p>
            
            <div class="info-box">
                <h3>📋 Detail Penerimaan:</h3>
                <ul>
                    <li><strong>Nomor Pendaftaran:</strong> {{ $noPendaftaran }}</li>
                    <li><strong>Program Keahlian:</strong> {{ $jurusan }}</li>
                    <li><strong>Status:</strong> DITERIMA</li>
                </ul>
            </div>
            
            <h3>🔄 Langkah Selanjutnya:</h3>
            <ol>
                <li><strong>Lakukan Pembayaran</strong> - Silakan melakukan pembayaran biaya pendaftaran</li>
                <li><strong>Upload Bukti Pembayaran</strong> - Login ke sistem PPDB dan upload bukti transfer</li>
                <li><strong>Tunggu Verifikasi Pembayaran</strong> - Tim keuangan akan memverifikasi pembayaran Anda</li>
                <li><strong>Proses Selesai</strong> - Setelah pembayaran terverifikasi, proses pendaftaran selesai</li>
            </ol>
            
            <p><strong>📧 Pemberitahuan:</strong> Kami akan memberitahu Anda jika verifikasi pembayaran telah selesai.</p>
            
            <p><strong>⚠️ Penting:</strong> Harap melakukan pembayaran dalam waktu <strong>7 hari</strong> setelah email ini diterima. Jika tidak, status penerimaan dapat dibatalkan.</p>
            
            <p>Untuk melanjutkan proses pembayaran, silakan login ke website PPDB kami.</p>
            
            <p>Jika ada pertanyaan, silakan hubungi customer service kami.</p>
            
            <p>Terima kasih dan selamat bergabung dengan keluarga besar SMK Bakti Nusantara 666!</p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem PPDB SMK Bakti Nusantara 666<br>
            Mohon tidak membalas email ini</p>
        </div>
    </div>
</body>
</html>