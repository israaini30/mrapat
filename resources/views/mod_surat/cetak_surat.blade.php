<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Undangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            text-align: center;
            width: 100%;
            height: 100%;
        }

        .container {
            width: 210mm;
            height: 297mm;
            padding: 40px;
            margin: auto;
            box-sizing: border-box;
        }

        .kop-surat {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .kop-surat img {
            max-width: 100px;
        }

        .kop-surat div {
            flex-grow: 1;
            text-align: center;
        }

        .kop-surat h2,
        .kop-surat h3 {
            margin: 0;
        }

        .kop-surat p {
            margin: 5px 0;
            font-size: 12px;
        }

        .garis-dua {
            border-bottom: 2px solid #000;
            margin-bottom: 30px;
        }

        .tanggal {
            text-align: right;
            margin-bottom: 20px;
        }

        .header-info {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            padding: 0 20px;
        }

        .header-info .lampiran {
            text-align: left;
            flex: 1;
        }

        .header-info .kepada {
            text-align: left;
            margin-left: 200px;
        }

        .header-info .kepada .tempat {
            margin-top: 0px;
            font-weight: bold;
            text-decoration: underline;
            margin-left: 80px;
        }

        .header-info table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .header-info td {
            padding: 5px 10px;
            vertical-align: top;
        }

        .header-info td strong {
            font-weight: bold;
        }

        .isi-surat {
            margin-bottom: 30px;
            text-align: justify;
        }

        .penutup {
            margin-top: 40px;
            text-align: left;
        }

        .ttd {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }

        .ttd .camat,
        .ttd .walinagari {
            text-align: center;
        }

        .ttd .nama {
            margin-top: 80px;
            font-weight: bold;
            text-decoration: underline;
        }

        .ttd .nip {
            margin-top: -10px;
        }

        .detail-waktu-tempat {
            display: grid;
            grid-template-columns: 120px auto;
            gap: 10px;
            margin-bottom: 10px;
            text-align: left;
        }

        .row {
            display: contents;
        }

        .label {
            font-weight: bold;
            margin-left: 10px;
            padding-left: 15px;
        }

        .value {
            text-align: left;
            padding-left: 10px;
        }

        .agenda {
            margin-top: 30px;
            text-align: left;
            padding-left: 20px;
        }

        .agenda h4 {
            margin-top: 0;
        }

        .agenda ul {
            list-style-type: none;
            padding-left: 0;
            margin: 0;
        }

        .agenda li {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="kop-surat">
            <img src="/images/agam.png" alt="Lambang Kiri" width="70" height="auto">
            <div>
                <h3>PEMERINTAHAN KABUPATEN AGAM</h3>
                <h2>NAGARI KAMANG HILIA</h2>
                <h3>KECAMATAN KAMANG MAGEK</h3>
                <p>Jln. M Saleh. Dt Rajo Pangulu, Kamang Hilia Tlp (0752) 7445205 – Kode Pos 26153</p>
            </div>
            <img src="{{ asset('images/logo.jpg') }}" alt="Lambang Kanan">
        </div>

        <div class="garis-dua"></div>
        <div class="tanggal">
            Kamang Hilia, {{ \Carbon\Carbon::parse($surat->tgl_surat)->format('d F Y') }}
        </div>

        <div class="header-info">
            <table style="width: 100%; border: none;">
                <!-- Header - Nomor, Lampiran, Hal -->
                <tr>
                    <td style="width: 10%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        Nomor

                    </td>
                    <td style="width: 3%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        :<br>

                    </td>
                    <td style="width: 30%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        <strong>{{ $surat->no_surat ?? '-' }}</strong>
                    </td>


                    <td style="width: 30%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        Kepada <br>

                    </td>
                </tr>
                <tr>
                    <td style="width: 10%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        Lampiran

                    </td>
                    <td style="width: 3%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        :<br>

                    </td>
                    <td style="width: 30%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        <strong> {{ $surat->lampiran ?? 'Surat' }} </strong>
                    </td>


                    <td style="width: 30%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        Yth: <strong> Kepala
                            {{ $surat->lembaga->pluck('nama_lembaga')->join(', ') ?? 'Tidak Diketahui' }}</strong>

                    </td>
                </tr>
                <tr>
                    <td style="width: 10%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        Hal

                    </td>
                    <td style="width: 3 %; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        :<br>

                    </td>
                    <td style="width: 30%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        <strong> {{ $surat->jenissurat->jenis_surat ?? 'Surat' }} {{ $surat->perihal ?? '-' }}</strong>
                    </td>


                    <td style="width: 30%; vertical-align: top; text-align: left; padding-bottom: 10px;">
                        di- <br>
                        <strong text-align="center">Tempat</strong>

                    </td>
                </tr>
                <!-- Header - Kepada -->

            </table>
        </div>


        <div class="isi-surat">
            <p style="text-indent: 50px;">Dengan hormat,</p>
            <p style="text-indent: 50px;">
                <?php
$teks = "$surat->isi_surat";

$teks_tanpa_p = strip_tags($teks);

echo $teks_tanpa_p;
                    ?>
            </p style="text-indent: 50px;">
            <p style="text-indent: 50px;">Demikian surat {{ $surat->jenissurat->jenis_surat ?? 'Surat' }} ini
                disampaikan, atas perhatian Bapak
                kami ucapkan terima kasih.</p>
        </div>

        <div class="penutup">
            <div class="ttd">
                <div class="camat"></div>
                <div class="walinagari">
                    <p>WALINAGARI KAMANG HILIA</p>
                    <p class="nama">Drs. Eryanson</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>