@extends('layouts.admin')

@section('title', 'Data Jurnal Keluar')

@section('content')
<div class="card p-4 shadow-sm rounded">
    <h3 class="mb-4 text-center fw-semibold">Data Jurnal Keluar</h3>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Nomor Jurnal</th>
                <th>Kode Jurnal</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
            <tr>
                <td>{{ $item->nomor_jurnal }}</td>
                <td>{{ $item->kode_jurnal }}</td>
                <td>{{ $item->tanggal_selesai }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection