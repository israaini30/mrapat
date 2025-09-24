<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Surat Keluar</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }

        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            border-bottom: 3px double black;
        }

        .kop-surat img {
            width: 70px;
            height: auto;
        }

        .kop-surat div {
            text-align: center;
            flex: 1;
            margin: 0 10px;
        }

        .kop-surat h2,
        .kop-surat h3,
        .kop-surat p {
            margin: 0;
            line-height: 1.5;
        }

        .garis-dua {
            border-bottom: 3px black;
            margin: 10px 0;
        }

        .content {
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: center;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .footer .kolom {
            width: 40%;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="kop-surat">
        <img src="/images/agam.png" alt="Lambang Kiri">

        <div>
            <h3>PEMERINTAHAN KABUPATEN AGAM</h3>
            <h2>NAGARI KAMANG HILIA</h2>
            <h3>KECAMATAN KAMANG MAGEK</h3>
            <p>Jln. M Saleh Dt Rajo Pangulu, Kamang Hilia Tlp (0752) 7445205 – Kode Pos 26153</p>
        </div>

        <img src="{{ asset('images/logo.jpg') }}" alt="Lambang Kanan">
    </div>

    <div class="garis-dua"></div>

    <div class="content">
        <h2>Laporan Surat Keluar</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Surat</th>
                    <th>Tujuan</th>
                    <th>Tanggal Surat</th>
                    <th>Perihal</th>
                    <th>Jenis Surat</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tampildata as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->no_surat }}</td>
                        <td>
                            @foreach ($item->lembagas as $lembaga)
                                {{ $lembaga->nama_lembaga }}@if (!$loop->last), @endif
                            @endforeach
                        </td>
                        <td>{{ $item->tgl_surat }}</td>
                        <td>{{ $item->perihal }}</td>
                        <td>{{ $item->jenissurat->jenis_surat ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <div class="kolom">
            <p>Sekretaris,</p>
            <br><br>
            <p>(................................................)</p>
        </div>
        <div class="kolom">
            <p>Mengetahui,</p>
            <p>Walinagari Kamang Hilia,</p>

            <br><br>
            <p>(................................................)</p>
        </div>
    </div>
</body>

</html>