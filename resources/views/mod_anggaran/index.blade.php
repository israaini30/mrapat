@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Anggaran Rapat</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
            <li class="breadcrumb-item active">Anggaran Rapat</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>
                        Daftar Anggaran Rapat
                        <a href="{{ route('anggaran.create') }}" class="btn btn-primary btn-sm float-end" data-bs-toggle="tooltip" data-bs-placement="left" title="Tambah Data">
                            <i class="fa-solid fa-square-plus"></i> Tambah Anggaran Rapat
                        </a>
                    </h2>

                    <!-- Tabel Anggaran Rapat -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="table_id">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Rapat</th>
                                    <th>Tanggal</th>
                                    <th>Total Anggaran</th>
                                    <th>Rincian Anggaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($anggarans as $index => $anggaran)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $anggaran->rapat->perihal }}</td>
                                    <td>{{ \Carbon\Carbon::parse($anggaran->rapat->tgl_rapat)->translatedFormat('d F Y') }}</td>
                                    <td>Rp {{ number_format($anggaran->total_anggaran, 0, ',', '.') }}</td>
                                    <td>
                                        <ul>
                                            @foreach ($anggaran->rincianAnggaran as $rincian)
                                                <li>
                                                    <strong>{{ $rincian->jenis_anggaran }}</strong><br>
                                                    Jumlah Unit: {{ $rincian->jumlah_unit }}<br>
                                                    Harga Per Unit: Rp {{ number_format($rincian->harga_satuan, 0, ',', '.') }}<br>
                                                    Total: Rp {{ number_format($rincian->total_harga, 0, ',', '.') }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        <a href="{{ route('anggaran.show', $anggaran->id) }}" class="btn btn-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Lihat Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('anggaran.edit', $anggaran->id) }}" class="btn btn-warning btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Data">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('anggaran.destroy', $anggaran->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data" onclick="return confirm('Apakah yakin ingin menghapus data?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data anggaran yang tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
