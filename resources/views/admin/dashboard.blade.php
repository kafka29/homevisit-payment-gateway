<x-app-layout>
    <link rel="stylesheet" href="{{ asset('front_end/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h1>MUTIARA MEDIKA</h1>
        </div>
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="menu-item active">
                <span class="menu-item-icon"><i class="fa-solid fa-users"></i></span>
                <span>Daftar Pasien</span>
            </a>
            <a href="#" class="menu-item">
                <span class="menu-item-icon"><i class="fa-solid fa-chart-line"></i></span>
                <span>Statistik</span>
            </a>
            <a href="#" class="menu-item">
                <span class="menu-item-icon"><i class="fa-solid fa-cogs"></i></span>
                <span>Pengaturan</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="menu-item">
                <span class="menu-item-icon"><i class="fa-solid fa-user"></i></span>
                <span>Profil</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-item" style="background: none; border: none; width: 100%; text-align: left;">
                    <span class="menu-item-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-value">{{ $totalPendaftaran }}</div>
                        <div class="stat-label">Total Pendaftaran</div>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-value">{{ $pendaftaransAktif }}</div>
                        <div class="stat-label">Pendaftaran Draft</div>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-value">{{ $pendaftaransTidakAktif }}</div>
                        <div class="stat-label">Pendaftaran Pending</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Management Table -->
        <div class="content-card">
            <div class="search-bar">
                <input type="text" class="search-input" placeholder="Cari menggunakan nama pengguna" id="searchInput">
                <button class="btn btn-primary">Cari</button>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NAMA</th>
                            <th>NO. TELEPON</th>
                            <th>ALAMAT</th>
                            <th>NIK</th>
                            <th>J. KELAMIN</th>
                            <th>TGL KONSULTASI</th>
                            <th>WAKTU</th>
                            <th>DOKTER</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penggunas as $pengguna)
                        <tr>
                            <td>{{ $pengguna->id }}</td>
                            <td>{{ $pengguna->nama }}</td>
                            <td>{{ $pengguna->no_telepon }}</td>
                            <td>{{ $pengguna->alamat }}</td>
                            <td>{{ $pengguna->nik }}</td>
                            <td>{{ $pengguna->jenis_kelamin }}</td>
                            <td>{{ \Carbon\Carbon::parse($pengguna->tanggal_konsultasi)->format('d/m/Y') }}</td>
                            <td>{{ $pengguna->waktu_konsultasi }}</td>
                            <td>{{ $pengguna->dokter ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $pengguna->status_pendaftaran == 'approved' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $pengguna->status_pendaftaran }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pendaftaran.show', $pengguna->id) }}" class="btn btn-primary btn-sm">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="empty-state">Tidak ada data pendaftaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
