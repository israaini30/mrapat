<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Absensi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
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

        h2 {
            text-align: center;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        .signature {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            padding: 0 50px;
        }

        .signature .section {
            text-align: center;
            width: 30%;
        }

        .signature .section p {
            margin: 0;
        }

        .signature .section .signature-name {
            margin-top: 70px;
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

        <img src="/images/logo.jpg" alt="Lambang Kanan">
    </div>

    <h2>Daftar Hadir Rapat</h2>

    @foreach ($tampildata->groupBy('rapat_id') as $rapatId => $absensiItems)
        @php
            $rapat = $absensiItems->first()->rapat;
        @endphp
        <div class="rapat-section">
            <p><strong>Perihal:</strong> {{ $rapat->perihal }}</p>
            <p><strong>Hari, Tanggal:</strong> {{ \Carbon\Carbon::parse($rapat->tgl_rapat)->isoFormat('dddd, D MMMM Y') }}</p>
            <p><strong>Tempat:</strong> {{ $rapat->ruangan->nama_ruangan ?? 'Tidak Diketahui' }}</p>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Jabatan</th>
                        <th>Status Kehadiran</th>
                        <th>Waktu Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($absensiItems as $index => $baris)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $baris->peserta->nama_peserta }}</td>
                            <td>{{ $baris->peserta->jabatan ?? 'Tidak Diketahui' }}</td>
                            <td>{{ $baris->kehadiran }}</td>
                            <td>{{ $baris->waktu }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    <div class="signature">
        <div class="section">
            <p>Kamang Hilia, Sekretaris</p>
            <p class="signature-name">(................................................)</p>
        </div>
        <div class="section">
            <p>Pimpinan Rapat</p>
            <p class="signature-name">(................................................)</p>
        </div>
    </div>
</body>

</html>
