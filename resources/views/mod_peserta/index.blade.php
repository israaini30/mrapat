@extends('layouts.app')
@section('konten')
<div class="pagetitle">
    <h1>Peserta</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item active">Peserta</li>
        </ol>
    </nav>
</div><!-- End Page Title -->
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Peserta <a href="/peserta/create"><button class="btn btn-primary btn-sm"
                                data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Tambah Data"
                                type="submit"><i class="fa-solid fa-square-plus"></i></button></a>
                        <!-- <a href="/peserta/cetak"><button class="btn btn-success btn-sm" data-bs-toggle="tooltip"
                                data-bs-placement="left" data-bs-title="Cetak Data" type="submit"><i
                                    class="fa-solid fa-print"></i></button></a> -->

                    </h2>
                    <table class="table table-bordered table-striped table-hover" id="table_id" class="display">
                        <thead>
                            <tr>
                                <td> No </td>
                                <td> Nama Peserta</td>
                                <td> Jabatan</td>
                                <td> Lembaga</td>
                                <td> Email</td>
                                <td> wa </td>
                                <td> Jekel </td>
                                <td> Edit </td>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($tampildata as $baris)
                            <tr>
                                <td>{{$no++}}</td>
                                <td>{{$baris->nama_peserta}}</td>
                                <td>{{$baris->jabatan}}</td>
                                <td>{{$baris->lembaga->nama_lembaga}}</td>
                                <td>{{$baris->email}}</td>
                                <td>{{$baris->wa}}</td>
                                <td>{{$baris->jekel}}</td>
                                <td>
                                    <a href="/peserta/{{ $baris->id }}/edit" class="btn btn-warning btn-sm"
                                        data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Edit Data"><i
                                            class="fa-solid fa-pen-to-square"></i></a>
                                    <form action="/peserta/{{ $baris->id }}" method="post"
                                        style="display:inline-block;">
                                        @csrf
                                        @method("DELETE")
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="tooltip"
                                            data-bs-placement="left" data-bs-title="Hapus Data"
                                            onclick="return confirm('apakkah yakin ingin menghapus data?')"><i
                                                class="fa-solid fa-trash"></i></button>
                                    </form>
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