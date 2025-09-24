<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notulensi Rapat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .header {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
            justify-content: center;
            text-align: center;
            font-size: 12px;
        }

        .header img {
            width: 80px;
            height: auto;
            margin-right: 10px;
        }

        .header div {
            text-align: center;
        }

        .header h4 {
            margin: 5px 0;
            padding: 0;
            font-size: 14px;
        }

        .header p {
            margin-top: 10px;
            font-size: 12px;
        }

        .sub-header {
            text-align: center;
            font-weight: bold;
            margin-top: 15px;
        }

        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .content-table th,
        .content-table td {
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        .content-table td:first-child {
            width: 150px;
            font-weight: bold;
        }

        .divider {
            border: 1px solid black;
            margin: 5px 0;
        }

        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }

        .signature div {
            text-align: center;
            width: 40%;
        }

        .signature .sekretaris,
        .signature .pimpinan {
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <div class="header">
        <img src="{{ asset('images/agam.png') }}" alt="Lambang kiri">
        <div>
            <h4>PEMERINTAH KABUPATEN AGAM</h4>
            <h2>NAGARI KAMANG HILIA</h2>
            <h4>KECAMATAN KAMANG MAGEK</h4>
            <p>Alamat: Jl. Lintas Pintu Koto – Bukittinggi, Nagari Kamang Hilia, Kecamatan Kamang Magek</p>
        </div>
        <img src="{{ asset('images/logo.jpg') }}" alt="Lambang Kanan">
    </div>

    <hr class="divider">

    <div class="sub-header">
        <h4>NOTULEN RAPAT</h4>
    </div>

    @if($notulensis->isNotEmpty())
        <table class="content-table">
            <tr>
                <td>Rapat/Perihal</td>
                <td>: {{ $notulensis->first()->rapat->perihal }}</td>
            </tr>
            <tr>
                <td>Hari/Tanggal</td>
                <td>: {{ \Carbon\Carbon::parse($notulensis->first()->rapat->tgl_rapat)->isoFormat('dddd, D MMMM Y') }}</td>
            </tr>
            <tr>
                <td>Waktu</td>
                <td>: {{ $notulensis->first()->rapat->jam_mulai }} s/d selesai</td>
            </tr>
        </table>

        <h5>Pimpinan Rapat</h5>
        <table class="content-table">
            <tr>
                <td>Ketua</td>
                <td>: {{ $notulensis->first()->rapat->pimpinan->nama_pimpinan ?? 'Eryanson' }}</td>
            </tr>
            <tr>
                <td>Notulen</td>
                <td>: {{ $notulensis->first()->rapat->sekretaris->name ?? 'Hanif Putra' }}</td>
            </tr>
        </table>

        <h5>Peserta Rapat</h5>
        <ul>
            @foreach ($notulensis->first()->rapat->peserta as $index => $peserta)
                <li>{{ $index + 1 }}. {{ $peserta->nama_peserta }} - {{ $peserta->jabatan }}</li>
            @endforeach
        </ul>

        <h5>Pembahasan</h5>
        <ul>
            @foreach ($notulensis as $notulensi)
                <li>{{ $notulensi->catatan }}</li>
            @endforeach
        </ul>
    @else
        <p>Tidak ada notulensi untuk rapat ini.</p>
    @endif

    <div class="signature">
        <div class="sekretaris">
            <p>Kamang Hilia, Sekretaris</p>
            <p style="margin-top: 70px;">
                (  {{ $notulensis->first()->rapat->sekretaris->name ?? 'Nama Sekretaris Tidak Tersedia' }}  ) 
            </p>
        </div>
        <div class="pimpinan">
            <p> Pimpinan Rapat</p>
            <p style="margin-top: 70px;">
                (  {{ $notulensis->first()->rapat->pimpinan->nama_pimpinan ?? 'Nama Pimpinan Tidak Tersedia' }}  )
            </p>
        </div>
    </div>

</body>

</html>