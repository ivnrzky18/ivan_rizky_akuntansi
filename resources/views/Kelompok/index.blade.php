@extends('layouts.admin')

@section('title', 'Data Kelompok')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm rounded">
        <div class="card-body">
            <h4 class="mb-4 text-center">Data Kelompok</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 10%;">No</th>
                            <th>Kelompok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->kelompok }}</td>
                        </tr>
                        @endforeach
                        @if($data->isEmpty())
                        <tr>
                            <td colspan="2" class="text-center text-muted">Tidak ada data kelompok.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
