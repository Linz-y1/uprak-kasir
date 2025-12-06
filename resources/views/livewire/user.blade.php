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
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .page-subtitle {
            font-size: 0.95rem;
            color: #666;
            opacity: 0.95;
            margin-top: 0.25rem;
        }

        .menu-buttons {
            display: flex;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .menu-btn {
            padding: 0.6rem 1.5rem;
            border: 2px solid #ff6b9d;
            border-radius: 10px;
            background-color: white;
            color: #ff6b9d;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .menu-btn.active {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            border-color: #ff8fb5;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }

        .menu-btn:hover:not(.active) {
            border-color: #ff8fb5;
            color: #ff8fb5;
            transform: translateY(-2px);
        }

        .content-box {
            background: white;
            border-radius: 18px;
            padding: 1.8rem;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.12);
            transition: all 0.3s ease;
        }

        .content-box:hover {
            box-shadow: 0 12px 35px rgba(255, 107, 157, 0.15);
        }

        .box-header {
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            padding: 1rem 1.2rem;
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            border-radius: 12px;
            margin: -1.8rem -1.8rem 1.5rem -1.8rem;
            border-radius: 18px 18px 0 0;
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

        .data-table thead th:last-child {
            border-radius: 0 12px 0 0;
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
            background-color: #fff5f9;
            box-shadow: 0 2px 8px rgba(255, 107, 157, 0.1) inset;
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

        .btn-action {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.85rem;
            margin-right: 0.3rem;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(59, 130, 246, 0.2);
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(239, 68, 68, 0.2);
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-input {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff6b9d;
            box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            padding: 0.8rem 1.8rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
            transition: all 0.3s ease;
        }

        .btn-submit:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-cancel {
            background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
            color: white;
            padding: 0.8rem 1.8rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            margin-left: 0.5rem;
            box-shadow: 0 3px 10px rgba(107, 114, 128, 0.2);
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(107, 114, 128, 0.3);
        }

        .alert-box {
            padding: 1rem 1.2rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left-color: #10b981;
        }

        .delete-box {
            background: white;
            border-radius: 18px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.12);
            border-top: 5px solid #ef4444;
            text-align: center;
        }

        .delete-icon {
            font-size: 3.5rem;
            color: #ef4444;
            margin-bottom: 1.5rem;
        }

        .role-badge {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }

        .role-admin {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(99, 102, 241, 0.2);
        }

        .role-kasir {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 3px 10px rgba(16, 185, 129, 0.2);
        }
    </style>

    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <i class="bi bi-people-fill me-2"></i>Manajemen Pengguna
            </div>
            <div class="page-subtitle">Kelola data pengguna</div>
        </div>

        <!-- Alert Messages -->
        @if (session()->has('message'))
            <div class="alert-box alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('message') }}
                <button type="button" class="btn-close float-end" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Menu Buttons -->
        <div class="menu-buttons">
            <button wire:click="$set('pilihMenu', 'lihat')"
                class="menu-btn {{ $pilihMenu == 'lihat' ? 'active' : '' }}">
                <i class="bi bi-list-ul me-1"></i> Semua Pengguna
            </button>
            <button wire:click="$set('pilihMenu', 'tambah')"
                class="menu-btn {{ $pilihMenu == 'tambah' ? 'active' : '' }}">
                <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
            </button>
            <span wire:loading class="text-muted">Loading...</span>
        </div>

        <!-- Content Area -->
        @if ($pilihMenu == 'lihat')
            <div class="content-box">
                <div class="box-header">
                    <i class="bi bi-person-lines-fill me-2"></i>Daftar Pengguna
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($semuaPengguna as $pengguna)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $pengguna->name }}</strong></td>
                                    <td>{{ $pengguna->email }}</td>
                                    <td>
                                        <span
                                            class="role-badge {{ $pengguna->peran == 'admin' ? 'role-admin' : 'role-kasir' }}">
                                            {{ ucfirst($pengguna->peran) }}
                                        </span>
                                    </td>
                                    <td>
                                        <button wire:click="pilihEdit({{ $pengguna->id }})" class="btn-action btn-edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <button wire:click="pilihHapus({{ $pengguna->id }})" class="btn-action btn-delete">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        @elseif ($pilihMenu == 'tambah')
            <div class="content-box">
                <div class="box-header">
                    <i class="bi bi-person-plus-fill me-2"></i>Tambah Pengguna Baru
                </div>

                <form wire:submit='simpan'>
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-input" wire:model='nama' placeholder="Masukkan nama lengkap">
                        @error('nama')
                            <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" wire:model='email' placeholder="nama@email.com">
                        @error('email')
                            <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-input" wire:model='password' placeholder="Minimal 8 karakter">
                        @error('password')
                            <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Peran</label>
                        <select class="form-input" wire:model='peran'>
                            <option value="">-- Pilih Peran --</option>
                            <option value="kasir">Kasir</option>
                            <option value="admin">Admin</option>
                        </select>
                        @error('peran')
                            <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit" wire:loading.attr="disabled" wire:target="simpan">
                        <i class="bi bi-save me-1"></i>SIMPAN
                    </button>
                </form>
            </div>

        @elseif ($pilihMenu == 'edit')
            <div class="content-box">
                <div class="box-header">
                    <i class="bi bi-pencil-square me-2"></i>Edit Pengguna
                </div>

                <form wire:submit='simpanEdit'>
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-input" wire:model='nama'>
                        @error('nama')
                            <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" wire:model='email'>
                        @error('email')
                            <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password (Kosongkan jika tidak diubah)</label>
                        <input type="password" class="form-input" wire:model='password'>
                        @error('password')
                            <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Peran</label>
                        <select class="form-input" wire:model='peran'>
                            <option value="">-- Pilih Peran --</option>
                            <option value="kasir">Kasir</option>
                            <option value="admin">Admin</option>
                        </select>
                        @error('peran')
                            <span class="text-danger d-block mt-1"><small>{{ $message }}</small></span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit" wire:loading.attr="disabled" wire:target="simpanEdit">
                        <i class="bi bi-save me-1"></i>UPDATE
                    </button>
                    <button type="button" wire:click='batal' class="btn-cancel">
                        <i class="bi bi-x-circle me-1"></i>BATAL
                    </button>
                </form>
            </div>

        @elseif ($pilihMenu == 'hapus')
            <div class="delete-box">
                <div class="delete-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h5 class="fw-bold mb-3">Konfirmasi Hapus</h5>
                <p class="text-muted mb-3">
                    Anda yakin akan menghapus pengguna ini?
                </p>
                <p class="mb-4">
                    <strong>Nama:</strong> {{ $penggunaTerpilih->name }}
                </p>
                <button class="btn-submit" style="background-color: #e74c3c;" wire:click='hapus'
                    wire:loading.attr="disabled" wire:target="hapus">
                    <i class="bi bi-trash me-1"></i>HAPUS
                </button>
                <button class="btn-cancel" wire:click='batal'>
                    <i class="bi bi-x-circle me-1"></i>BATAL
                </button>
            </div>
        @endif
    </div>
</div>
