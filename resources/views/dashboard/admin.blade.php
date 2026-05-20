@extends('layouts.ios16')

@section('title', 'Dashboard Admin - Inventory TKJ')

@push('styles')
<style>
    .stat-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 16px;
    }
    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 8px;
    }
    .stat-label {
        font-size: 0.95rem;
        color: var(--ios-secondary-label);
        font-weight: 500;
    }
    .stat-change {
        font-size: 0.85rem;
        font-weight: 600;
        margin-top: 8px;
    }
    .quick-action-btn {
        padding: 20px;
        border-radius: 16px;
        border: none;
        text-align: left;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 16px;
        text-decoration: none;
        color: white;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .quick-action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        color: white;
    }
    .quick-action-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        background: rgba(255,255,255,0.2);
    }
    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--ios-separator);
    }
    .section-header h5 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--ios-label);
    }
    .section-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: linear-gradient(135deg, var(--ios-blue), var(--ios-teal));
        color: white;
    }
    .notification-card {
        border-left: 4px solid;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
        transition: all 0.3s ease;
    }
    .notification-card:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-modern thead th {
        background: var(--ios-grouped-background);
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--ios-secondary-label);
        border: none;
        padding: 16px;
    }
    .table-modern tbody tr {
        transition: all 0.2s ease;
    }
    .table-modern tbody tr:hover {
        background: var(--ios-grouped-background);
        transform: scale(1.01);
    }
    .table-modern tbody td {
        padding: 16px;
        vertical-align: middle;
        border-top: 1px solid var(--ios-separator);
    }
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 32px;
        color: white;
        margin-bottom: 32px;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
    }
    .welcome-banner h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .welcome-banner p {
        opacity: 0.95;
        font-size: 1.1rem;
    }
</style>
@endpush

