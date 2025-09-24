@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Laporan Absensi Rapat</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item active">Laporan Absensi</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Absensi</h2>

                    <!-- Filter Rapat dan Tanggal -->
                    <form method="GET" action="{{ route('laporan.absensi') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="rapat_id" class="form-label">Pilih Rapat</label>
                                <select name="rapat_id" id="rapat_id" class="form-select">
                                    <option value="">Semua Rapat</option>
                                    @foreach ($rapats as $rapat)
                                        <option value="{{ $rapat->id }}" {{ request('rapat_id') == $rapat->id ? 'selected' : '' }}>
                                            {{ $rapat->perihal }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                                    value="{{ request('tanggal_mulai') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                                    value="{{ request('tanggal_selesai') }}">
                            </div>
                            <div class="col-md-2 mt-4">
                                <button type="submit" class="btn btn-primary">Cari</button>
                                <a href="{{ route('laporan.absensi') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <!-- Tabel Daftar Hadir -->
                    @if($tampildata->isNotEmpty())
                        <!-- <h4>Detail Rapat</h4>
                        <p><strong>Perihal:</strong> {{ $tampildata[0]->rapat->perihal }}</p>
                        <p><strong>Hari/Tanggal:</strong>
                            {{ \Carbon\Carbon::parse($tampildata[0]->rapat->tgl_rapat)->isoFormat('dddd, D MMMM Y') }}</p>
                        <p><strong>Tempat:</strong> {{ $tampildata->first()->rapat->ruangan->nama_ruangan ?? 'Tidak Diketahui' }}</p> -->

                        <table class="table table-bordered table-striped table-hover" id="table_id">
                            <thead>
                                <tr>
                                    <td>No</td>
                                    <td>Peserta</td>
                                    <td>Rapat</td>
                                    <td>Kehadiran</td>
                                    <td>Waktu Hadir</td>
                                    <td>Edit</td>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($tampildata as $baris)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $baris->peserta->nama_peserta }}</td>
                                        <td>{{ $baris->rapat->perihal }}</td>
                                        <td>{{ $baris->kehadiran }}</td>
                                        <td>{{ $baris->waktu }}</td>
                                        <td>
                                            <!-- Tombol Edit dan Hapus -->
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <a href="{{ route('laporan.absensi.cetak', ['rapat_id' => request('rapat_id')]) }}"
                            class="btn btn-success mt-3">Cetak Laporan</a>
                    @else
                        <p class="mt-4">Data absensi tidak ditemukan untuk kriteria yang dipilih.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection