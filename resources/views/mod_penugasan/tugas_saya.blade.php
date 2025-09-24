@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Tugas Saya</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Beranda</a></li>
            <li class="breadcrumb-item active">Tugas Saya</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Tugas Belum Diisi</h2>

                    @if ($tugasBelumDiisi->isEmpty())
                        <p>Tidak ada tugas yang perlu diisi.</p>
                    @else
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Rapat</th>
                                    <th>Tugas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tugasBelumDiisi as $item)
                                    <tr>
                                        <td>{{ $item->rapat->perihal ?? 'Rapat tidak ditemukan' }}</td>
                                        <td>{{ $item->tugas }}</td>
                                        <td>
                                            <a href="{{ route('tugas.isi', $item->id) }}" class="btn btn-primary">Isi Tugas</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    <h2 class="mt-4">Riwayat Tugas yang Telah Diisi</h2>

                    @if ($tugasSudahDiisi->isEmpty())
                        <p>Belum ada tugas yang telah diisi.</p>
                    @else
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama Rapat</th>
                                    <th>Tugas</th>
                                    <th>Deskripsi</th>
                                    <th>File</th>
                                    <th>Tanggal Selesai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tugasSudahDiisi as $item)
                                    <tr>
                                        <td>{{ $item->rapat->perihal ?? 'Rapat tidak ditemukan' }}</td>
                                        <td>{{ $item->tugas }}</td>
                                        <td>{{ $item->deskripsi }}</td>
                                        <td>
                                            <a href="{{ asset('storage/' . $item->file) }}" target="_blank">Lihat File</a>
                                        </td>
                                        <td>{{ $item->updated_at->format('d M Y, H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                </div>
            </div><!-- End Card -->
        </div>
    </div>
</section>
@endsection
