@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Tambah Penugasan</h5>

                    <!-- Form pertama untuk memilih rapat -->
                    <form action="/penugasan/create" method="GET">
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Rapat</label>
                            <div class="col-sm-10">
                                <select name="rapat_id" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Pilih Rapat --</option>
                                    @foreach ($tampilrapat as $rapat)
                                        <option value="{{ $rapat->id }}" {{ old('rapat_id', request('rapat_id')) == $rapat->id ? 'selected' : '' }}>
                                            {{ $rapat->perihal }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </form>

                    <!-- Form kedua muncul jika rapat telah dipilih -->
                    @if($selectedRapat)
                        <form action="/penugasan" method="POST">
                            @csrf
                            <input type="hidden" name="rapat_id" value="{{ $selectedRapat->id }}">

                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Peserta</label>
                                <div class="col-sm-10">
                                    <select name="peserta_id" class="form-control">
                                        <option value="">-- Pilih Peserta --</option>
                                        @foreach ($selectedRapat->peserta as $peserta)
                                            <option value="{{ $peserta->id }}">{{ $peserta->nama_peserta }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Tugas</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="tugas">
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Tenggat Waktu</label>
                                <div class="col-sm-10">
                                    <input type="date" class="form-control" name="tenggat_waktu">
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-10">
                                    <select name="status" class="form-control">
                                        <option value="proses">Proses</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">File (Opsional)</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" name="file">

                                    <!-- Cek apakah file ada (hanya untuk edit) -->
                                    @if (isset($data) && $data->file)
                                        <p class="mt-2">
                                            File saat ini:
                                            <a href="{{ Storage::url($data->file) }}" target="_blank">Lihat file</a>
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <div class="col-sm-12">
                                    <a href="/penugasan"><button type="button"
                                            class="btn btn-secondary">Kembali</button></a>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </div>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</section>
@endsection