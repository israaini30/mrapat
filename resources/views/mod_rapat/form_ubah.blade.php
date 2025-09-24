@extends('layouts.app')

@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5>Form Ubah Data Rapat</h5>

                    <form action="/rapat/{{ $data->id }}" method="post" enctype="multipart/form-data">
                        <iframe src="{{ asset("storage/dokumentasi/$data->dokumentasi") }}" width="100%"
                            height="%"></iframe>
                        @csrf
                        @method("PUT")
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Perihal</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="perihal" value="{{ $data->perihal }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Tanggal Rapat</label>
                            <div class="col-sm-10">
                            <input type="date" class="form-control" name="tgl_rapat" value="{{ $data->tgl_rapat ? \Carbon\Carbon::parse($data->tgl_rapat)->format('Y-m-d') : '' }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jam Mulai</label>
                            <div class="col-sm-10">
                                <input type="time" class="form-control" name="jam_mulai" value="{{ $data->jam_mulai }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jam Selesai</label>
                            <div class="col-sm-10">
                                <input type="time" class="form-control" name="jam_selesai"
                                    value="{{ $data->jam_selesai }}">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Ruangan</label>
                            <div class="col-sm-10">
                                <select name="ruang_id" class="form-control">
                                    <option value="{{ $data->ruang_id }}" selected>{{ $data->ruangan->nama_ruangan }}
                                    </option>
                                    @foreach ($tampilruangan as $baris)
                                        @if ($baris->id != $data->ruang_id)
                                            <option value="{{ $baris->id }}">{{ $baris->nama_ruangan }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Pimpinan</label>
                            <div class="col-sm-10">
                                <select name="pimpinan_id" class="form-control">
                                    <option value="{{ $data->pimpinan_id }}" selected>
                                        {{ $data->pimpinan->nama_pimpinan }}</option>
                                    @foreach ($tampilpimpinan as $baris)
                                        @if ($baris->id != $data->pimpinan_id)
                                            <option value="{{ $baris->id }}">{{ $baris->nama_pimpinan }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Sekretaris</label>
                            <div class="col-sm-10">
                                <select name="sekretaris_id" class="form-control" id="sekretaris_id" required>
                                @foreach($tampilsekretaris as $sekretaris)
                                    <option value="{{ $sekretaris->id }}" {{ $data->sekretaris_id == $sekretaris->id ? 'selected' : '' }}>
                                        {{ $sekretaris->name }}
                                    </option>
                                @endforeach
                                </select>
                            </div>
                        </div>
                      
                        <div class="mb-3 row">
    <label class="col-sm-2 col-form-label">Surat</label>
    <div class="col-sm-10">
        <select name="surat_id" class="form-control">
            @if ($data->surat)
                <option value="{{ $data->surat_id }}" selected>{{ $data->surat->no_surat }}</option>
            @else
                <option value="" selected>-- Pilih Surat --</option>
            @endif
            @foreach ($tampilsurat as $baris)
                @if ($baris->id != ($data->surat_id ?? null))
                    <option value="{{ $baris->id }}">{{ $baris->no_surat }}</option>
                @endif
            @endforeach
        </select>
    </div>
</div>


                        <!-- <div class="mb-3">
                            <label for="peserta" class="form-label">Peserta</label>
                            <select name="peserta[]" id="peserta" class="form-control select2" multiple>
                                @foreach($tampilpeserta as $peserta)
                                    <option value="{{ $peserta->id }}" {{ in_array($peserta->id, $selectedPeserta) ? 'selected' : '' }}>
                                        {{ $peserta->nama_peserta }} - {{ $peserta->jabatan }}
                                    </option>
                                @endforeach
                            </select>
                        </div> -->

                        <!-- Modal Edit Peserta -->
                        <div class="modal fade" id="pesertaModal" tabindex="-1" aria-labelledby="pesertaModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="pesertaModalLabel">Edit Peserta Rapat</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Input untuk pencarian peserta -->
                                        <input type="text" id="searchPeserta" class="form-control mb-3" placeholder="Cari peserta...">
                                        
                                        <!-- Daftar peserta dengan checkbox -->
                                        <div class="list-group" id="pesertaList">
                                            @foreach($tampilpeserta as $peserta)
                                                <label class="list-group-item">
                                                    <input type="checkbox" class="peserta-checkbox" name="peserta[]" value="{{ $peserta->id }}"
                                                        data-nama="{{ $peserta->nama_peserta }}"
                                                        {{ in_array($peserta->id, $selectedPeserta) ? 'checked' : '' }}>
                                                    {{ $peserta->nama_peserta }} - {{ $peserta->jabatan }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        <button type="button" class="btn btn-primary" id="savePesertaSelection" data-bs-dismiss="modal">Simpan Pilihan</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol untuk Membuka Modal -->
                        <div class="mb-3 row">
                            <label for="peserta" class="col-sm-2 col-form-label">Peserta Rapat</label>
                            <div class="col-sm-10">
                                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#pesertaModal">
                                    Edit Peserta
                                </button>
                                <small class="form-text text-muted">Tekan tombol untuk menambah atau mengedit peserta.</small>
                            </div>
                        </div>

                        <!-- List Peserta Terpilih dalam Textarea -->
                        <div class="mb-3 row">
                            <label for="selectedPeserta" class="col-sm-2 col-form-label">Peserta Terpilih</label>
                            <div class="col-sm-10">
                                <textarea id="selectedPesertaTextarea" class="form-control" rows="3" readonly></textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Status</label>
                            <div class="col-sm-10">
                                <select name="status" class="form-control">
                                    <option value='dijadwalkan' {{ $data->status == 'dijadwalkan' ? 'selected' : '' }}>
                                        Dijadwalkan</option>
                                    <option value='proses' {{ $data->status == 'proses' ? 'selected' : '' }}>Proses
                                    </option>
                                    <option value='selesai' {{ $data->status == 'selesai' ? 'selected' : '' }}>Selesai
                                    </option>
                                    <option value='batal' {{ $data->status == 'batal' ? 'selected' : '' }}>Batal</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Dokumentasi</label>
                            <div class="col-sm-10">
                                <input type="file" class="form-control" name="dokumentasi">
                                <input type="hidden" name="dokumentasi_lama" value="{{ $data->dokumentasi }}">
                            </div>
                        </div>

                        <h5>Agenda Rapat</h5>
                        <div id="agenda-container">
                            @foreach ($data->agenda as $agenda)
                                <div class="mb-3 agenda-item">
                                    <input type="hidden" name="agenda_ids[]" value="{{ $agenda->id }}">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="form-label">Topik</label>
                                            <input type="text" class="form-control" name="agenda[{{ $agenda->id }}][topik]"
                                                value="{{ $agenda->topik }}">
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label">Waktu</label>
                                            <input type="time" class="form-control" name="agenda[{{ $agenda->id }}][waktu]"
                                                value="{{ $agenda->waktu }}">
                                        </div>
                                        <div class="col-sm-4">
                                            <label class="form-label">Deskripsi</label>
                                            <textarea class="form-control"
                                                name="agenda[{{ $agenda->id }}][deskripsi]">{{ $agenda->deskripsi }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/rapat"><button type="button" class="btn btn-secondary">Kembali</button></a>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div><!-- End News & Updates -->
        </div><!-- End Right side columns -->
    </div>
</section>
<!-- Script untuk Menangani Pencarian dan Pilihan Peserta -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("searchPeserta");
        const pesertaCheckboxes = document.querySelectorAll(".peserta-checkbox");
        const selectedPesertaTextarea = document.getElementById("selectedPesertaTextarea");
        const saveButton = document.getElementById("savePesertaSelection");

        // Fungsi untuk update textarea dengan peserta yang dipilih
        function updateSelectedPeserta() {
            const selectedPeserta = Array.from(pesertaCheckboxes)
                .filter(checkbox => checkbox.checked)
                .map(checkbox => checkbox.dataset.nama);
            selectedPesertaTextarea.value = selectedPeserta.join(", ");
        }

        // Filter peserta berdasarkan input pencarian
        searchInput.addEventListener("input", function () {
            const searchTerm = searchInput.value.toLowerCase();
            pesertaCheckboxes.forEach(checkbox => {
                const label = checkbox.parentElement;
                const namaPeserta = checkbox.dataset.nama.toLowerCase();
                label.style.display = namaPeserta.includes(searchTerm) ? "" : "none";
            });
        });

        // Update peserta yang dipilih ketika tombol "Simpan Pilihan" diklik
        saveButton.addEventListener("click", updateSelectedPeserta);

        // Update ketika ada perubahan pilihan pada checkbox peserta
        pesertaCheckboxes.forEach(checkbox => {
            checkbox.addEventListener("change", updateSelectedPeserta);
        });

        // Inisialisasi tampilan textarea peserta yang dipilih saat halaman dimuat
        updateSelectedPeserta();
    });
</script>
@endsection