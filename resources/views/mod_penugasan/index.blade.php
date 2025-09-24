@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Penugasan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Beranda</a></li>
            <li class="breadcrumb-item active">Penugasan</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Penugasan</h2>

                    <!-- Tombol Tambah Penugasan -->
                    <a href="{{ url('/penugasan/create') }}" class="btn btn-primary btn-sm mb-3"
                        data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Tambah Penugasan">
                        <i class="fa-solid fa-square-plus"></i> Tambah Penugasan
                    </a>

                    <!-- Form Pencarian -->
                    <form action="{{ url('/penugasan') }}" method="GET">
                        <div class="row mb-3">
                            <!-- Input Pencarian Berdasarkan Perihal Rapat -->
                            <div class="col-md-6">
                                <input type="text" name="cari_perihal" class="form-control"
                                    placeholder="Cari berdasarkan perihal rapat..."
                                    value="{{ request('cari_perihal') }}">
                            </div>

                            <!-- Input Pencarian Berdasarkan Tanggal Rapat -->
                            <div class="col-md-4">
                                <input type="date" name="cari_tanggal" class="form-control"
                                    value="{{ request('cari_tanggal') }}">
                            </div>

                            <!-- Tombol Pencarian -->
                            <div class="col-md-2">
                                <button class="btn btn-primary" type="submit">Cari</button>
                            </div>
                        </div>
                    </form>

                    @foreach($rapatData as $rapat)
                        <div class="mt-4">
                            <h4>Rapat: {{ $rapat->perihal }}</h4>
                            <p><strong>Tanggal Rapat:</strong> {{ $rapat->tgl_rapat }}</p>

                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Peserta</th>
                                        <th>Tugas</th>
                                        <th>Tenggat Waktu</th>
                                        <th>Status</th>
                                        <th>Deskripsi</th>
                                        <th>File</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rapat->penugasan as $index => $penugasan)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $penugasan->peserta->nama_peserta }}</td>
                                            <td>{{ $penugasan->tugas }}</td>
                                            <td>{{ $penugasan->tenggat_waktu }}</td>
                                            <td>
                                                @if($penugasan->status == "proses")
                                                    <span class="badge bg-warning">Proses</span>
                                                @elseif($penugasan->status == "selesai")
                                                    <span class="badge bg-secondary">Selesai</span>
                                                @endif
                                            </td>
                                            <td>{{ $penugasan->deskripsi}}</td>

                                            <td>
                                                @if(Str::endsWith($penugasan->file, ['.jpg', '.jpeg', '.png']))
                                                    <a href="{{ asset('storage/' . $penugasan->file) }}" target="_blank"
                                                        class="btn btn-success btn-sm">
                                                        Lihat Gambar
                                                    </a>
                                                @elseif(Str::endsWith($penugasan->file, ['.pdf']))
                                                    <a href="{{ asset('storage/' . $penugasan->file) }}" target="_blank"
                                                        class="btn btn-primary btn-sm">
                                                        Lihat PDF
                                                    </a>
                                                @else
                                                    Tidak ada file
                                                @endif
                                            </td>
                                            <td>
                                                <a href="/penugasan/{{ $penugasan->id }}" class="btn btn-info btn-sm"
                                                    data-bs-toggle="tooltip" data-bs-placement="left"
                                                    data-bs-title="Lihat Detail"><i class="fa-solid fa-eye"></i></a>
                                                <a href="/penugasan/{{ $penugasan->id }}/edit" class="btn btn-warning btn-sm"
                                                    data-bs-toggle="tooltip" data-bs-placement="left"
                                                    data-bs-title="Edit Data"><i class="fa-solid fa-pen-to-square"></i></a>
                                                <form action="/penugasan/{{ $penugasan->id }}" method="post"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm" data-bs-toggle="tooltip"
                                                        data-bs-placement="left" data-bs-title="Hapus Data"
                                                        onclick="return confirm('Apakah yakin ingin menghapus data?')"><i
                                                            class="fa-solid fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach

                </div>
            </div><!-- End Card -->
        </div>
    </div>
</section>
@endsection