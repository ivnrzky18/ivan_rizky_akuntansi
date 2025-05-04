@extends('layouts.admin')

@section('title', 'Data Djurnal')

@section('content')
<div class="card p-4 shadow-sm rounded">
    <h3 class="mb-4 text-center fw-semibold">Data Djurnal</h3>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-nowrap">
            <thead class="table-dark">
                <tr>
                    <th>Transaksi ID</th>
                    <th>Jurnal Kode</th>
                    <th>Nomor Perkiraan</th>
                    <th>Tanggal Transaksi</th>
                    <th>Jenis Transaksi</th>
                    <th>Keterangan</th>
                    <th>Debet</th>
                    <th>Kredit</th>
                    <th>Tanggal Posting</th>
                    <th>Keterangan Posting</th>
                    <th>ID User</th>
                </tr>
            </thead>
            <tbody>
            @foreach($data as $item)
                <tr>
                    <td>{{ $item->TransaksiID }}</td>
                    <td>{{ $item->JurnalKode }}</td>
                    <td>{{ $item->NomorPerkiraan }}</td>
                    <td>{{ $item->TanggalTransaksi }}</td>
                    <td>{{ $item->jenis_transaksi }}</td>
                    <td>{{ $item->Keterangan }}</td>
                    <td>{{ number_format($item->debet, 0, ',', '.') }}</td>
                    <td>{{ number_format($item->kredit, 0, ',', '.') }}</td>
                    <td>{{ $item->tanggal_posting }}</td>
                    <td>{{ $item->keterangan_posting }}</td>
                    <td>{{ $item->id_user }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection