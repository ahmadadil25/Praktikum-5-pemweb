@extends('layouts.app')

@section('content')

<h2>Tambah Tugas</h2>

<form action="/tasks" method="POST">

    @csrf

    <div class="mb-3">

        <label class="form-label">Judul</label>

        <input type="text"
            name="title"
            class="form-control"
            required>

    </div>

    <div class="mb-3">

        <label class="form-label">Deskripsi</label>

        <textarea
            name="description"
            class="form-control"></textarea>

    </div>

    <button class="btn btn-primary">
        Simpan
    </button>

    <a href="/tasks" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection