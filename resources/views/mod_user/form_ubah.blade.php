@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data</h5>
                    <form action="/user/{{ $data->id }}" method="post">
                        @csrf
                        @method("PUT")
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-10"><input type="email" class="form-control" name="username" value="{{ $data->email }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Nama</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="nama" value="{{ $data->name }}"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Level Akses</label>
                            <div class="col-sm-10">
                                <select name="level_akses" class="form-control">
                                    <option value={{ $data->role_id }} selected>
                                        @if ($data->role_id == 1)
                                        Admin/Sekretaris
                                        @elseif ($data->role_id == 2)
                                        Pimpinan
                                        @elseif ($data->role_id == 3)
                                        Bendahara
                                        @elseif ($data->role_id == 3)
                                        Peserta
                                        @endif

                                    </option>
                                    <option value="1">Admin/Sekretaris</option>
                                    <option value="2">Pimpinan</option>
                                    <option value="3">Bendahara</option>
                                    <option value="4">Peserta</option>


                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/user"><button type="button" class="btn btn-secondary">Kembali</button></a>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>

                    </form>
                    @endsection
                </div>
            </div><!-- End News & Updates -->
        </div><!-- End Right side columns -->
    </div>
</section>