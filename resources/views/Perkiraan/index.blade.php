@extends('layouts.admin')

@section('title', 'Data Perkiraan')

@section('content')
<div class="container">
    <h2 class="mb-4">Data Perkiraan</h2>
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID Perkiraan</th>
                        <th>Nomor</th>
                        <th>Nama</th>
                        <th>Tipe</th>
                        <th>Induk</th>
                        <th>Level</th>
                        <th>Kelompok</th>
                        <th>Normal</th>
                        <th>Awal Debet</th>
                        <th>Awal Kredit</th>
                        <th>Mutasi Debet</th>
                        <th>Mutasi Kredit</th>
                        <th>Sisa Debet</th>
                        <th>Sisa Kredit</th>
                        <th>RL Debet</th>
                        <th>RL Kredit</th>
                        <th>NRC Debet</th>
                        <th>NRC Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $item->PerkiraanID }}</td>
                            <td>{{ $item->NomorPerkiraan }}</td>
                            <td>{{ $item->NamaPerkiraan }}</td>
                            <td>{{ $item->tipe }}</td>
                            <td>{{ $item->induk }}</td>
                            <td>{{ $item->level }}</td>
                            <td>{{ $item->Kelompok }}</td>
                            <td>{{ $item->normal }}</td>
                            <td>{{ $item->awal_debet }}</td>
                            <td>{{ $item->awal_kredit }}</td>
                            <td>{{ $item->mut_debet }}</td>
                            <td>{{ $item->mut_kredit }}</td>
                            <td>{{ $item->sisa_debet }}</td>
                            <td>{{ $item->sisa_kredit }}</td>
                            <td>{{ $item->rl_debet }}</td>
                            <td>{{ $item->rl_kredit }}</td>
                            <td>{{ $item->nrc_debet }}</td>
                            <td>{{ $item->nrc_kredit }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection