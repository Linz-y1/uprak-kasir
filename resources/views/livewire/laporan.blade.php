<div class="container-fluid">
    <style>
        /* set overall page background to the pale pink gradient the user provided */
        body {
            background: linear-gradient(180deg, #fff2f5 0%, #ffe9ec 100%);
        }

        /* Plain centered header (remove boxed card) */
        .page-header {
            background: transparent;
            border-radius: 0;
            padding: 0.8rem 0; /* small vertical spacing */
            color: #ff6b9d; /* title color for contrast on pale background */
            margin-bottom: 1.5rem;
            box-shadow: none;
            text-align: center;
        }

        .page-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin: 0;
            display: inline-flex; /* inline so parent text-align:center centers it */
            align-items: center;
            gap: 0.8rem;
        }

        .page-description {
            font-size: 1rem;
            color: #666;
            opacity: 0.95;
            margin-top: 0.25rem;
            margin-bottom: 0;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 1.8rem;
            box-shadow: 0 8px 24px rgba(255, 107, 157, 0.1);
            transition: all 0.3s ease;
            border-top: 5px solid;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            background: radial-gradient(circle, rgba(255, 107, 157, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(20px, -20px);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(255, 107, 157, 0.18);
        }

        .stat-card.pink {
            border-top-color: #ff6b9d;
        }

        .stat-card.green {
            border-top-color: #10b981;
        }

        .stat-card.orange {
            border-top-color: #f59e0b;
        }

        .stat-card.blue {
            border-top-color: #3b82f6;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #7f8c8d;
            font-weight: 600;
            margin-bottom: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .stat-change {
            font-size: 0.85rem;
            color: #95a5a6;
        }

        .stat-change.positive {
            color: #10b981;
        }

        .content-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.12);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .content-card-header {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            padding: 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content-card-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .content-card-body {
            padding: 2rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 12px 28px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-print {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            box-shadow: 0 6px 16px rgba(255, 107, 157, 0.3);
        }

        .btn-print:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
            text-decoration: none;
            color: white;
        }

        .btn-export {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        }

        .btn-export:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
            text-decoration: none;
            color: white;
        }

        .filter-section {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-input {
            padding: 10px 16px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            flex: 1;
            min-width: 200px;
        }

        .filter-input:focus {
            outline: none;
            border-color: #ff6b9d;
            box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 12px;
        }

        .table {
            margin-bottom: 0;
            border-collapse: collapse;
            width: 100%;
        }

        .table thead th {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            border: none;
            border-right: 2px solid rgba(255, 255, 255, 0.3);
            font-weight: 700;
            padding: 20px 24px;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-align: left;
        }

        .table thead th:first-child {
            border-radius: 12px 0 0 0;
            border-left: none;
        }

        .table thead th:last-child {
            border-radius: 0 12px 0 0;
            border-right: none;
        }

        .table tbody tr {
            background: white;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .table tbody tr:last-child {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background: #fff5f9;
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.1) inset;
        }

        .table tbody td {
            padding: 18px 24px;
            border: none;
            color: #2c3e50;
            vertical-align: middle;
            font-weight: 500;
        }

        .table tbody tr:last-child td:first-child {
            border-radius: 0 0 0 12px;
        }

        .table tbody tr:last-child td:last-child {
            border-radius: 0 0 12px 0;
        }

        .no-data {
            text-align: center;
            padding: 4rem 2rem;
            color: #999;
        }

        .no-data i {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            opacity: 0.3;
            color: #ff6b9d;
        }

        .no-data p {
            margin: 0;
            font-size: 1.1rem;
        }

        .badge-status {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }

        .badge-pending {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeeba 100%);
            color: #856404;
        }

        .currency {
            font-weight: 700;
            color: #ff6b9d;
            font-size: 1.05rem;
        }

        .date-cell {
            color: #7f8c8d;
            font-size: 0.95rem;
        }

        .invoice-id {
            font-weight: 700;
            color: #ff6b9d;
            font-family: 'Courier New', monospace;
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.8rem;
            }

            .content-card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="bi bi-file-earmark-text"></i> Laporan Transaksi
        </h1>
        <p class="page-description">Dashboard lengkap semua transaksi penjualan</p>
    </div>

    <!-- Dashboard Stats -->
    <div class="dashboard-grid">
        <div class="stat-card pink">
            <div class="stat-label">Total Transaksi</div>
            <div class="stat-value">{{ count($semuaTransaksi) }}</div>
            <div class="stat-change positive">↑ Penjualan aktif hari ini</div>
        </div>
        <div class="stat-card blue">
            <div class="stat-label">Status</div>
            <div class="stat-value">100%</div>
            <div class="stat-change positive">Semua berhasil</div>
        </div>
    </div>

    <!-- Content Card -->
    <div class="content-card">
        <div class="content-card-header">
            <h2 class="content-card-title">
                <i class="bi bi-table"></i> Data Transaksi Terbaru
            </h2>
            <div class="action-buttons">
                <a href="{{ url('/cetak') }}" target="_blank" class="btn-action btn-print">
                    <i class="bi bi-printer"></i> Cetak
                </a>
                <button class="btn-action btn-export" onclick="exportToExcel()">
                    <i class="bi bi-download"></i> Export
                </button>
            </div>
        </div>
        <div class="content-card-body">
            <!-- Filter Section -->
            <div class="filter-section">
                <input type="text" class="filter-input" placeholder="Cari nomor invoice atau tanggal...">
            </div>

            <!-- Table -->
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>No Invoice</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($semuaTransaksi as $transaksi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="date-cell">{{ $transaksi->created_at->format('d M Y H:i') }}</td>
                                <td class="invoice-id">{{ $transaksi->kode }}</td>
                                <td class="currency">Rp {{ number_format($transaksi->total, 0, '.', ',') }}</td>
                                <td>
                                    <span class="badge-status badge-success">
                                        <i class="bi bi-check-circle"></i> Berhasil
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="no-data">
                                        <i class="bi bi-inbox"></i>
                                        <p>Tidak ada data transaksi</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function exportToExcel() {
        // Implementasi export ke Excel bisa ditambahkan di sini
        alert('Fitur export akan segera tersedia');
    }
</script>
