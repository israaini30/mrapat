@extends('layouts.app')
@section('konten')
<div class="pagetitle">
    <h1>Jabatan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item active">Jabatan</li>
        </ol>
    </nav>
</div><!-- End Page Title -->
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Jabatan <a href="/jabatan/create"><button class="btn btn-primary btn-sm"
                                data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Tambah Data"
                                type="submit"><i class="fa-solid fa-square-plus"></i></button></a>
                        <a href="/jabatan/cetak"><button class="btn btn-success btn-sm" data-bs-toggle="tooltip"
                                data-bs-placement="left" data-bs-title="Cetak Data" type="submit"><i
                                    class="fa-solid fa-print"></i></button></a>

                    </h2>
                    <table class="table table-bordered table-striped table-hover" id="table_id" class="display">
                        <thead>
                            <tr>
                                <td> No </td>
                                <td> Nama Jabatan</td>
                                <td> Edit </td>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($tampildata as $baris)
                            <tr>
                                <td>{{$no++}}</td>
                                <td>{{$baris->nama_jabatan}}</td>
                                <td>
                                    <a href="/jabatan/{{ $baris->id }}/edit" class="btn btn-warning btn-sm"
                                        data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Edit Data"><i
                                            class="fa-solid fa-pen-to-square"></i></a>
                                    <form action="/jabatan/{{ $baris->id }}" method="post"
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