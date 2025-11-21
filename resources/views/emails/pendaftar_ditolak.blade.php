<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pemberitahuan Status Pendaftaran - SMK Bakti Nusantara 666</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px; }
        .reject-badge { background: #dc3545; color: white; padding: 10px 20px; border-radius: 25px; display: inline-block; margin: 20px 0; }
        .info-box { background: white; padding: 20px; border-left: 4px solid #dc3545; margin: 20px 0; }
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
            <div class="reject-badge">
                ❌ PENDAFTARAN DITOLAK
            </div>
            
            <h2>Kepada Yth. Ananda {{ $nama }}</h2>
            
            <p>Dengan berat hati kami sampaikan bahwa pendaftaran Ananda sebagai calon peserta didik baru di SMK Bakti Nusantara 666 untuk tahun ajaran {{ date('Y') }}/{{ date('Y')+1 }} <strong>TIDAK DAPAT KAMI TERIMA</strong>.</p>
            
            <div class="info-box">
                <h3>📋 Detail Pendaftaran:</h3>
                <ul>
                    <li><strong>Nomor Pendaftaran:</strong> {{ $noPendaftaran }}</li>
                    <li><strong>Program Keahlian:</strong> {{ $jurusan }}</li>
                    <li><strong>Status:</strong> DITOLAK</li>
                </ul>
            </div>
            
            <p>Keputusan ini diambil setelah melalui proses seleksi yang ketat berdasarkan kriteria yang telah ditetapkan sekolah.</p>
            
            <h3>💡 Saran untuk Ananda:</h3>
            <ul>
                <li>Jangan berkecil hati, masih banyak kesempatan lain</li>
                <li>Terus tingkatkan prestasi akademik dan non-akademik</li>
                <li>Pertimbangkan untuk mendaftar di gelombang berikutnya (jika tersedia)</li>
                <li>Cari informasi sekolah lain yang sesuai dengan minat dan bakat</li>
            </ul>
            
            <p>Kami mengucapkan terima kasih atas minat Ananda untuk bergabung dengan SMK Bakti Nusantara 666. Semoga Ananda dapat menemukan sekolah yang tepat dan meraih kesuksesan di masa depan.</p>
            
            <p>Jika ada pertanyaan, silakan hubungi customer service kami.</p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem PPDB SMK Bakti Nusantara 666<br>
            Mohon tidak membalas email ini</p>
        </div>
    </div>
</body>
</html>