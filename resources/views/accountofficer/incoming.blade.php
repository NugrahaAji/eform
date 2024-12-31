@extends('accountofficer.layout')


@section('content')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <div class="row">

                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Incoming Applicant</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="multi-filter-select" class="display table table-striped table-hover">
                                        <thead>
                                        <tr>
                                            <th>NIK</th>
                                            <th>Nama Lengkap</th>
                                            <th>Tempat Lahir</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Nomor Telepon</th>
                                            <th>Email</th>
                                            <th>Alamat Tinggal</th>
                                            <th>Provinsi Tinggal</th>
                                            <th>Kabupaten Tinggal</th>
                                            <th>Kecamatan Tinggal</th>
                                            <th>Nama Perusahaan</th>
                                            <th>Alamat Usaha</th>
                                            <th>Provinsi Usaha</th>
                                            <th>Kabupaten Usaha</th>
                                            <th>kecamatan_usaha</th>
                                            <th>Status Tempat Usaha</th>
                                            <th>Bidang Usaha</th>
                                            <th>Jumlah Kredit</th>
                                            <th>Jangka Waktu</th>
                                            <th>Keterangan</th>
                                            <th>Jaminan</th>
                                            <th>Nama Pasangan</th>
                                            <th>Pekerjaan Pasangan</th>
                                            <th>Alamat Pekerjaan</th>
                                            <th>Jumlah Anak</th>
                                            <th>Nama Ibu Kandung</th>
                                            <th>Rekening Bank</th>
                                            <th>Pinjaman Bank Lain</th>
                                            <th>Wilayah Pengajuan</th>
                                        </tr>
                                        </thead>
                                        
                                        <!-- <tfoot>
                                        <tr>
                                            <th>NIK</th>
                                            <th>Nama Lengkap</th>
                                            <th>Tempat Lahir</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Nomor Telepon</th>
                                            <th>Email</th>
                                            <th>Alamat Tinggal</th>
                                            <th>Provinsi Tinggal</th>
                                            <th>Kabupaten Tinggal</th>
                                            <th>Kecamatan Tinggal</th>
                                            <th>Nama Perusahaan</th>
                                            <th>Alamat Usaha</th>
                                            <th>Provinsi Usaha</th>
                                            <th>Kabupaten Usaha</th>
                                            <th>kecamatan_usaha</th>
                                            <th>Status Tempat Usaha</th>
                                            <th>Bidang Usaha</th>
                                            <th>Jumlah Kredit</th>
                                            <th>Jangka Waktu</th>
                                            <th>Keterangan</th>
                                            <th>Jaminan</th>
                                            <th>Nama Pasangan</th>
                                            <th>Pekerjaan Pasangan</th>
                                            <th>Alamat Pekerjaan</th>
                                            <th>Jumlah Anak</th>
                                            <th>Nama Ibu Kandung</th>
                                            <th>Rekening Bank</th>
                                            <th>Pinjaman Bank Lain</th>
                                            <th>Wilayah Pengajuan</th>
                                        </tr>
                                        </tfoot> -->

                                        <tbody>
                                        @foreach($applicant as $appl)
                                            <tr>
                                                <td>{{ $appl->nik }}</td>
                                                <td>{{ $appl->nama_lengkap }}</td>
                                                <td>{{ $appl->tempat_lahir }}</td>
                                                <td>{{ $appl->tanggal_lahir }}</td>
                                                <td>{{ $appl->no_tlp }}</td>
                                                <td>{{ $appl->email }}</td>
                                                <td>{{ $appl->alamat_tinggal }}</td>
                                                <td>{{ $appl->provinsi_tinggal }}</td>
                                                <td>{{ $appl->kabupaten_tinggal }}</td>
                                                <td>{{ $appl->kecamatan_tinggal }}</td>
                                                <td>{{ $appl->nama_perusahaan }}</td>
                                                <td>{{ $appl->alamat_usaha }}</td>
                                                <td>{{ $appl->provinsi_usaha }}</td>
                                                <td>{{ $appl->kabupaten_usaha }}</td>
                                                <td>{{ $appl->kecamatan_usaha }}</td>
                                                <td>{{ $appl->status_tempat_usaha }}</td>
                                                <td>{{ $appl->bidang_usaha }}</td>
                                                <td>{{ $appl->jumlah_kredit }}</td>
                                                <td>{{ $appl->jangka_waktu }}</td>
                                                <td>{{ $appl->keterangan_pengguna_kredit }}</td>
                                                <td>{{ $appl->jaminan_kredit }}</td>
                                                <td>{{ $appl->nama_pasangan }}</td>
                                                <td>{{ $appl->pekerjaan_pasangan }}</td>
                                                <td>{{ $appl->alamat_pekerjaan }}</td>
                                                <td>{{ $appl->jumlah_anak }}</td>
                                                <td>{{ $appl->nama_ibu_kandung }}</td>
                                                <td>{{ $appl->rekening_bank }}</td>
                                                <td>{{ $appl->pinjaman_bank_lain }}</td>
                                                <td>{{ $appl->wilayah_pengajuan }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
