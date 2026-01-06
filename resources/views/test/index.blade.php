<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Provinsi Indonesia</title>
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

        h1 {
            color: #1f2937;
            margin-bottom: 24px;
            font-size: 28px;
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

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🗺️ Data Provinsi Indonesia</h1>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Provinsi</h3>
            <p>{{ $totalProvinces }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Kota/Kabupaten</h3>
            <p>{{ $totalCities }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Kecamatan</h3>
            <p>{{ $totalDistricts }}</p>
        </div>
    </div>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="🔍 Cari provinsi...">
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Provinsi</th>
                    <th>Jumlah Kota/Kab</th>
                    <th>Jumlah Kecamatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="provinceTable">
                @forelse($provinces as $index => $province)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $province->name }}</strong></td>
                    <td><span class="badge">{{ count($province->cities ?? []) }} kota</span></td>
                    <td>{{ $province->getAllDistricts()->count() }} kecamatan</td>
                    <td>
                        <a href="/provinces/{{ $province->_id }}" class="btn">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        Tidak ada data provinsi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    // Simple search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchValue = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#provinceTable tr');

        rows.forEach(row => {
            const provinceName = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase();
            if (provinceName) {
                row.style.display = provinceName.includes(searchValue) ? '' : 'none';
            }
        });
    });
</script>

</body>
</html>
