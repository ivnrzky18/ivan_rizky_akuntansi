@extends('layouts.admin')

@section('title', 'Data Backup Akuntansi')

@section('content')
<div class="card p-4 shadow-sm rounded">
    <h3 class="mb-4 text-center fw-semibold">Data Backup Akuntansi</h3>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID Backup</th>
                <th>Nama File</th>
                <th>Tanggal Backup</th>
                <th>ID User</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item->id_backup }}</td>
                <td>{{ $item->nama_file }}</td>
                <td>{{ $item->tanggal_backup }}</td>
                <td>{{ $item->id_user }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection