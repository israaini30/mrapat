<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.5;
        }
        .kop {
            text-align: center;
            border-bottom: 2px solid black;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .kop img {
            max-width: 100px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="kop">
        <img src="{{ public_path('logo.jpg') }}" alt="Logo">
        <h3>Nama Lembaga</h3>
        <p>Alamat Lengkap Lembaga</p>
    </div>
    <h4>{{ $dataSurat->judul }}</h4>
    <p>Tanggal: {{ \Carbon\Carbon::parse($dataSurat->tanggal)->format('d-m-Y') }}</p>
    <p>Isi Surat:</p>
    <p>{{ $dataSurat->isi }}</p>
</body>
</html>
