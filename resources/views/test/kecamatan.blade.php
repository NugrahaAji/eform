<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $city['name'] }} - Detail Kota/Kabupaten</title>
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
            background: #dcfce7;
            color: #166534;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="breadcrumb">
        <a href="/test">🏠 Beranda</a>
        <span>/</span>
        <a href="/test/{{ $province['_id'] }}">{{ $province['name'] }}</a>
        <span>/</span>
        <span>{{ $city['name'] }}</span>
    </div>

    <div class="header">
        <h1>🏙️ {{ $city['name'] }}</h1>
        <p>Daftar Kecamatan di {{ $city['name'] }}, {{ $province['name'] }}</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Kecamatan</h3>
            <p>{{ $city['districts_count'] }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Kelurahan</h3>
            <p>
                @php
                    $totalVillages = 0;
                    foreach($city['districts'] as $district) {
                        $totalVillages += count($district['villages'] ?? []);
                    }
                @endphp
                {{ $totalVillages }}
            </p>
        </div>
    </div>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="🔍 Cari kecamatan...">
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kecamatan</th>
                    <th>Jumlah Kelurahan</th>
                </tr>
            </thead>
            <tbody id="districtTable">
                @foreach($city['districts'] as $index => $district)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $district['name'] }}</strong></td>
                    <td><span class="badge">{{ count($district['villages'] ?? []) }} kelurahan</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchValue = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#districtTable tr');

        rows.forEach(row => {
            const districtName = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase();
            if (districtName) {
                row.style.display = districtName.includes(searchValue) ? '' : 'none';
            }
        });
    });
</script>

</body>
</html>
