@extends('layout\v_layout')
@section('content')
<section class="content-header">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h3 class="text-center mb-0">Ringkasan Form</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-striped">
                            <tbody>
                                <tr>
                                    <th><i class="fas fa-user"></i> Nama</th>
                                    <td>{{ $request->nama_lengkap }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-id-card"></i> NIK</th>
                                    <td>{{ $request->nik }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-calendar"></i> Tempat, Tanggal Lahir</th>
                                    <td>{{ $request->tempat_lahir }}, {{ $request->tanggal_lahir }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-phone"></i> No. Telepon</th>
                                    <td>{{ $request->no_tlp }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-envelope"></i> Email</th>
                                    <td>{{ $request->email }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-home"></i> Alamat Tinggal</th>
                                    <td>{{ $request->alamat_tinggal }}, {{ $request->kecamatan_tinggal }}, {{ $request->kabupaten_tinggal }}, {{ $request->provinsi_tinggal }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-building"></i> Nama Perusahaan</th>
                                    <td>{{ $request->nama_perusahaan }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-map-marker-alt"></i> Alamat Perusahaan</th>
                                    <td>{{ $request->alamat_usaha }}, {{ $request->kecamatan_usaha }}, {{ $request->kabupaten_usaha }}, {{ $request->provinsi_usaha }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-store"></i> Status Tempat Usaha</th>
                                    <td>{{ $request->status_tempat_usaha }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-industry"></i> Bidang Usaha</th>
                                    <td>{{ $request->bidang_usaha }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-money-bill"></i> Jumlah Kredit</th>
                                    <td>Rp. {{ $request->jumlah_kredit }},-</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-clock"></i> Jangka Waktu</th>
                                    <td>{{ $request->jangka_waktu }} bulan</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-info-circle"></i> Keterangan Pengguna Kredit</th>
                                    <td>{{ $request->keterangan_pengguna_kredit }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-lock"></i> Jaminan Kredit</th>
                                    <td>{{ $request->jaminan_kredit }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-university"></i> Rekening Bank</th>
                                    <td>{{ $request->rekening_bank }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-bank"></i> Pinjaman Bank Lain</th>
                                    <td>{{ $request->pinjaman_bank_lain }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-map"></i> Wilayah Pengajuan</th>
                                    <td>{{ $request->wilayah_pengajuan }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-right">
                        <a class="btn btn-info" href="{{ route('test.show', 'request') }}">
                            <i class="fas fa-print"></i> Cetak Tiket
                        </a>
                    </div>
                </div>

                @if ($message = Session::get('success'))
                <div class="alert alert-success mt-3">
                    <p>{{ $message }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
