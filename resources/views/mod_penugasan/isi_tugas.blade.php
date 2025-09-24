@extends('layouts.app')

@section('konten')
<div class="container">
    <h1>Isi Tugas</h1>
    <form action="{{ route('tugas.update', $penugasan->id) }}" method="POST" enctype="multipart/form-data">
        
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi" rows="4" required>{{ old('deskripsi') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="file" class="form-label">Unggah File</label>
            <input type="file" class="form-control" name="file" required>
        </div>
        <button type="submit" class="btn btn-success">Kirim</button>
    </form>
</div>
@endsection