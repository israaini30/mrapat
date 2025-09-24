@extends('layouts.app')
@section('konten')
<div class="pagetitle">
    <h1>Perangkat</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item active">Perangkat</li>
        </ol>
    </nav>
</div><!-- End Page Title -->
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Perangkat <a href="/perangkat/create"><button class="btn btn-primary btn-sm"
                                data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Tambah Data"
                                type="submit"><i class="fa-solid fa-square-plus"></i></button></a>
                        <a href="/perangkat/cetak"><button class="btn btn-success btn-sm" data-bs-toggle="tooltip"
                                data-bs-placement="left" data-bs-title="Cetak Data" type="submit"><i
                                    class="fa-solid fa-print"></i></button></a>
                    </h2>

                    @foreach($rapatData as $rapat)
                        <h3>Rapat: {{ $rapat->nama_rapat }}</h3>
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <td> No </td>
                                    <td> Nama</td>
                                    <td> Jabatan</td>
                                    <td> Tanggal Lahir</td>
                                    <td> Alamat</td>
                                    <td> Email</td>
                                    <td> HP </td>
                                    <td> Edit </td>
                                    <td> Detail Penugasan </td>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($rapat->perangkat as $index => $perangkat)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $perangkat->nama }}</td>
                                        <td>{{ $perangkat->jabatan->nama_jabatan }}</td>
                                        <td>{{ $perangkat->tgl_lahir }}</td>
                                        <td>{{ $perangkat->alamat }}</td>
                                        <td>{{ $perangkat->email }}</td>
                                        <td>{{ $perangkat->hp }}</td>
                                        <td>
                                            <a href="/perangkat/{{ $perangkat->id }}/edit" class="btn btn-warning btn-sm"
                                                data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Edit Data"><i
                                                    class="fa-solid fa-pen-to-square"></i></a>
                                            <form action="/perangkat/{{ $perangkat->id }}" method="post"
                                                style="display:inline-block;">
                                                @csrf
                                                @method("DELETE")
                                                <button class="btn btn-danger btn-sm" data-bs-toggle="tooltip"
                                                    data-bs-placement="left" data-bs-title="Hapus Data"
                                                    onclick="return confirm('apakah yakin ingin menghapus data?')"><i
                                                        class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                        <td>
                                            <a href="/penugasan/{{ $perangkat->id }}" class="btn btn-info btn-sm"
                                                data-bs-toggle="tooltip" data-bs-placement="left"
                                                data-bs-title="Lihat Penugasan"><i class="fa-solid fa-eye"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endforeach
                </div>
            </div><!-- End News & Updates -->
        </div><!-- End Right side columns -->
    </div>
</section>
@endsection