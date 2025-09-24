@extends('layouts.app')

@section('konten')
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Tambah Data</h5>

                    <form action="/rapat" method="post" enctype="multipart/form-data">
                        @csrf

                        <!-- Form Rapat -->
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Surat</label>
                            <div class="col-sm-10">
                                <select name="no_surat" class="form-control" required>
                                    <option value="">- Pilih Surat</option>
                                    @foreach ($tampilsurat as $baris)
                                        <option value="{{ $baris->id }}" {{ old('no_surat') == $baris->id ? 'selected' : '' }}>
                                            {{ $baris->no_surat }} | {{ $baris->tgl_surat }} | {{ $baris->status }} | {{$baris->perihal}}
                                        </option>
                                    @endforeach
                                </select>
                            </div> 
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Perihal</label>
                            <div class="col-sm-10"><input type="text" class="form-control" name="perihal"
                                    value="{{ old('perihal') }}" required></div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Tanggal Rapat</label>
                            <div class="col-sm-10"><input type="date" class="form-control" name="tgl_rapat"
                                    value="{{ old('tgl_rapat') }}" required></div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jam Mulai</label>
                            <div class="col-sm-10"><input type="time" class="form-control" name="jam_mulai"
                                    value="{{ old('jam_mulai') }}" required></div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Jam Selesai</label>
                            <div class="col-sm-10"><input type="time" class="form-control" name="jam_selesai"
                                    value="{{ old('jam_selesai') }}" required></div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Ruangan</label>
                            <div class="col-sm-10">
                                <select name="nama_ruangan" class="form-control" required>
                                    @foreach ($tampilruangan as $baris)
                                        <option value="{{ $baris->id }}" {{ old('nama_ruangan') == $baris->id ? 'selected' : '' }}>
                                            {{ $baris->nama_ruangan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Pimpinan</label>
                            <div class="col-sm-10">
                                <select name="nama_pimpinan" class="form-control" required>
                                    @foreach ($tampilpimpinan as $baris)
                                        <option value="{{ $baris->id }}" {{ old('nama_pimpinan') == $baris->id ? 'selected' : '' }}>
                                            {{ $baris->nama_pimpinan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">Pimpinan</label>
                            <div class="col-sm-10">
                            <select name="sekretaris_id" id="sekretaris_id" class="form-control">
                                    <option value="">Pilih Sekretaris</option>
                                    @foreach($tampilsekretaris as $sekretaris)
                                        <option value="{{ $sekretaris->id }}">{{ $sekretaris->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
    
<!-- Modal Tambah Peserta -->
<div class="modal fade" id="pesertaModal" tabindex="-1" aria-labelledby="pesertaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pesertaModalLabel">Tambah Peserta Rapat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="text" id="searchPeserta" class="form-control mb-3" placeholder="Cari peserta..." >
                <div class="list-group" id="pesertaList">
                    @foreach($tampilpeserta as $peserta)
                        <label class="list-group-item">
                            <input type="checkbox" class="peserta-checkbox" name="peserta[]" value="{{ $peserta->id }}"
                                data-nama="{{ $peserta->nama_peserta }}"
                                {{ in_array($peserta->id, old('peserta', [])) ? 'checked' : '' }}>
                            {{ $peserta->nama_peserta }} - {{ $peserta->jabatan }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Simpan Pilihan</button>
            </div>
        </div>
    </div>
</div>

<!-- Tombol untuk Membuka Modal -->
<div class="mb-3 row">
    <label for="peserta" class="col-sm-2 col-form-label">Peserta Rapat</label>
    <div class="col-sm-10">
        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#pesertaModal">
            Tambah Peserta
        </button>
        <small class="form-text text-muted">Tekan tombol untuk menambah peserta.</small>
    </div>
</div>

<!-- List Peserta Terpilih dalam Textarea -->
<div class="mb-3 row">
    <label for="selectedPeserta" class="col-sm-2 col-form-label">Peserta Terpilih</label>
    <div class="col-sm-10">
        <textarea id="selectedPesertaTextarea" class="form-control" rows="3" readonly></textarea>
    </div>
</div>             
                        <div class="mb-3 row" id="dokumentasi-field" style="display: none;">
                            <label class="col-sm-2 col-form-label">Dokumentasi</label>
                            <div class="col-sm-10"><input type="file" class="form-control" name="dokumentasi"></div>
                        </div>

                        <!-- Form Agenda -->
                        <h5 class="card-title">Tambah Agenda</h5>
                        <div id="agenda-container">
                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Topik Agenda</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" name="topik_agenda[]" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Waktu Agenda</label>
                                <div class="col-sm-10">
                                    <input type="time" class="form-control" name="waktu_agenda[]" required>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">Deskripsi Agenda</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" name="deskripsi_agenda[]" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-10 offset-sm-2">
                                <button type="button" id="add-agenda" class="btn btn-secondary">Tambah Agenda
                                    Lain</button>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="mb-3 row">
                            <div class="col-sm-12">
                                <a href="/rapat"><button type="button" class="btn btn-secondary">Kembali</button></a>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- Script Pencarian dan Pemilihan Peserta -->
<script>
    // Filter Pencarian
    document.getElementById('searchPeserta').addEventListener('keyup', function () {
        const searchText = this.value.toLowerCase();
        document.querySelectorAll('#pesertaList label').forEach(function (item) {
            const itemText = item.textContent.toLowerCase();
            item.style.display = itemText.includes(searchText) ? '' : 'none';
        });
    });

    // Update Daftar Peserta Terpilih
    const selectedPesertaTextarea = document.getElementById('selectedPesertaTextarea');
    const updateSelectedPesertaTextarea = () => {
        const selectedNames = Array.from(document.querySelectorAll('.peserta-checkbox:checked'))
            .map(checkbox => checkbox.getAttribute('data-nama') + ' ✖️')
            .join('\n');
        selectedPesertaTextarea.value = selectedNames;
    };

    document.querySelectorAll('.peserta-checkbox').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            updateSelectedPesertaTextarea();
        });
    });

    // Menghapus Peserta Saat Tombol Silang Diklik
    selectedPesertaTextarea.addEventListener('click', function (event) {
        const lineIndex = selectedPesertaTextarea.value.substr(0, selectedPesertaTextarea.selectionStart).split("\n").length - 1;
        const checkboxes = document.querySelectorAll('.peserta-checkbox');
        const selectedCheckbox = Array.from(checkboxes).filter(checkbox => checkbox.checked)[lineIndex];

        if (selectedCheckbox) {
            selectedCheckbox.checked = false;
            updateSelectedPesertaTextarea();
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const statusSelect = document.getElementById('status');
        const dokumentasiField = document.getElementById('dokumentasi-field');

        // Fungsi untuk cek status dan tampilkan/sembunyikan dokumentasi
        function toggleDokumentasiField() {
            if (statusSelect.value === 'proses') {
                dokumentasiField.style.display = 'flex'; // Tampilkan
            } else {
                dokumentasiField.style.display = 'none'; // Sembunyikan
            }
        }

        // Jalankan fungsi saat halaman dimuat
        toggleDokumentasiField();

        // Jalankan fungsi saat status diubah
        statusSelect.addEventListener('change', toggleDokumentasiField);
    });
</script>
<script>
    document.getElementById('add-agenda').addEventListener('click', function () {
        let agendaContainer = document.createElement('div');
        agendaContainer.innerHTML = `
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Topik Agenda</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="topik_agenda[]" required>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Waktu Agenda</label>
                <div class="col-sm-10">
                    <input type="time" class="form-control" name="waktu_agenda[]" required>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Deskripsi Agenda</label>
                <div class="col-sm-10">
                    <textarea class="form-control" name="deskripsi_agenda[]" required></textarea>
                </div>
            </div>
        `;
        document.getElementById('agenda-container').appendChild(agendaContainer);
    });
</script>
@endsection