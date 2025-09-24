@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Detail Anggaran Rapat</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('anggaran.index') }}">Anggaran Rapat</a></li>
            <li class="breadcrumb-item active">Detail Anggaran</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Detail Anggaran Rapat</h2>

                    <!-- Informasi Umum Rapat -->
                    <div class="mb-3">
                        <h4>Rapat</h4>
                        <p><strong>Perihal:</strong> {{ $anggaran->rapat->perihal }}</p>
                        <p><strong>Tanggal Rapat:</strong> {{ \Carbon\Carbon::parse($anggaran->rapat->tgl_rapat)->format('d/m/Y') }}</p>
                    </div>

                    <!-- Rincian Anggaran -->
                    <h4>Rincian Anggaran</h4>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Anggaran</th>
                                <th>Unit</th>
                                <th>Harga Satuan</th>
                                <th>Total Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($anggaran->rincianAnggaran as $index => $rincian)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $rincian->jenis_anggaran }}</td>
                                <td>{{ $rincian->jumlah_unit }}</td>
                                <td>Rp {{ number_format($rincian->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($rincian->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Total Anggaran -->
                    <p><strong>Total Anggaran: Rp {{ number_format($anggaran->total_anggaran, 0, ',', '.') }}</strong></p>

                    <!-- Aksi -->
                    <div class="mt-3">
                        <a href="{{ route('anggaran.edit', $anggaran->id) }}" class="btn btn-warning">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Anggaran
                        </a>
                        <form action="{{ route('anggaran.destroy', $anggaran->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus anggaran ini?')">
                                <i class="fa-solid fa-trash"></i> Hapus Anggaran
                            </button>
                        </form>
                        <a href="{{ route('anggaran.index') }}" class="btn btn-secondary">
                            <i class="fa-solid fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
