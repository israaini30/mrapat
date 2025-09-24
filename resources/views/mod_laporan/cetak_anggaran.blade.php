<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penggunaan Dana Rapat</title>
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
            margin-top: 30px;
            text-align: right;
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
        @foreach ($tampildata as $anggaran)
            <p><strong>Perihal:</strong> {{ $anggaran->rapat->perihal ?? 'Tidak Diketahui' }}</p>
            <p><strong>Hari, Tanggal:</strong>
                {{ isset($anggaran->rapat->tgl_rapat) ? \Carbon\Carbon::parse($anggaran->rapat->tgl_rapat)->isoFormat('dddd, D MMMM Y') : 'Tidak Diketahui' }}
            </p>
            <p><strong>Tempat:</strong> {{ $anggaran->rapat->ruangan->nama_ruangan ?? 'Tidak Diketahui' }}</p>
            <p><strong>Pimpinan:</strong> {{ $anggaran->rapat->pimpinan->nama_pimpinan ?? 'Tidak Diketahui' }}</p>
        @endforeach

        <h4>Rincian Pengeluaran:</h4>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Anggaran</th>
                    <th>Jumlah Unit</th>
                    <th>Harga Per Unit</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @foreach ($tampildata as $anggaran)
                    @foreach ($anggaran->rincianAnggaran as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->jenis_anggaran }}</td>
                            <td>{{ $item->jumlah_unit }}</td>
                            <td>Rp {{ number_format($item->harga_satuan, 2, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->jumlah_unit * $item->harga_satuan, 2, ',', '.') }}</td>
                        </tr>
                        @php        $grandTotal += $item->jumlah_unit * $item->harga_satuan; @endphp
                    @endforeach
                @endforeach
                <tr>
                    <td colspan="4"><strong>Total Seluruh</strong></td>
                    <td><strong>Rp {{ number_format($grandTotal, 2, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Kamang Hilia, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</p>
        <p>Bendahara,</p>
        <br><br>
        <p>(................................................)</p>
    </div>
</body>

</html>