@extends('layouts.app')

@section('content')

@php

$total = $tasks->count();
$done = $tasks->where('status',1)->count();

$percent = $total > 0 ? ($done / $total) * 100 : 0;

@endphp

<div class="mb-3">

    <div class="progress">

        <div class="progress-bar bg-success"
        style="width: {{ round($percent) }}%">

            {{ round($percent) }}%

        </div>


</div>

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow">

            <div class="card-header d-flex justify-content-between">

                <h5>Tugas Saya</h5>

                <a href="/tasks/create" class="btn btn-primary btn-sm">

                    <i class="fa fa-plus"></i>
                    Tambah Tugas

                </a>

            </div>

            <div class="card-body">

                @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

                @endif

                <table class="table align-middle">

                    <thead>

                        <tr>
                            <th></th>
                            <th>Tugas</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($tasks as $task)

                        <tr>

                            <td>

                                <form action="/tasks/{{ $task->id }}" method="POST">

                                    @csrf
                                    @method('PUT')

                                    <input type="checkbox"
                                        name="status"
                                        value="1"
                                        onchange="this.form.submit()"
                                        {{ $task->status ? 'checked' : '' }}>

                                </form>

                            </td>

                            <td>

                                @if($task->status)

                                <s>{{ $task->title }}</s>

                                @else

                                {{ $task->title }}

                                @endif

                                <br>

                                <small class="text-muted">

                                    {{ $task->description }}

                                </small>

                            </td>

                            <td>

                                @if($task->status)

                                <span class="badge bg-success">
                                    Selesai
                                </span>

                                @else

                                <span class="badge bg-warning">
                                    Belum
                                </span>

                                @endif

                            </td>

                            <td>

                                <a href="/tasks/{{ $task->id }}/edit"
                                    class="btn btn-warning btn-sm">

                                    <i class="fa fa-edit"></i>

                                </a>

                                <form action="/tasks/{{ $task->id }}"
                                    method="POST"
                                    style="display:inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">

                                        <i class="fa fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection