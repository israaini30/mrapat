<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Rapat</title>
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
            /* Width for A4 paper */
            height: 297mm;
            /* Height for A4 paper */
            padding: 40px;
            margin: auto;
            text-align: center;
            box-sizing: border-box;
            page-break-inside: avoid;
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
            /* flex: 1; */
            margin-left: 200px;
            
        }
        .header-info .kepada .tempat {
            margin-top: 0px;
            font-weight: bold;
            text-decoration: underline;
            margin-left: 80px;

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

        /* CSS Grid */
        .detail-waktu-tempat {
            display: grid;
            grid-template-columns: 120px auto;
            /* Adjust the width of the label column as needed */
            gap: 10px;
            /* Space between columns */
            margin-bottom: 10px;
            text-align: left;
        }

        .row {
            display: contents;
            /* Makes the grid items align correctly */
        }

        .label {
            font-weight: bold;
            margin-left: 10px;
            /* Add margin to shift label */
            padding-left: 15px;
            /* Add padding to shift value */
        }

        .value {
            text-align: left;
            /* Align text to the left for the value */
            padding-left: 10px;
            /* Add padding to shift value */
        }

        /* Indent the first line of a paragraph */
        .indent-first {
            text-indent: 30px;
            /* Adjust the indentation size as needed */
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
            <img src="/images/agam.png" alt="Lambang Kiri"  width="70" height="auto">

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
            Kamang Hilia, {{ \Carbon\Carbon::parse($rapat->tgl_rapat)->isoFormat('D MMMM Y') }}
        </div>

        <div class="header-info">
            <div class="lampiran">
                <p>Nomor : {{ $rapat->surat->no_surat }}</p>
                <p>Lampiran : -</p>
                <p>Hal : {{ $rapat->perihal }}</p>
            </div>
            
           
            <div class="kepada">
                <p>Kepada Yth:</p>
                <p>{{ $peserta->nama_peserta }}<br>
                {{ $peserta->lembaga->nama_lembaga }}<br>
                    di -<br>
                    </p>
                    <p class="tempat">{{ $rapat->ruangan->lokasi }} Tempat</p>
            </div>
        </div>

        <div class="isi-surat">
            <p class="indent-first">Dengan Hormat,</p>
            <p class="indent-first">Sehubungan dengan akan diadakannya rapat dengan perihal
                {!! strip_tags($isiSurat) !!}, maka bersama dengan ini kami mengundang Bapak/Ibu/Inyiak/ Sdr-i untuk
                dapat hadir meluangkan waktu dalam rapat tersebut, yang Insyaallah dilaksanakan pada:</p>

            <div class="detail-waktu-tempat">
                <div class="row">
                    <span class="label">Tanggal</span>
                    <span class="value">: {{ \Carbon\Carbon::parse($rapat->tgl_rapat)->isoFormat('D MMMM Y') }}</span>
                </div>
                <div class="row">
                    <span class="label">Waktu</span>
                    <span class="value">: {{ \Carbon\Carbon::parse($rapat->jam_mulai)->format('H:i') }} -
                        {{ \Carbon\Carbon::parse($rapat->jam_selesai)->format('H:i') }}</span>
                </div>
                <div class="row">
                    <span class="label">Tempat</span>
                    <span class="value">: {{ $rapat->ruangan->nama_ruangan }}</span>
                </div>
                <div class="row">
                    <span class="label">Agenda &nbsp;   </span>
                    
                    <span class="value">
                        
                            @foreach($rapat->agenda as $agenda)
                                <li>{{ $agenda->topik }}</li>
                            @endforeach
                        
                    </span>
                </div>
            </div>

            <p class="indent-first">Demikian undangan ini kami sampaikan, atas kehadiran dan kerjasamanya kami ucapkan
                terima kasih.</p>
        </div>

        <div class="penutup">
            <div class="ttd">
                <div class="camat">
                </div>
                <div class="walinagari">
                    <p>WALINAGARI KAMANG HILIA</p>
                    <p class="nama">{{ $rapat->pimpinan->nama_pimpinan }}</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
