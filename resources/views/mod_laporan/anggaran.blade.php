@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Laporan Anggaran</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
            <li class="breadcrumb-item active">Laporan Anggaran</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <!-- Filter Rapat dan Tanggal -->
                <form method="GET" action="{{ route('laporan.anggaran') }}" class="mb-4">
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
                            <a href="{{ route('laporan.anggaran') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>

                <!-- Tombol Cetak Laporan -->
                <div class="card-body">
                    <h2 class="card-title">Daftar Laporan Anggaran Rapat</h2>
                    <div class="mb-3">
                        <a href="{{ route('laporan.anggaran.cetak', ['rapat_id' => request('rapat_id')]) }}"
                            class="btn btn-success">
                            <i class="bi bi-printer"></i> Cetak Laporan Anggaran
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="table_id">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Rapat</th>
                                    <th>Tanggal</th>
                                    <th>Rincian Anggaran</th>
                                    <th>Total Anggaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($anggarans as $index => $anggaran)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $anggaran->rapat->perihal }}</td>
                                        <td>{{ \Carbon\Carbon::parse($anggaran->rapat->tgl_rapat)->format('d/m/Y') }}</td>
                                        <td>
                                            <ul>
                                                @foreach ($anggaran->rincianAnggaran as $rincian)
                                                    <li>{{ $rincian->jenis_anggaran }}: Rp
                                                        {{ number_format($rincian->harga_satuan, 0, ',', '.') }} x
                                                        {{ number_format($rincian->jumlah_unit, 0, ',', '.') }} =
                                                        {{ number_format($rincian->total_harga, 0, ',', '.') }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td>Rp {{ number_format($anggaran->total_anggaran, 0, ',', '.') }}</td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection