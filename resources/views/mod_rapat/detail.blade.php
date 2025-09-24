@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Detail Surat Rapat</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/rapat">Rapat</a></li>
            <li class="breadcrumb-item active">Detail Surat</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>{{ $rapat->perihal }}</h2>

                    <div class="detail">
                        <p><strong>Tanggal:</strong>
                            {{ \Carbon\Carbon::parse($rapat->tgl_rapat)->isoFormat('D MMMM Y') }}</p>
                        <p><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($rapat->jam_mulai)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($rapat->jam_selesai)->format('H:i') }} WIB
                        </p>
                        <p><strong>Ruangan:</strong> {{ $rapat->ruangan->nama_ruangan }}</p>
                        <p><strong>Pimpinan:</strong> {{ $rapat->pimpinan->nama_pimpinan }}</p>
                    </div>


                    <!-- Tambahkan jarak di sini -->
                    <div class="mb-3 row mt-4"> <!-- mt-4 menambah margin-top sebesar 1.5rem -->
                        <div class="col-sm-12">
                            <a href="/rapat">
                                <button type="button" class="btn btn-secondary">Kembali</button>
                            </a>
                        </div>
                    </div>

                    <h4>Peserta:</h4>
                    <ul class="list-group">
                        @foreach($rapat->peserta as $peserta)
                            <li class="list-group-item">
                                {{ $peserta->nama_peserta }} - {{ $peserta->jabatan }}
                                <a href="{{ route('rapat.cetakUndangan', ['id' => $rapat->id, 'peserta_id' => $peserta->id]) }}"
                                    class="btn btn-sm btn-success float-end">
                                    <i class="fa-solid fa-print"></i> Cetak Undangan
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <h4>Agenda:</h4>
                    @if($rapat->agenda->isEmpty())
                        <p>Belum ada agenda yang ditambahkan.</p>
                    @else
                        <ul class="list-group">
                            @foreach($rapat->agenda as $agenda)
                                <li class="list-group-item">
                                    <strong>Topik:</strong> {{ $agenda->topik }}<br>
                                    <strong>Waktu:</strong> {{ \Carbon\Carbon::parse($agenda->waktu)->format('H:i') }} WIB<br>
                                    <strong>Deskripsi:</strong> {{ $agenda->deskripsi }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <h4>Dokumentasi:</h4>
                    @if($rapat->dokumentasi)
                                        @php
                                            $dokumentasiUrl = asset("storage/dokumentasi/{$rapat->dokumentasi}");
                                            $fileExtension = pathinfo($rapat->dokumentasi, PATHINFO_EXTENSION);
                                        @endphp
                                        @if(in_array($fileExtension, ['pdf']))
                                            <iframe src="{{ $dokumentasiUrl }}" style="max-width: 200px; height: auto;"></iframe>
                                        @elseif(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                                            <img src="{{ $dokumentasiUrl }}" alt="Dokumentasi Rapat" style="max-width: 20%; height: auto;">
                                        @else
                                            <a href="{{ $dokumentasiUrl }}" target="_blank" class="btn btn-primary">
                                                <i class="fa-solid fa-file"></i> Unduh Dokumentasi
                                            </a>
                                        @endif
                    @else
                        <p>Belum ada dokumentasi yang diunggah.</p>
                    @endif


                </div>
            </div>
        </div>
    </div>
</section>
<script>
    document.getElementById('tambahRincian').addEventListener('click', function () {
        var rincianContainer = document.getElementById('rincianAnggaran');
        var newRincian = document.createElement('div');
        newRincian.classList.add('rincian-item', 'mb-2');
        newRincian.innerHTML = `
        <input type="text" class="form-control mb-1" name="jenis_anggaran[]" placeholder="Jenis Anggaran">
        <input type="number" class="form-control" name="jumlah_anggaran[]" placeholder="Jumlah Anggaran">
    `;
        rincianContainer.appendChild(newRincian);
    });
</script>
@endsection