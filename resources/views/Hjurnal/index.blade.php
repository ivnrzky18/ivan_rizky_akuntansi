@extends('layouts.admin')

@section('title', 'Data Hjurnal')

@section('content')
<div class="card p-4 shadow-sm rounded">
    <h3 class="mb-4 text-center fw-semibold">Data Hjurnal</h3>
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Nomor Jurnal</th>
                <th>Jurnal Kode</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
        @foreach($data as $item)
            <tr>
                <td>{{ $item->NomorJurnal }}</td>
                <td>{{ $item->JurnalKode }}</td>
                <td>{{ $item->TanggalSelesai }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
