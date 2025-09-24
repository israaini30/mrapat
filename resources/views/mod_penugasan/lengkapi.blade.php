<h5>Lengkapi Penugasan</h5>
<form action="/penugasan/{{ $penugasan->id }}/lengkapi" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4">{{ $penugasan->deskripsi }}</textarea>
    </div>

    <div class="mb-3">
        <label for="file" class="form-label">Unggah File</label>
        <input type="file" name="file" id="file" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
