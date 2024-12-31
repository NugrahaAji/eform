@extends('accountofficer.layout')

@section('content')
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Submission - Permintaan Setor/Tarik</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Rekening</th>
                                <th>Nama Pengguna</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($formSubmissions as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->no_rekening}}</td>
                                <td>{{ $item->nama_pemilik }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
