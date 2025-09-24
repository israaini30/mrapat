@extends('layouts.app') 
@section('konten')
<div class="pagetitle">
    <h1>Status</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item active">Notulensi</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Notulensi
                        <a href="/notulensi/create">
                            <button class="btn btn-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="left"
                                data-bs-title="Tambah Data" type="submit">
                                <i class="fa-solid fa-square-plus"></i>
                            </button>
                        </a>
                        <a href="/notulensi/cetak">
                            <button class="btn btn-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="left"
                                data-bs-title="Cetak Data" type="submit">
                                <i class="fa-solid fa-print"></i>
                            </button>
                        </a>
                    </h2>

                    <!-- Form Pencarian -->
                    <form method="GET" action="{{ url('/notulensi') }}">
                        <div class="input-group mb-3">
                            <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan rapat"
                                value="{{ request()->get('search') }}">
                            <input type="date" name="tanggal" class="form-control" placeholder="Pilih Tanggal Rapat"
                                value="{{ request()->get('tanggal') }}">
                            <button class="btn btn-primary" type="submit">Cari</button>
                        </div>
                    </form>

                    <!-- Tabel Perihal dan Tanggal Rapat -->
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Perihal Rapat</th>
                                <th>Tanggal Rapat</th>
                                <th>Detail Notulen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach($tampildata as $rapat)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $rapat->perihal }}</td>
                                    <td>{{ $rapat->tgl_rapat }}</td>
                                    <td>
                                        <button class="btn btn-info btn-sm" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#detailAgenda{{ $rapat->id }}" aria-expanded="false"
                                            aria-controls="detailAgenda{{ $rapat->id }}">
                                            Detail Notulen
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4">
                                        <div class="collapse" id="detailAgenda{{ $rapat->id }}">
                                            <div class="card card-body">
                                                <h5>Agenda Rapat: {{ $rapat->perihal }}</h5>
                                                
                                                <!-- Tombol Tambah Notulensi di atas tabel notulensi untuk rapat ini -->
                                                <a href="{{ route('notulensi.create', $rapat->id) }}" class="btn btn-primary btn-sm">Tambah Notulensi</a>
                                                
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Waktu Catat</th>
                                                            <th>Catatan</th>
                                                            <th>Aksi</th> <!-- Kolom Aksi untuk Edit -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php $agendaNo = 1; @endphp
                                                        @foreach($rapat->notulensi as $notulensi)
                                                            <tr>
                                                                <td>{{ $agendaNo++ }}</td>
                                                                <td>{{ $notulensi->waktu_catat }}</td>
                                                                <td>{{ $notulensi->catatan }}</td>
                                                                <td>
                                                                    <!-- Tombol Edit -->
                                                                    <a href="/notulensi/{{ $notulensi->id }}/edit"
                                                                        class="btn btn-warning btn-sm">
                                                                        Edit
                                                                    </a>
                                                                    <form action="/notulensi/{{ $notulensi->id }}" method="POST"
                                                                        style="display:inline;">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus notulensi ini?')">
                                                                            Hapus
                                                                        </button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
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
