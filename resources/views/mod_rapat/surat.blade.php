<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Rapat</title>
</head>
<body>
    <h2>Surat Undangan Rapat</h2>
    <p>Nomor Surat: {{ $rapat->surat->no_surat }}</p>
    <p>Perihal: {{ $rapat->perihal }}</p>
    <p>Tanggal Rapat: {{ \Carbon\Carbon::parse($rapat->tgl_rapat)->isoFormat('dddd, D MMMM Y') }}</p>
    <p>Waktu: {{ $rapat->jam_mulai }} - {{ $rapat->jam_selesai }}</p>
    <p>Tempat: {{ $rapat->ruangan->nama_ruangan }}</p>
    <p>Pimpinan: {{ $rapat->pimpinan->nama_pimpinan }}</p>
    <p>Peserta:</p>
    <ul>
        @foreach($rapat->peserta as $peserta)
            <li>{{ $peserta->nama_peserta }} - {{ $peserta->jabatan }}</li>
        @endforeach
    </ul>
    <p>Demikian surat ini kami sampaikan. Atas perhatian dan kehadiran Bapak/Ibu, kami ucapkan terima kasih.</p>
    <p>Hormat kami,</p>
    <p>{{ $rapat->pimpinan->nama_pimpinan }}</p>
</body>
</html>
