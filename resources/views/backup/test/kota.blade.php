<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $province['name'] }} - Detail Provinsi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f5f5f5;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .breadcrumb {
            margin-bottom: 24px;
            font-size: 14px;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb span {
            color: #6b7280;
            margin: 0 8px;
        }

        .header {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 24px;
        }

        .header h1 {
            color: #1f2937;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .header p {
            color: #6b7280;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .stat-card h3 {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .stat-card p {
            font-size: 32px;
            font-weight: bold;
            color: #1f2937;
        }

        .search-box {
            background: white;
            padding: 16px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f9fafb;
        }

        th {
            padding: 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 16px;
            border-top: 1px solid #f3f4f6;
            color: #1f2937;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
        }

        .btn {
            padding: 8px 16px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #5568d3;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="breadcrumb">
        <a href="/test">🏠 Beranda</a>
        <span>/</span>
        <span>{{ $province['name'] }}</span>
    </div>

    <div class="header">
        <h1>📍 {{ $province['name'] }}</h1>
        <p>Daftar Kota/Kabupaten di {{ $province['name'] }}</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Kota/Kabupaten</h3>
            <p>{{ $province['cities_count'] }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Kecamatan</h3>
            <p>
                @php
                    $totalDistricts = 0;
                    foreach($province['cities'] as $city) {
                        $totalDistricts += count($city['districts'] ?? []);
                    }
                @endphp
                {{ $totalDistricts }}
            </p>
        </div>
    </div>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="🔍 Cari kota/kabupaten...">
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kota/Kabupaten</th>
                    <th>Jumlah Kecamatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="cityTable">
                @foreach($province['cities'] as $index => $city)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $city['name'] }}</strong></td>
                    <td><span class="badge">{{ count($city['districts'] ?? []) }} kecamatan</span></td>
                    <td>
                        <a href="/test/{{ $province['_id'] }}/cities/{{ $city['id'] }}" class="btn">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchValue = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#cityTable tr');

        rows.forEach(row => {
            const cityName = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase();
            if (cityName) {
                row.style.display = cityName.includes(searchValue) ? '' : 'none';
            }
        });
    });
</script>

</body>
</html>
