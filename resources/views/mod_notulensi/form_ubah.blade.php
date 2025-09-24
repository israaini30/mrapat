@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Edit Notulensi</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/beranda">Beranda</a></li>
            <li class="breadcrumb-item"><a href="/notulensi">Notulensi</a></li>
            <li class="breadcrumb-item active">Edit Notulensi</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="/notulensi/{{ $notulensi->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="waktu_catat" class="form-label">Waktu Catat</label>
                            <input type="time" name="waktu_catat" class="form-control"
                                   value="{{ $notulensi->waktu_catat }}">
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="5">{{ $notulensi->catatan }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
