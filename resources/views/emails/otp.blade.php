<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #2563eb; padding-bottom: 20px; }
        .otp-box { background: #f0f7ff; border: 2px dashed #2563eb; border-radius: 10px; 
                   text-align: center; padding: 20px; margin: 20px 0; }
        .otp-code { font-size: 36px; font-weight: bold; color: #2563eb; letter-spacing: 8px; }
        .footer { color: #666; font-size: 12px; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>🏠 HousePoint</h2>
    </div>
    
    <p>Halo, <strong>{{ $user->profile->nama_lengkap ?? $user->email }}</strong>!</p>
    <p>Berikut adalah kode OTP untuk verifikasi akun Anda:</p>
    
    <div class="otp-box">
        <span class="otp-code">{{ $otp }}</span>
    </div>
    
    <p>Kode ini berlaku selama <strong>10 menit</strong>. Jangan berikan kode ini kepada siapapun.</p>
    
    <div class="footer">
        <p>Email ini dikirim otomatis. Mohon tidak membalas.</p>
        <p>&copy; {{ date('Y') }} HousePoint</p>
    </div>
</body>
</html>