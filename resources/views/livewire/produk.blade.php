<div>
    <style>
        /* Plain header (remove boxed background) */
        .page-header {
            background: transparent;
            border-radius: 0;
            padding: 0.5rem 0; /* small vertical spacing */
            color: #ff6b9d; /* primary color for title */
            margin-bottom: 1rem;
            box-shadow: none;
            text-align: center; /* center title and subtitle */
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: inline-flex; /* inline so text-align:center on parent centers it */
            align-items: center;
            gap: 0.8rem;
        }

        .page-subtitle {
            font-size: 0.95rem;
            color: #666;
            opacity: 0.95;
            margin-top: 0.25rem;
        }

        .menu-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .menu-btn {
            padding: 12px 24px;
            border: 2px solid #ffe5f0;
            border-radius: 10px;
            background-color: white;
            color: #ff6b9d;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .menu-btn.active {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            border-color: #ff6b9d;
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.25);
            transform: translateY(-2px);
        }

        .menu-btn:hover:not(.active) {
            border-color: #ff6b9d;
            color: #ff6b9d;
            background: #fff9fb;
            transform: translateY(-2px);
        }

        .content-box {
            background: white;
            border-radius: 18px;
            padding: 2rem;
            box-shadow: 0 8px 24px rgba(255, 107, 157, 0.12);
        }

        .box-header {
            font-size: 1.3rem;
            font-weight: 700;
            color: #ff6b9d;
            /* remove boxed underline/padding so header appears plain and centered */
            margin: 0 0 1rem 0;
            padding: 0;
            border-bottom: none;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center; /* center header content */
            gap: 0.6rem;
            text-align: center;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead th {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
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

        .data-table tbody td {
            padding: 15px 20px;
            border: none;
            color: #333;
            background: white;
            border-bottom: 1px solid #f0f0f0;
        }

        .data-table tbody tr {
            transition: all 0.3s ease;
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table tbody tr:hover {
            background-color: #fff5f9;
        }

        .data-table tbody tr:last-child td:first-child {
            border-radius: 0 0 0 12px;
        }

        .data-table tbody tr:last-child td:last-child {
            border-radius: 0 0 12px 0;
        }

        .btn-action {
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.85rem;
            margin-right: 0.5rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2);
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.2);
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.6rem;
            display: block;
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Nunito', sans-serif;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff6b9d;
            background: white;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 157, 0.15);
        }

        .btn-submit {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.25);
        }

        .btn-submit:hover:not(:disabled) {
            background: linear-gradient(135deg, #ff5588 0%, #ff7ca3 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 107, 157, 0.35);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-cancel {
            background: #e9ecef;
            color: #666;
            padding: 12px 28px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            margin-left: 0.8rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }

        .btn-cancel:hover {
            background: #dee2e6;
            color: #333;
            transform: translateY(-2px);
        }

        .alert-box {
            padding: 1.2rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }

        .delete-box {
            background: white;
            border-radius: 18px;
            padding: 3rem;
            box-shadow: 0 8px 24px rgba(255, 107, 157, 0.12);
            border-top: 4px solid #ef4444;
            text-align: center;
        }

        .delete-icon {
            font-size: 3.5rem;
            color: #ef4444;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .delete-box h5 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1rem;
        }

        .delete-box p {
            color: #666;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .delete-box strong {
            color: #ff6b9d;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .loading-text {
            color: #ff6b9d;
            font-weight: 600;
        }

        .price-cell {
            font-weight: 600;
            color: #ff6b9d;
        }

        .code-cell {
            font-weight: 600;
            color: #333;
            font-family: 'Courier New', monospace;
        }
    </style>

    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <i class="bi bi-box-seam-fill"></i> Manajemen Produk
            </div>
            <div class="page-subtitle">Kelola data produk dengan mudah dan efisien</div>
        </div>

        <!-- Alert Messages -->
        @if (session()->has('message'))
            <div class="alert-box alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('message') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Menu Buttons -->
        <div class="menu-buttons">
            <button wire:click="$set('pilihMenu', 'lihat')"
                class="menu-btn {{ $pilihMenu == 'lihat' ? 'active' : '' }}">
                <i class="bi bi-list-ul"></i> Semua Produk
            </button>
            <button wire:click="$set('pilihMenu', 'tambah')"
                class="menu-btn {{ $pilihMenu == 'tambah' ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </button>
            <span wire:loading class="loading-text ms-auto">
                <i class="bi bi-hourglass-split"></i> Loading...
            </span>
        </div>

        <!-- Content Area -->
        @if ($pilihMenu == 'lihat')
            <div class="content-box">
                <div class="box-header">
                    <i class="bi bi-grid-3x3-gap-fill"></i> Daftar Produk
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($semuaProduk as $produk)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="code-cell">{{ $produk->kode }}</td>
                                    <td>{{ $produk->nama }}</td>
                                    <td class="price-cell">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                    <td>{{ $produk->stok }}</td>
                                    <td>
                                        <button wire:click="pilihEdit({{ $produk->id }})" class="btn-action btn-edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <button wire:click="pilihHapus({{ $produk->id }})" class="btn-action btn-delete">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 2rem; color: #999;">
                                        <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 0.5rem;"></i>
                                        Tidak ada data produk
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        @elseif ($pilihMenu == 'tambah')
            <div class="content-box">
                <div class="box-header">
                    <i class="bi bi-plus-square"></i> Tambah Produk Baru
                </div>

                <form wire:submit='simpan'>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kode Produk</label>
                                <input type="text" class="form-input" wire:model='kode' placeholder="Masukkan kode produk">
                                @error('kode')
                                    <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nama Produk</label>
                                <input type="text" class="form-input" wire:model='nama' placeholder="Masukkan nama produk">
                                @error('nama')
                                    <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Harga</label>
                                <input type="number" class="form-input" wire:model='harga' placeholder="Masukkan harga">
                                @error('harga')
                                    <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Stok</label>
                                <input type="number" class="form-input" wire:model='stok' placeholder="Masukkan stok">
                                @error('stok')
                                    <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn-submit" wire:loading.attr="disabled" wire:target="simpan">
                            <i class="bi bi-save"></i> SIMPAN
                        </button>
                        <button type="button" wire:click="$set('pilihMenu', 'lihat')" class="btn-cancel">
                            <i class="bi bi-x-circle"></i> BATAL
                        </button>
                    </div>
                </form>
            </div>

        @elseif ($pilihMenu == 'edit')
            <div class="content-box">
                <div class="box-header">
                    <i class="bi bi-pencil-square"></i> Edit Produk
                </div>

                <form wire:submit='simpanEdit'>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kode Produk</label>
                                <input type="text" class="form-input" wire:model='kode'>
                                @error('kode')
                                    <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nama Produk</label>
                                <input type="text" class="form-input" wire:model='nama'>
                                @error('nama')
                                    <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Harga</label>
                                <input type="number" class="form-input" wire:model='harga'>
                                @error('harga')
                                    <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Stok</label>
                                <input type="number" class="form-input" wire:model='stok'>
                                @error('stok')
                                    <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn-submit" wire:loading.attr="disabled" wire:target="simpanEdit">
                            <i class="bi bi-save"></i> UPDATE
                        </button>
                        <button type="button" wire:click='batal' class="btn-cancel">
                            <i class="bi bi-x-circle"></i> BATAL
                        </button>
                    </div>
                </form>
            </div>

        @elseif ($pilihMenu == 'hapus')
            <div class="delete-box">
                <div class="delete-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h5>Konfirmasi Hapus</h5>
                <p>Anda yakin akan menghapus produk ini?</p>
                <p>
                    <strong>Nama Produk:</strong> {{ $produkTerpilih->nama }}
                </p>
                <div>
                    <button class="btn-submit" style="background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);" 
                        wire:click='hapus' wire:loading.attr="disabled" wire:target="hapus">
                        <i class="bi bi-trash"></i> HAPUS
                    </button>
                    <button type="button" class="btn-cancel" wire:click='batal'>
                        <i class="bi bi-x-circle"></i> BATAL
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>
