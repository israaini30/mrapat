@extends('layouts.app')

@section('konten')
<div class="pagetitle">
    <h1>Tambah Notulensi</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/notulensi') }}">Notulensi</a></li>
            <li class="breadcrumb-item active">Tambah Notulensi</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Tambah Notulensi</h5>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('notulensi.store') }}" method="POST">
                        @csrf

                        <!-- Pilih Rapat -->
                        <div class="mb-3">
                            <label for="rapat_id" class="form-label">Pilih Rapat</label>
                            @if ($tampilrapat->count() == 1)
                                <input type="text" class="form-control" value="{{ $tampilrapat[0]->perihal }}" disabled>
                                <input type="hidden" name="rapat_id" value="{{ $tampilrapat[0]->id }}">
                            @else
                                <select class="form-select" id="rapat_id" name="rapat_id" required>
                                    <option value="">-- Pilih Rapat --</option>
                                    @foreach ($tampilrapat as $rapat)
                                        <option value="{{ $rapat->id }}">{{ $rapat->perihal }} - {{ $rapat->tgl_rapat }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                        <!-- Input Dinamis untuk Waktu Catat dan Catatan -->
                        <!-- Input Dinamis untuk Waktu Catat dan Catatan -->
                        <div id="dynamic-fields">
                            <div class="mb-3 row">
                                <label for="waktu_catat" class="col-sm-2 col-form-label">Waktu Catat</label>
                                <div class="col-sm-4">
                                    <input type="time" class="form-control" name="waktu_catat[]" required>
                                </div>
                                <label for="catatan" class="col-sm-2 col-form-label">Catatan</label>
                                <div class="col-sm-4">
                                    <textarea class="form-control" name="catatan[]" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Tambah Catatan -->
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <button type="button" id="add-more" class="btn btn-success">Tambah Catatan</button>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="{{ url('/notulensi') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Notulensi</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tambahkan JavaScript untuk Dinamis Input -->
<script>
    document.getElementById('add-more').addEventListener('click', function () {
        var container = document.getElementById('dynamic-fields');
        var newFields = `
            <div class="mb-3 row dynamic-row">
                <label class="col-sm-2 col-form-label">Waktu Catat</label>
                <div class="col-sm-4">
                    <input type="time" class="form-control" name="waktu_catat[]" required>
                </div>
                <label class="col-sm-2 col-form-label">Catatan</label>
                <div class="col-sm-4">
                    <textarea class="form-control" name="catatan[]" rows="3" required></textarea>
                </div>
                <div class="col-sm-1">
                    <button type="button" class="btn btn-danger remove-field">Hapus</button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', newFields);

        // Tambahkan event listener untuk tombol Hapus
        document.querySelectorAll('.remove-field').forEach(function (button) {
            button.addEventListener('click', function () {
                this.closest('.dynamic-row').remove();
            });
        });
    });
</script>
@endsection