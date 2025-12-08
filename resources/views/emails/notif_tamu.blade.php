<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi GuestPro</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

    <div style="background-color: white; padding: 30px; border-radius: 10px; max-width: 500px; margin: auto; border: 1px solid #ddd;">
        
        <h2 style="color: #2563eb; text-align: center;">✨ Pesan Baru Masuk!</h2>
        
        <p>Halo Admin,</p>
        <p>Ada tamu baru saja mengisi buku tamu. Berikut detailnya:</p>
        
        <table style="width: 100%; margin-top: 20px; border-collapse: collapse;">
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #eee; font-weight: bold;">Nama Tamu</td>
                <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $data_tamu->nama }}</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #eee; font-weight: bold;">Pesan</td>
                <td style="padding: 10px; border-bottom: 1px solid #eee;">"{{ $data_tamu->ucapan }}"</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #eee; font-weight: bold;">Waktu</td>
                <td style="padding: 10px; border-bottom: 1px solid #eee;">{{ $data_tamu->created_at->format('d M Y, H:i') }}</td>
            </tr>
        </table>

        <br>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ route('dashboard.pesan') }}" style="background-color: #2563eb; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                Balas Pesan Ini
            </a>
        </div>
        
        <p style="text-align: center; color: #888; font-size: 12px; margin-top: 30px;">
            Dikirim otomatis oleh sistem GuestPro.
        </p>

    </div>

</body>
</html>