@section('content')
<div class="fade-in">
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
                <p class="mb-0">Kelola sistem inventaris TKJ dengan mudah dan efisien</p>
            </div>
            <div>
                <span class="ios-badge" style="background: rgba(255,255,255,0.3); color: white; font-size: 1rem; padding: 8px 16px;">
                    <i class="bi bi-shield-check me-2"></i>Admin
                </span>
            </div>
        </div>
    </div>
    
    <!-- Main Statistics Cards -->
    <div class="section-header">
        <div class="section-icon">
            <i class="bi bi-graph-up"></i>
        </div>
        <h5>Statistik Utama</h5>
    </div>
    
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="ios-card stat-card h-100">
                <div class="ios-card-body text-center">
                    <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-value" style="color: #667eea;">{{ $totalUser }}</div>
                    <div class="stat-label">Total Pengguna</div>
                    <div class="stat-change text-success">
                        <i class="bi bi-arrow-up"></i> {{ $totalSiswa }} Siswa, {{ $totalAdmin }} Admin
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="ios-card stat-card h-100">
                <div class="ios-card-body text-center">
                    <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div class="stat-value" style="color: #10b981;">{{ $totalAlat }}</div>
                    <div class="stat-label">Total Alat</div>
                    <div class="stat-change" style="color: #10b981;">
                        <i class="bi bi-check-circle-fill"></i> {{ $alatTersedia }} Tersedia
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="ios-card stat-card h-100">
                <div class="ios-card-body text-center">
                    <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <div class="stat-value" style="color: #f59e0b;">{{ $totalPeminjaman }}</div>
                    <div class="stat-label">Total Peminjaman</div>
                    <div class="stat-change" style="color: #f59e0b;">
                        <i class="bi bi-clock-fill"></i> {{ $peminjamanAktif }} Aktif
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="ios-card stat-card h-100">
                <div class="ios-card-body text-center">
                    <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="stat-value" style="color: #ef4444;">{{ $peminjamanMenunggu }}</div>
                    <div class="stat-label">Menunggu Verifikasi</div>
                    <div class="stat-change text-danger">
                        <i class="bi bi-exclamation-circle-fill"></i> Perlu Tindakan
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- EOS/EOL Status Cards -->
    <div class="section-header">
        <div class="section-icon" style="background: linear-gradient(135deg, #ef4444, #f59e0b);">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h5>Status EOS/EOL Perangkat</h5>
    </div>
    
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="ios-card stat-card h-100">
                <div class="ios-card-body text-center">
                    <div class="stat-icon mx-auto" style="background: rgba(239, 68, 68, 0.15); color: #ef4444;">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <div class="stat-value" style="color: #ef4444;">{{ $eosExpired }}</div>
                    <div class="stat-label">EOS Berakhir</div>
                    <small class="text-secondary d-block mt-2">Sudah melewati End of Service</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="ios-card stat-card h-100">
                <div class="ios-card-body text-center">
                    <div class="stat-icon mx-auto" style="background: rgba(107, 114, 128, 0.15); color: #6b7280;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div class="stat-value" style="color: #6b7280;">{{ $eolExpired }}</div>
                    <div class="stat-label">EOL Berakhir</div>
                    <small class="text-secondary d-block mt-2">Sudah melewati End of Life</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="ios-card stat-card h-100">
                <div class="ios-card-body text-center">
                    <div class="stat-icon mx-auto" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-value" style="color: #f59e0b;">{{ $eosWarning }}</div>
                    <div class="stat-label">EOS dalam 30 Hari</div>
                    <small class="text-secondary d-block mt-2">Mendekati End of Service</small>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="ios-card stat-card h-100">
                <div class="ios-card-body text-center">
                    <div class="stat-icon mx-auto" style="background: rgba(20, 184, 166, 0.15); color: #14b8a6;">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                    <div class="stat-value" style="color: #14b8a6;">{{ $eolWarning }}</div>
                    <div class="stat-label">EOL dalam 90 Hari</div>
                    <small class="text-secondary d-block mt-2">Mendekati End of Life</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- EOS/EOL Notifications -->
    @if(count($eosEolNotifications) > 0)
        <div class="section-header">
            <div class="section-icon" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">
                <i class="bi bi-bell-fill"></i>
            </div>
            <h5>Notifikasi Penting</h5>
        </div>
        
        <div class="row mb-5">
            <div class="col-12">
                <div class="ios-card">
                    <div class="ios-card-body">
                        @foreach($eosEolNotifications as $notification)
                            <div class="notification-card" 
                                 style="background: {{ $notification['type'] == 'danger' ? 'rgba(239, 68, 68, 0.05)' : ($notification['type'] == 'warning' ? 'rgba(245, 158, 11, 0.05)' : 'rgba(59, 130, 246, 0.05)') }}; 
                                        border-left-color: {{ $notification['type'] == 'danger' ? '#ef4444' : ($notification['type'] == 'warning' ? '#f59e0b' : '#3b82f6') }};">
                                <div class="d-flex align-items-start">
                                    <div class="me-3">
                                        <div style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; 
                                                    background: {{ $notification['type'] == 'danger' ? 'rgba(239, 68, 68, 0.15)' : ($notification['type'] == 'warning' ? 'rgba(245, 158, 11, 0.15)' : 'rgba(59, 130, 246, 0.15)') }};">
                                            <i class="bi bi-{{ $notification['type'] == 'danger' ? 'exclamation-triangle-fill' : ($notification['type'] == 'warning' ? 'exclamation-circle-fill' : 'info-circle-fill') }}" 
                                               style="font-size: 24px; color: {{ $notification['type'] == 'danger' ? '#ef4444' : ($notification['type'] == 'warning' ? '#f59e0b' : '#3b82f6') }};"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-2" style="color: var(--ios-label);">{{ $notification['title'] }}</h6>
                                        <p class="mb-3 text-secondary">{{ $notification['message'] }}</p>
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            @foreach($notification['alats'] as $alat)
                                                <span class="ios-badge" style="background: {{ $notification['type'] == 'danger' ? 'rgba(239, 68, 68, 0.15)' : ($notification['type'] == 'warning' ? 'rgba(245, 158, 11, 0.15)' : 'rgba(59, 130, 246, 0.15)') }}; 
                                                                                          color: {{ $notification['type'] == 'danger' ? '#ef4444' : ($notification['type'] == 'warning' ? '#f59e0b' : '#3b82f6') }}; 
                                                                                          padding: 6px 12px; font-weight: 600;">
                                                    {{ $alat->nama }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="ms-3">
                                        <a href="{{ route('alat.index') }}" class="ios-btn" 
                                           style="background: {{ $notification['type'] == 'danger' ? '#ef4444' : ($notification['type'] == 'warning' ? '#f59e0b' : '#3b82f6') }}; 
                                                  color: white; padding: 10px 20px; font-size: 14px; font-weight: 600;">
                                            <i class="bi bi-arrow-right-circle me-2"></i>Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Quick Actions -->
    <div class="section-header">
        <div class="section-icon" style="background: linear-gradient(135deg, #8b5cf6, #6366f1);">
            <i class="bi bi-lightning-fill"></i>
        </div>
        <h5>Aksi Cepat</h5>
    </div>
    
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <a href="{{ route('alat.create') }}" class="quick-action-btn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="quick-action-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>
                <div>
                    <div style="font-size: 1.1rem; font-weight: 700;">Tambah Alat</div>
                    <small style="opacity: 0.9;">Daftarkan alat baru</small>
                </div>
            </a>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <a href="{{ route('peminjaman.index') }}" class="quick-action-btn" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <div class="quick-action-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div>
                    <div style="font-size: 1.1rem; font-weight: 700;">Kelola Peminjaman</div>
                    <small style="opacity: 0.9;">Verifikasi & monitor</small>
                </div>
            </a>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <a href="{{ route('laporan') }}" class="quick-action-btn" style="background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);">
                <div class="quick-action-icon">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div>
                    <div style="font-size: 1.1rem; font-weight: 700;">Lihat Laporan</div>
                    <small style="opacity: 0.9;">Analisis & statistik</small>
                </div>
            </a>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <a href="{{ route('admin.users.index') }}" class="quick-action-btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <div class="quick-action-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div style="font-size: 1.1rem; font-weight: 700;">Kelola User</div>
                    <small style="opacity: 0.9;">Manajemen pengguna</small>
                </div>
            </a>
        </div>
    </div>

    <!-- Daftar Kelompok dan Peminjaman Aktif -->
    <div class="section-header">
        <div class="section-icon" style="background: linear-gradient(135deg, #ec4899, #f43f5e);">
            <i class="bi bi-people-fill"></i>
        </div>
        <h5>Kelompok Siswa & Peminjaman Aktif</h5>
    </div>
    
    <div class="row mb-5">
        <div class="col-12">
            <div class="ios-card">
                <div class="ios-card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th><i class="bi bi-tag me-2"></i>Kelompok</th>
                                    <th><i class="bi bi-building me-2"></i>Kelas</th>
                                    <th><i class="bi bi-person-badge me-2"></i>Ketua</th>
                                    <th><i class="bi bi-people me-2"></i>Anggota</th>
                                    <th><i class="bi bi-box-seam me-2"></i>Alat Dipinjam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $kelompokList = \App\Models\User::whereNotNull('kelompok')->where('role', 'siswa')->get()->groupBy(function($item) {
                                        return $item->kelas.'|'.$item->kelompok;
                                    });
                                @endphp
                                @forelse($kelompokList as $key => $users)
                                    @php
                                        $first = $users->first();
                                        $anggota = $first->anggota_kelompok ? json_decode($first->anggota_kelompok, true) : [];
                                        $alatDipinjam = \App\Models\Peminjaman::with('peminjamanDetails.alat')
                                            ->where('user_id', $first->id)
                                            ->where('status', 'dipinjam')
                                            ->get();
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="ios-badge" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 8px 16px; font-weight: 600;">
                                                {{ $first->kelompok }}
                                            </span>
                                        </td>
                                        <td><strong>{{ $first->kelas }}</strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-2" style="width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                                    {{ substr($first->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div style="font-weight: 600;">{{ $first->name }}</div>
                                                    <small class="text-secondary">{{ $first->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="max-width: 300px;">
                                                <div class="mb-2">
                                                    <span class="ios-badge ios-badge-success" style="padding: 6px 12px;">
                                                        <i class="bi bi-star-fill me-1"></i>{{ $first->name }}
                                                    </span>
                                                </div>
                                                @foreach($anggota as $a)
                                                    <div class="mb-1 text-secondary" style="font-size: 0.9rem;">
                                                        <i class="bi bi-person me-1"></i>{{ $a }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            @if($alatDipinjam->count() > 0)
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach($alatDipinjam as $p)
                                                        @foreach($p->peminjamanDetails as $d)
                                                            <span class="ios-badge ios-badge-warning" style="padding: 6px 12px; font-weight: 600;">
                                                                <i class="bi bi-box me-1"></i>{{ $d->alat->nama }} <span style="opacity: 0.8;">({{ $d->qty }})</span>
                                                            </span>
                                                        @endforeach
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-secondary" style="font-style: italic;">
                                                    <i class="bi bi-dash-circle me-1"></i>Tidak ada peminjaman
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <i class="bi bi-inbox" style="font-size: 3rem; color: var(--ios-secondary-label); opacity: 0.5;"></i>
                                            <p class="text-secondary mt-3 mb-0">Belum ada kelompok yang terdaftar</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activities -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="section-header">
                <div class="section-icon" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h5>Peminjaman Terbaru</h5>
            </div>
            
            <div class="ios-card h-100">
                <div class="ios-card-body">
                    @if($peminjamanTerbaru->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-modern mb-0">
                                <thead>
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Alat</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjamanTerbaru as $peminjaman)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-2" style="width: 28px; height: 28px; border-radius: 6px; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.8rem;">
                                                    {{ substr($peminjaman->user->name, 0, 1) }}
                                                </div>
                                                <div style="font-weight: 600; font-size: 0.9rem;">{{ $peminjaman->user->name }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($peminjaman->peminjamanDetails->count() == 1)
                                                <span style="font-weight: 500;">{{ $peminjaman->peminjamanDetails->first()->alat->nama }}</span>
                                            @else
                                                <span class="ios-badge" style="background: rgba(99, 102, 241, 0.1); color: #6366f1; padding: 4px 10px;">
                                                    <i class="bi bi-boxes me-1"></i>{{ $peminjaman->peminjamanDetails->count() }} jenis alat
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($peminjaman->status == 'menunggu_verifikasi')
                                                <span class="ios-badge" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b; padding: 6px 12px; font-weight: 600;">
                                                    <i class="bi bi-clock-fill me-1"></i>Menunggu
                                                </span>
                                            @elseif($peminjaman->status == 'dipinjam')
                                                <span class="ios-badge" style="background: rgba(16, 185, 129, 0.15); color: #10b981; padding: 6px 12px; font-weight: 600;">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Dipinjam
                                                </span>
                                            @else
                                                <span class="ios-badge" style="background: rgba(59, 130, 246, 0.15); color: #3b82f6; padding: 6px 12px; font-weight: 600;">
                                                    <i class="bi bi-arrow-return-left me-1"></i>{{ ucfirst(str_replace('_', ' ', $peminjaman->status)) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td style="font-weight: 500; color: var(--ios-secondary-label);">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-4">
                            <a href="{{ route('peminjaman.index') }}" class="ios-btn" style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 12px 24px; font-weight: 600;">
                                <i class="bi bi-arrow-right-circle me-2"></i>Lihat Semua Peminjaman
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: var(--ios-secondary-label); opacity: 0.5;"></i>
                            <p class="text-secondary mt-3 mb-0">Belum ada peminjaman</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="section-header">
                <div class="section-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h5>Alat Stok Rendah</h5>
            </div>
            
            <div class="ios-card h-100">
                <div class="ios-card-body">
                    @if($alatStokRendah->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-modern mb-0">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Alat</th>
                                        <th>Stok</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($alatStokRendah as $alat)
                                    <tr>
                                        <td>
                                            <span class="ios-badge" style="background: rgba(99, 102, 241, 0.1); color: #6366f1; padding: 6px 12px; font-weight: 600; font-family: 'Courier New', monospace;">
                                                {{ $alat->kode }}
                                            </span>
                                        </td>
                                        <td style="font-weight: 600;">{{ $alat->nama }}</td>
                                        <td>
                                            @if($alat->stok == 0)
                                                <span class="ios-badge" style="background: rgba(239, 68, 68, 0.15); color: #ef4444; padding: 6px 12px; font-weight: 700;">
                                                    <i class="bi bi-x-circle-fill me-1"></i>{{ $alat->stok }}
                                                </span>
                                            @else
                                                <span class="ios-badge" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b; padding: 6px 12px; font-weight: 700;">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $alat->stok }}
                                                </span>
                                            @endif
                                        </td>
                                        <td style="color: var(--ios-secondary-label);">
                                            <i class="bi bi-geo-alt-fill me-1"></i>{{ $alat->lokasi }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-4">
                            <a href="{{ route('alat.index') }}" class="ios-btn" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 12px 24px; font-weight: 600;">
                                <i class="bi bi-box-seam me-2"></i>Kelola Stok Alat
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-check-circle" style="font-size: 3rem; color: #10b981; opacity: 0.5;"></i>
                            <p class="text-secondary mt-3 mb-0">Semua alat memiliki stok yang cukup</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection