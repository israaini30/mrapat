
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .kop-surat {
            text-align: center;
        }
        .kop-surat img {
            max-width: 100px;
        }
        .kop-surat h2 {
            margin: 0;
            font-size: 16px;
        }
        .kop-surat p {
            margin: 5px 0;
            font-size: 12px;
        }
        .content {
            margin-top: 30px;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="kop-surat">
        <img src="{{ public_path('storage/kop_surat/logo.png') }}" alt="Logo">
        <h2>LEMBAGA XYZ</h2>
        <p>Alamat Lembaga, Kota, Provinsi</p>
        <p>Email: info@lembaga.xyz | Telp: (123) 456-7890</p>
    </div>
    <hr>
    <div class="content">
        <p>Nomor Surat: {{ $surat->no_surat }}</p>
        <p>Tanggal Surat: {{ $surat->tgl_surat }}</p>
        <p>Lampiran: {{ $surat->lampiran }}</p>
        <p>Perihal: {{ $surat->perihal }}</p>
        <br>
        <p>{!! nl2br(e($surat->isi_surat)) !!}</p>
    </div>
    <div class="footer">
        <p>Hormat Kami,</p>
        <br><br>
        <p><strong>{{ $surat->penandatangan }}</strong></p>
    </div>
</body>
</html>
