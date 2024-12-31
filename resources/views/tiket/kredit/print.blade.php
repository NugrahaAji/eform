<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            text-align: left;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <section class="content-header">
        <h1>Cetak Form</h1>
        @foreach ($applicant as $apl)
            <?php $fin = $apl ?>
        @endforeach
        <table>
            <tr>
                <th>Kode Pengajuan</th>
                <td>{{ $fin->_id }}</td>
            </tr>
            <tr>
                <th>Nama</th>
                <td>{{ $fin->nama_lengkap }}</td>
            </tr>
            <tr>
                <th>NIK</th>
                <td>{{ $fin->nik }}</td>
            </tr>
            <tr>
                <th>No. Telepon</th>
                <td>{{ $fin->no_tlp }}</td>
            </tr>
            <tr>
                <th>Alamat Tinggal</th>
                <td>{{ $fin->alamat_tinggal }}, {{ $fin->kecamatan_tinggal }}, {{ $fin->kabupaten_tinggal }}, {{ $fin->provinsi_tinggal }}</td>
            </tr>
            <tr>
                <th>Nama Perusahaan</th>
                <td>{{ $fin->nama_perusahaan }}</td>
            </tr>
            <tr>
                <th>Jumlah Kredit</th>
                <td>Rp. {{ $fin->jumlah_kredit }},-</td>
            </tr>
            <tr>
                <th>Jangka Waktu</th>
                <td>{{ $fin->jangka_waktu }} bulan</td>
            </tr>
            <tr>
                <th>Wilayah Pengajuan</th>
                <td>{{ $fin->wilayah_pengajuan }}</td>
            </tr>
        </table>
    </section>
</body>
</html>
