@extends('layouts.app')
@section('konten')
<div class="pagetitle">
    <h1>Surat </h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
            <li class="breadcrumb-item active">Surat </li>
        </ol>
    </nav>
</div><!-- End Page Title -->
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Daftar Surat <a href="/surat/create"><button class="btn btn-primary btn-sm"
                                data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Tambah Data"
                                type="submit"><i class="fa-solid fa-square-plus"></i></button></a>
                        <!-- <a href="/surat/cetak"><button class="btn btn-success btn-sm" data-bs-toggle="tooltip"
                                data-bs-placement="left" data-bs-title="Cetak Data" type="submit"><i
                                    class="fa-solid fa-print"></i></button></a> -->

                    </h2>
                    <table class="table table-bordered table-striped table-hover" id="table_id" class="display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Surat</th>
                                <th>Jenis</th>
                                <th>Tanggal</th>
                                <th>Kepada</th>
                                <th>Perihal</th>
                                <th>Isi</th>
                                <th>Lampiran</th>
                                <th>Status</th>
                                <th>Template</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tampildata as $no => $baris)
                                <tr>
                                    <td>{{ $no + 1 }}</td>
                                    <td>{{ $baris->no_surat }}</td>
                                    <td>{{ $baris->jenissurat->jenis_surat }}</td>
                                    <td>{{ \Carbon\Carbon::parse($baris->tgl_surat)->isoFormat('dddd, D MMMM Y') }}</td>
                                    <td>
                                        @if ($baris->lembagas->isNotEmpty())
                                            <ul>
                                                @foreach ($baris->lembagas as $lembaga)
                                                    <li>{{ $lembaga->nama_lembaga }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            Tidak ada lembaga
                                        @endif
                                    </td>
                                    <td>{{ $baris->perihal }}</td>
                                    <td>{!! $baris->isi_surat !!}</td>
                                    <td>{{ $baris->lampiran }}</td>
                                    <td>
                                        @if ($baris->status == 'proses')
                                            <span class="badge bg-primary">proses</span>
                                        @else
                                            <span class="badge bg-secondary">selesai</span>
                                        @endif
                                    </td>
                                    <td>
                                        <!-- <a href="{{ route('surat.downloadWord', $baris->id) }}"
                                            class="btn btn-primary">Cetak
                                        </a> -->
                                        <a href="{{ route('surat.cetak', $baris->id) }}" class="btn btn-primary">Cetak Surat</a>
                                    </td>
                                    <td>
                                        <a href="/surat/{{ $baris->id }}/edit" class="btn btn-warning btn-sm">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="/surat/{{ $baris->id }}" method="post" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Apakah yakin ingin menghapus data?')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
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