<div>
    <style>
        .page-header {
            /* Plain header: remove boxed gradient and shadows, center text */
            background: transparent;
            border-radius: 0;
            padding: 0.6rem 0; /* small vertical spacing */
            color: #ff6b9d; /* primary pink for title */
            margin-bottom: 1.25rem;
            box-shadow: none;
            text-align: center;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.25rem;
            display: inline-flex; /* inline so parent text-align:center centers it */
            align-items: center;
            gap: 0.6rem;
        }

        .page-subtitle {
            font-size: 0.95rem;
            color: #666;
            opacity: 0.95;
            margin-top: 0.15rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            justify-content: center; /* center the action buttons horizontally */
            align-items: center;
        }

        .btn-new {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(255, 107, 157, 0.35);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }

        .btn-new:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.45);
        }

        .btn-cancel-trans {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(239, 68, 68, 0.35);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }

        .btn-cancel-trans:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.45);
        }

        .transaction-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
        }

        /* Payment Box - LEFT SIDE (Top in Desktop) */
        .payment-box {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 12px 35px rgba(255, 107, 157, 0.12);
            transition: all 0.3s ease;
            order: -1;
        }

        .payment-box:hover {
            box-shadow: 0 15px 45px rgba(255, 107, 157, 0.18);
        }

        /* Content Box - RIGHT SIDE (Product List) */
        .content-box {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 12px 35px rgba(255, 107, 157, 0.12);
            transition: all 0.3s ease;
        }

        .content-box:hover {
            box-shadow: 0 15px 45px rgba(255, 107, 157, 0.18);
        }

        .invoice-header {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            padding: 1.2rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.2);
        }

        .invoice-number {
            font-size: 1.2rem;
            font-weight: 700;
        }

        .search-input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #ff6b9d;
            box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead th {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            padding: 1.2rem 1.5rem;
            text-align: left;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-right: 2px solid rgba(255, 255, 255, 0.3);
        }

        .data-table thead th:first-child {
            border-radius: 12px 0 0 0;
            border-left: none;
        }

        .data-table thead th:last-child {
            border-radius: 0 12px 0 0;
            border-right: none;
        }

        .data-table tbody tr {
            background: white;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table tbody tr:hover {
            background: #fff5f9;
        }

        .data-table tbody td {
            padding: 1.2rem 1.5rem;
            color: #2c3e50;
            border: none;
        }

        .data-table tbody tr:last-child td:first-child {
            border-radius: 0 0 0 12px;
        }

        .data-table tbody tr:last-child td:last-child {
            border-radius: 0 0 12px 0;
        }

        .btn-remove {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-size: 0.85rem;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
            transition: all 0.3s ease;
        }

        .btn-remove:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.35);
        }

        .payment-box {
            background: white;
            border-radius: 18px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.12);
            transition: all 0.3s ease;
            height: fit-content;
        }

        .payment-box:hover {
            box-shadow: 0 12px 35px rgba(255, 107, 157, 0.15);
        }

        .total-section {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            padding: 1.8rem;
            border-radius: 15px;
            margin-bottom: 1.8rem;
            box-shadow: 0 6px 18px rgba(255, 107, 157, 0.25);
            text-align: center;
        }

        .total-label {
            font-size: 0.95rem;
            margin-bottom: 0.8rem;
            opacity: 0.95;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .total-amount {
            font-size: 2.5rem;
            font-weight: 800;
        }

        .payment-label {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.7rem;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.95rem;
        }

        .payment-input {
            width: 100%;
            padding: 1.2rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .payment-input:focus {
            outline: none;
            border-color: #ff6b9d;
            box-shadow: 0 0 0 4px rgba(255, 107, 157, 0.1);
        }

        .change-section {
            background: linear-gradient(135deg, #ffe5f0 0%, #fff0f7 100%);
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 1.8rem;
            border-left: 5px solid #ff6b9d;
        }

        .change-label {
            font-size: 0.95rem;
            color: #7f8c8d;
            margin-bottom: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .change-amount {
            font-size: 2rem;
            font-weight: 800;
            color: #ff6b9d;
        }

        .btn-pay {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(255, 107, 157, 0.35);
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-pay:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.45);
        }

        .btn-pay:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .button-container {
            grid-column: 1;
            margin-top: 1.5rem;
        }

        .disabled-placeholder {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, #e0e0e0 0%, #bdbdbd 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: not-allowed;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;
        }

        .alert-box {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left-color: #10b981;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left-color: #ef4444;
        }

        @media (max-width: 992px) {
            .transaction-grid {
                grid-template-columns: 1fr;
            }

            .payment-box {
                height: auto;
            }
        }
    </style>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <i class="bi bi-cart-check-fill me-2"></i>Transaksi Penjualan
            </div>
            <div class="page-subtitle">Sistem Point of Sale (POS)</div>
        </div>

        <!-- Alert Messages -->
        @if (session()->has('message'))
            <div class="alert-box alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('message') }}
                <button type="button" class="btn-close float-end" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="action-buttons">
            @if (!$transaksiAktif)
                <button class="btn-new" wire:click='transaksiBaru' wire:loading.attr="disabled">
                    <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
                </button>
            @else
                <button class="btn-cancel-trans" wire:click='batalTransaksi' wire:loading.attr="disabled">
                    <i class="bi bi-x-circle me-1"></i> Batal Transaksi
                </button>
            @endif
            <span wire:loading class="text-muted">Loading...</span>
        </div>

        @if ($transaksiAktif)
            <div class="transaction-grid">
                <!-- Left Side - Product List -->
                <div class="content-box">
                    <!-- Invoice Header -->
                    <div class="invoice-header">
                        <div style="font-size: 0.9rem; margin-bottom: 0.3rem;">No. Invoice</div>
                        <div class="invoice-number">{{ $transaksiAktif->kode }}</div>
                    </div>

                    <!-- Search Product -->
                    <input type="text" class="search-input" placeholder="Masukkan kode barang..." wire:model.live='kode'>
                    @error('kode')
                        <div class="alert-box alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ $message }}
                        </div>
                    @enderror

                    <!-- Product Table -->
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($semuaProduk as $produk)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $produk->produk->kode }}</strong></td>
                                        <td>{{ $produk->produk->nama }}</td>
                                        <td>Rp {{ number_format($produk->produk->harga, 0, ',', '.') }}</td>
                                        <td>{{ $produk->jumlah }}</td>
                                        <td><strong>Rp
                                                {{ number_format($produk->produk->harga * $produk->jumlah, 0, ',', '.') }}</strong>
                                        </td>
                                        <td>
                                            <button class="btn-remove" wire:click='hapusProduk({{ $produk->id }})'>
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Belum ada produk ditambahkan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Side - Payment -->
                <div class="payment-box">
                    <!-- Total Section -->
                    <div class="total-section">
                        <div class="total-label">Total Pembayaran</div>
                        <div class="total-amount">Rp {{ number_format($totalSemuaBelanja, 0, ',', '.') }}</div>
                    </div>

                    <!-- Payment Input -->
                    <label style="font-weight: 600; color: #2c3e50; margin-bottom: 0.5rem; display: block;">
                        Jumlah Bayar
                    </label>
                    <input type="number" class="payment-input" placeholder="Masukkan jumlah uang" wire:model.live='bayar'>

                    <!-- Change Section -->
                    <div class="change-section">
                        <div class="change-label">Kembalian</div>
                        <div class="change-amount">Rp {{ number_format($kembalian, 0, ',', '.') }}</div>
                    </div>

                    <!-- Payment Status -->
                    @if ($bayar > 0 && $kembalian < 0)
                        <div class="alert-box alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>Uang Kurang!
                        </div>
                    @elseif($bayar > 0 && $kembalian >= 0)
                        <button class="btn-pay" wire:click='transaksiSelesai' wire:loading.attr="disabled">
                            <i class="bi bi-check-circle me-2"></i>PROSES PEMBAYARAN
                        </button>
                    @else
                        <button class="btn-pay" disabled>
                            MASUKKAN JUMLAH BAYAR
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
