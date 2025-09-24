@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Laporan Notulensi</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item active">Laporan Notulensi</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Notulensi</h2>

                    <!-- Filter Rapat dan Tanggal -->
                    <form method="GET" action="{{ route('laporan.notulensi') }}" class="mb-4">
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
                                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
                            </div>
                            <div class="col-md-2 mt-4">
                                <button type="submit" class="btn btn-primary">Cari</button>
                                <a href="{{ route('laporan.notulensi') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <!-- Tabel Daftar Notulensi -->
                    @if($tampildata->isNotEmpty())
                        <table class="table table-bordered table-striped table-hover mt-4" id="table_id">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Perihal Rapat</th>
                                    <th>Hari/Tanggal</th>
                                    <th>Jam Mulai</th>
                                    <th>Pimpinan Rapat</th>
                                    <th>Sekretaris/Notulen</th>
                                    <th>Peserta</th>
                                    <th>Pembahasan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tampildata as $data)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $data->rapat->perihal }}</td>
                                        <td>{{ \Carbon\Carbon::parse($data->rapat->tgl_rapat)->format('l, d M Y') }}</td>
                                        <td>{{ $data->rapat->jam_mulai }}</td>
                                        <td>{{ $data->rapat->pimpinan->nama_pimpinan ?? 'Tidak ada pimpinan' }}</td>
                                        <td>{{ $data->rapat->sekretaris->name ?? 'Tidak ada sekretaris' }}</td>
                                        <td>
                                            @foreach ($data->rapat->peserta as $peserta)
                                                {{ $peserta->nama_peserta }} <br>
                                            @endforeach
                                        </td>
                                        <td>{{ $data->catatan }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <a href="{{ route('laporan.notulensi.cetak', ['rapat_id' => request('rapat_id')]) }}" class="btn btn-success mt-3">Cetak Laporan</a>
                    @else
                        <p class="mt-4">Data notulensi tidak ditemukan untuk kriteria yang dipilih.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
