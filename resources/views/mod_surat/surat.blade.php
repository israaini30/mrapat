<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        .kop-surat { text-align: center; margin-bottom: 20px; }
        .kop-surat h3, .kop-surat p { margin: 0; }
        .content { text-align: justify; line-height: 1.5; }
        .footer { text-align: right; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h3>PEMERINTAH KABUPATEN AGAM</h3>
        <p>NAGARI KAMANG HILIA</p>
        <p>KECAMATAN KAMANG MAGEK</p>
        <p>Jln. M Saleh. Dt Rajo Pangulu, Kamang Hilia Tlp (0752) 7445205</p>
        <hr>
    </div>

    <div class="content">
        <p>Kamang Hilia, {{ \Carbon\Carbon::parse($surat->tanggal)->format('d F Y') }}</p>
        <p><strong>Nomor:</strong> {{ $surat->no_surat }}</p>
        <p><strong>Lampiran:</strong> {{ $surat->lampiran }}</p>
        <p><strong>Hal:</strong> {{ optional($surat->jenissurat)->jenis_surat }} {{ $surat->perihal }}</p>
        <br>
        <p>Yth. {{ $surat->lembaga->pluck('nama_lembaga')->join(', ') }}</p>
        <p>Di - Tempat</p>
        <br>
        <p>Dengan Hormat,</p>
        <p>{{ $surat->isi_surat }}</p>
        <br>
        <p>Demikian surat ini kami sampaikan, atas perhatian Bapak/Ibu kami ucapkan terima kasih.</p>
    </div>

    <div class="footer">
        <p>Mengetahui,</p>
        <p>Wali Nagari Kamang Hilia</p>
        <br><br>
        <p><strong>Drs. Eryanson</strong></p>
    </div>
</body>
</html>
