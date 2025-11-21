<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kode Verifikasi OTP</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px; }
        .otp-code { background: #fff; border: 2px dashed #007bff; padding: 20px; text-align: center; margin: 20px 0; border-radius: 8px; }
        .otp-number { font-size: 32px; font-weight: bold; color: #007bff; letter-spacing: 5px; }
        .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>PPDB SMK Bakti Nusantara 666</h2>
            <p>Kode Verifikasi Email</p>
        </div>
        <div class="content">
            <p>Halo,</p>
            <p>Anda telah meminta kode verifikasi untuk mendaftar di sistem PPDB SMK Bakti Nusantara 666.</p>
            
            <div class="otp-code">
                <p><strong>Kode OTP Anda:</strong></p>
                <div class="otp-number">{{ $otp }}</div>
            </div>
            
            <p><strong>Penting:</strong></p>
            <ul>
                <li>Kode ini berlaku selama <strong>5 menit</strong></li>
                <li>Jangan bagikan kode ini kepada siapa pun</li>
                <li>Jika Anda tidak meminta kode ini, abaikan email ini</li>
            </ul>
            
            <p>Terima kasih,<br>
            Tim PPDB SMK Bakti Nusantara 666</p>
        </div>
        <div class="footer">
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>