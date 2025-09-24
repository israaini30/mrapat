@extends('layouts.app')

@section('konten')
<div class="container">
    <h1>Laporan Surat </h1>
    <form method="GET" action="{{ route('laporan.surat_keluar') }}">
        <div class="row">
            <!-- Dropdown Jenis Surat -->
            <div class="col-md-4">
                <label for="jenis_surat_id">Jenis Surat</label>
                <select name="jenis_surat_id" id="jenis_surat_id" class="form-control">
                    <option value="">-- Pilih Jenis Surat --</option>
                    @foreach($jenisSurat as $jenis)
                        <option value="{{ $jenis->id }}" {{ request('jenis_surat_id') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->jenis_surat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Input Tanggal Awal -->
            <div class="col-md-3">
                <label for="tanggal_awal">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control"
                    value="{{ request('tanggal_awal') }}">
            </div>

            <!-- Input Tanggal Akhir -->
            <div class="col-md-3">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control"
                    value="{{ request('tanggal_akhir') }}">
            </div>

            <!-- Tombol Cari dan Reset -->
            <div class="col-md-2">
                <label>&nbsp;</label>
                <div class="btn-group btn-block">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="{{ route('laporan.surat_keluar') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>
    <!-- Tombol Cetak -->
    <div class="mt-3">
        <form action="{{ route('cetak.surat') }}" method="GET" target="_blank">
            <input type="hidden" name="jenis_surat_id" value="{{ request('jenis_surat_id') }}">
            <input type="hidden" name="tanggal_awal" value="{{ request('tanggal_awal') }}">
            <input type="hidden" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
            <button type="submit" class="btn btn-success">Cetak Laporan</button>
        </form>
    </div>

    <!-- Tabel Hasil -->
    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Jenis Surat</th>
                <th>Tanggal Surat</th>
                <th>Perihal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($surat as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->no_surat }}</td>
                    <td>{{ $item->jenissurat->jenis_surat }}</td>
                    <td>{{ $item->tgl_surat }}</td>
                    <td>{{ $item->perihal }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection