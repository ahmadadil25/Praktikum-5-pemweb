@extends('layouts.app')

@section('content')

<h2>Edit Tugas</h2>

<form action="/tasks/{{ $task->id }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">Judul</label>

        <input type="text"
            name="title"
            value="{{ $task->title }}"
            class="form-control">

    </div>

    <div class="mb-3">

        <label class="form-label">Deskripsi</label>

        <textarea
            name="description"
            class="form-control">{{ $task->description }}</textarea>

    </div>

    <div class="mb-3 form-check">

        <input type="checkbox"
            name="status"
            value="1"
            class="form-check-input"
            {{ $task->status ? 'checked' : '' }}>

        <label class="form-check-label">
            Tandai selesai
        </label>

    </div>

    <button class="btn btn-success">
        Update
    </button>

    <a href="/tasks" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection