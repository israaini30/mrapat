@extends('layouts.app')
@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Tambah Data Surat</h5>

                    <form action="/surat" method="post">
                        @csrf
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">No. Surat</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="no_surat" value="{{ $nomor_surat }}"
                                    readonly>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jenis Surat</label>
                            <div class="col-sm-10">
                                <select name="jenis_surat" class="form-control" required>
                                    <option value="" disabled selected>Pilih Jenis Surat</option>
                                    @foreach ($tampiljenissurat as $baris)
                                        <option value="{{ $baris->id }}">{{ $baris->jenis_surat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Tanggal Surat</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" name="tgl_surat" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Kepada</label>
                            <div class="col-sm-10">
                                <select name="nama_lembaga[]" id="nama_lembaga" multiple>
                                    @foreach($tampillembaga as $lembaga)
                                        <option value="{{ $lembaga->id }}">{{ $lembaga->nama_lembaga }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <label for="nama_lembaga">Pilih Kepada</label>


                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Perihal</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="perihal" required>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="isi" class="col-sm-2 col-form-label">Isi Surat</label>
                            <div class="col-sm-10">
                                <textarea id="isi" class="form-control" name="isi_surat"></textarea>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Lampiran</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="lampiran" required>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/surat"><button type="button" class="btn btn-secondary">Kembali</button></a>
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

@push('scriptjs')
    <script>
        $(document).ready(function () {
            ClassicEditor
                .create(document.querySelector('#isi'))
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endpush