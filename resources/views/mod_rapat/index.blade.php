@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Rapat</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item active">Rapat</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Rapat
                        @if(auth()->user()->role_id == 1) <!-- Hanya admin yang bisa tambah rapat -->
                            <a href="/rapat/create">
                                <button class="btn btn-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="left"
                                    data-bs-title="Tambah Data" type="submit">
                                    <i class="fa-solid fa-square-plus"></i>
                                </button>
                            </a>
                        @endif
                    </h2>

                    <table class="table table-bordered table-striped table-hover" id="table_id" class="display">
                        <thead>
                            <tr>
                                <td>No</td>
                                <td>Perihal</td>
                                <td>Tanggal</td>
                                <td>Jam Mulai</td>
                                <td>Jam Selesai</td>
                                <td>Ruangan</td>
                                <td>Pimpinan</td>
                                <td>Sekretaris</td>
                                <td>Surat</td>
                                <td>Peserta</td>
                                <td>Status</td>
                                <td>Dokumentasi</td>
                                <td>Aksi</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tampildata as $baris)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $baris->perihal }}</td>
                                    <td>{{ \Carbon\Carbon::parse($baris->tgl_rapat)->isoFormat('dddd, D MMMM Y') }}</td>
                                    <td>{{ $baris->jam_mulai }}</td>
                                    <td>{{ $baris->jam_selesai }}</td>
                                    <td>{{ $baris->ruangan->nama_ruangan }}</td>
                                    <td>{{ $baris->pimpinan->nama_pimpinan }}</td>
                                    <td>{{ $baris->sekretaris ? $baris->sekretaris->name : 'Sekretaris tidak tersedia' }}</td> 
                                 
                                    <td>{{ $baris->surat ? $baris->surat->no_surat : 'Surat tidak tersedia' }}</td>
                                    <td>
                                        <ul>
                                            @foreach($baris->peserta as $peserta)
                                                <li>{{ $peserta->nama_peserta }} - {{ $peserta->jabatan }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        @if($baris->status == "diajukan")
                                            <span class="badge bg-info">Diajukan</span>
                                        @elseif($baris->status == "disetujui")
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($baris->status == "ditolak")
                                            <span class="badge bg-danger">Ditolak</span>
                                        @elseif($baris->status == "dijadwalkan")
                                            <span class="badge bg-primary">Dijadwalkan</span>
                                        @elseif($baris->status == "proses")
                                            <span class="badge bg-warning">Proses</span>
                                        @elseif($baris->status == "selesai")
                                            <span class="badge bg-secondary">Selesai</span>
                                        @endif
                                    </td>
                                    <!-- <td><img src="{{ asset("storage/dokumentasi/$baris->dokumentasi") }}"
                                                                                    class="img-thumbnail" width="30%"></td> -->

                                    <td>
                                        <!-- Tampilkan dokumentasi jika sudah ada -->
                                        @if($baris->dokumentasi)
                                            <img src="{{ asset("storage/dokumentasi/$baris->dokumentasi") }}"
                                                class="img-thumbnail" width="30%">
                                        @endif

                                        <!-- Form upload dokumentasi -->
                                        <form action="/rapat/{{ $baris->id }}/upload-dokumentasi" method="post"
                                            enctype="multipart/form-data" style="display:inline-block;">
                                            @csrf
                                            <div class="input-group mt-2">
                                                <input type="file" class="form-control" name="dokumentasi" required>
                                                <button class="btn btn-success btn-sm" type="submit"
                                                    data-bs-toggle="tooltip" data-bs-placement="left"
                                                    data-bs-title="Upload Dokumentasi">
                                                    <i class="fa-solid fa-upload"></i>
                                                </button>
                                            </div>

                                        </form>
                                    </td>

                                    <td>
                                        <!-- Tombol Kirim Undangan, hanya untuk admin -->
                                        @if(auth()->user()->role_id == 1)
                                            <a href="/rapat/{{ $baris->id }}/edit" class="btn btn-warning btn-sm"
                                                data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Edit Data"><i
                                                    class="fa-solid fa-pen-to-square"></i></a>
                                            <form action="/rapat/{{ $baris->id }}" method="post" style="display:inline-block;">
                                                @csrf
                                                @method("DELETE")
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="tooltip"
                                                    data-bs-placement="left" data-bs-title="Hapus Data"
                                                    onclick="return confirm('Apakah yakin ingin menghapus data?')"><i
                                                        class="fa-solid fa-trash"></i></button>
                                            </form>
                                         
                                        @endif

                                        <!-- Tombol Detail, bisa diakses oleh admin dan pimpinan -->
                                        @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                            <a href="{{ route('rapat.detail', $baris->id) }}" class="btn btn-info btn-sm"
                                                data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Detail Data">
                                                <i class="fa-solid fa-info-circle"></i>
                                            </a>
                                        @endif

                                        <!-- Tombol Persetujuan dan Penolakan untuk Pimpinan -->
                                        @if(auth()->user()->role_id == 2 && strtolower($baris->status) == 'diajukan')
                                            <!-- Tombol Setujui -->
                                            <form action="{{ route('rapat.setujui', ['id' => $baris->id]) }}" method="post"
                                                style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="disetujui" value="1">
                                                <button class="btn btn-success btn-sm" data-bs-toggle="tooltip"
                                                    data-bs-placement="left" data-bs-title="Setujui Rapat">
                                                    <i class="fa-solid fa-check"></i> Setujui
                                                </button>
                                            </form>

                                            <!-- Tombol Tolak -->
                                            <form action="{{ route('rapat.setujui', ['id' => $baris->id]) }}" method="post"
                                                style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="disetujui" value="0">
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="tooltip"
                                                    data-bs-placement="left" data-bs-title="Tolak Rapat">
                                                    <i class="fa-solid fa-times"></i> Tolak
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div><!-- End News & Updates -->
        </div><!-- End Right side columns -->
    </div>
</section>
@endsection