@extends('layouts.app')
@section('konten')

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"> Form Tambah data </h5>

                    <form action="/user" method="post">
                        @csrf
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Username</label>
                            <div class="col-sm-10"><input type="email" class="form-control" name="username" required></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label" required>Nama</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="nama"></div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Level Akses</label>
                            <div class="col-sm-10">
                                <select name="level_akses" class="form-control" required>
                                    <option value="1">Admin/Sekretaris</option>
                                    <option value="2">Pimpinan</option>
                                    <option value="3">Bendahara</option>
                                    <option value="3">Peserta</option>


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
                </div>

            </div>
        </div>
    </div>
</section>

@endsection