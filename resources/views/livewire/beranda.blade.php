<div class="container-fluid">
    <style>

        /* Header without boxed background (plain, centered text) */
        .dashboard-header {
            background: none; /* remove gradient box */
            border-radius: 0;
            padding: 1rem 0; /* lighter spacing */
            color: #ff6b9d; /* primary color for header text */
            max-width: 1100px;
            margin: 0 auto 1.5rem; /* keep centered layout */
            box-shadow: none;
        }

        .dashboard-header-content {
            display: flex;
            justify-content: center; /* center the title block */
            align-items: center;
            gap: 1.5rem;
            position: relative; /* allow absolute positioning of date */
        }

        /* center the title content while allowing the date to sit at the right */
        .header-info {
            margin: 0 auto; /* center horizontally */
            text-align: center;
        }

        .header-info h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: #ff6b9d;
        }

        .header-info p {
            font-size: 1rem;
            color: #666;
            margin-bottom: 0;
        }


        .header-date {
            text-align: right; /* place date to the right */
            background: transparent;
            padding: 0;
            border-radius: 0;
            backdrop-filter: none;
            color: #666;
            min-width: 140px; /* stable width so it stays right-aligned */
            position: absolute; /* pin to the right of the header */
            right: 0;
            top: 50%;
            transform: translateY(-50%);
        }

        .header-date small {
            display: block;
            font-size: 0.85rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .header-date strong {
            display: block;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 1.8rem;
            box-shadow: 0 8px 24px rgba(255, 107, 157, 0.12);
            border-top: 4px solid #ff6b9d;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: -50px;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(255, 107, 157, 0.05) 0%, transparent 70%);
            border-radius: 50%;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(255, 107, 157, 0.18);
        }

        .stat-card.type-users {
            border-top-color: #ff6b9d;
        }

        .stat-card.type-products {
            border-top-color: #10b981;
        }

        .stat-card.type-transactions {
            border-top-color: #f59e0b;
        }

        .stat-card.type-stock {
            border-top-color: #ef4444;
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }

        .stat-icon.pink {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
        }

        .stat-icon.red {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #ff6b9d;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .stat-label {
            font-size: 0.95rem;
            color: #666;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }

        .stat-description {
            font-size: 0.85rem;
            color: #999;
            margin-top: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-header-content {
                flex-direction: column;
                text-align: center;
            }

            .header-date {
                position: static; /* let it flow under the title on small screens */
                margin-top: 1.25rem;
                text-align: center; /* center date on small screens */
                min-width: auto;
                transform: none;
            }
        }

        .card-section {
            background: white;
            border-radius: 18px;
            padding: 2rem;
            box-shadow: 0 8px 24px rgba(255, 107, 157, 0.12);
        }

        .card-section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #ff6b9d;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .card-section-title i {
            font-size: 1.5rem;
        }

        .quick-links {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .quick-link {
            display: flex;
            align-items: center;
            padding: 1.2rem;
            background: linear-gradient(135deg, #fff9fb 0%, #ffe5f0 100%);
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: all 0.3s ease;
            border-left: 4px solid #ff6b9d;
        }

        .quick-link:hover {
            background: linear-gradient(135deg, #ffe5f0 0%, #ffcce0 100%);
            transform: translateX(8px);
            color: #ff6b9d;
        }

        .quick-link i {
            font-size: 1.5rem;
            margin-right: 1rem;
            color: #ff6b9d;
            min-width: 25px;
        }

        .info-card {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            border-radius: 18px;
            padding: 1.8rem;
            color: white;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 24px rgba(255, 107, 157, 0.2);
        }

        .info-card-title {
            font-size: 0.95rem;
            opacity: 0.95;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .info-card-value {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #999;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="dashboard-header-content">
            <div class="header-info">
                <h1>
                    <i class="bi bi-emoji-smile"></i> Good Day, {{ Auth::user()->name }}!
                </h1>
                <p>Selamat datang di Dashboard Aplikasi Kasir</p>
            </div>
            <div class="header-date">
                <small>Tanggal Hari Ini</small>
                <strong>{{ now()->format('d M Y') }}</strong>
            </div>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="stats-grid">
        <!-- Total Users -->
        <div class="stat-card type-users">
            <div class="stat-card-header">
                <div class="stat-icon pink">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="stat-value">{{ $jmlUser }}</div>
            <div class="stat-label">Total Pengguna</div>
            <div class="stat-description">Pengguna aktif sistem</div>
        </div>

        <!-- Total Products -->
        <div class="stat-card type-products">
            <div class="stat-card-header">
                <div class="stat-icon green">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
            </div>
            <div class="stat-value">{{ $jmlProduk }}</div>
            <div class="stat-label">Total Produk</div>
            <div class="stat-description">Produk terdaftar</div>
        </div>

        <!-- Total Transactions -->
        <div class="stat-card type-transactions">
            <div class="stat-card-header">
                <div class="stat-icon orange">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
            </div>
            <div class="stat-value">{{ $jmlTransaksi }}</div>
            <div class="stat-label">Jumlah Transaksi</div>
            <div class="stat-description">Transaksi berhasil</div>
        </div>

        <!-- Total Stock -->
        <div class="stat-card type-stock">
            <div class="stat-card-header">
                <div class="stat-icon red">
                    <i class="bi bi-stack"></i>
                </div>
            </div>
            <div class="stat-value">{{ $jmlStok }}</div>
            <div class="stat-label">Total Stok</div>
            <div class="stat-description">Item dalam stok</div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Quick Info -->
        <div class="card-section">
            <div class="card-section-title">
                <i class="bi bi-lightning-charge-fill"></i> Informasi Penting
            </div>
            <div class="info-card">
                <div class="info-card-title">Status Sistem</div>
                <div class="info-card-value">Siap Digunakan</div>
            </div>
            <div class="info-card" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                <div class="info-card-title">Performa</div>
                <div class="info-card-value">Optimal</div>
            </div>
        </div>

        <!-- Quick Access -->
        <div class="card-section">
            <div class="card-section-title">
                <i class="bi bi-lightning"></i> Akses Cepat
            </div>
            <div class="quick-links">
                <a href="{{ route('produk') }}" class="quick-link" wire:navigate>
                    <i class="bi bi-box-seam"></i>
                    <span>Kelola Produk</span>
                </a>
                <a href="{{ route('user') }}" class="quick-link" wire:navigate>
                    <i class="bi bi-people"></i>
                    <span>Kelola Pengguna</span>
                </a>
                <a href="{{ route('transaksi') }}" class="quick-link" wire:navigate>
                    <i class="bi bi-cart3"></i>
                    <span>Lihat Transaksi</span>
                </a>
                <a href="{{ route('laporan') }}" class="quick-link" wire:navigate>
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Laporan</span>
                </a>
            </div>
        </div>
    </div>
</div>

