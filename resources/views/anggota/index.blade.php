@extends('layouts.app')

@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')

@section('content')

<style>
:root {
    --primary: #7C3AED;
    --primary-light: #8B5CF6;
    --primary-dark: #6D28D9;
    --secondary: #10B981;
    --accent: #F59E0B;
    --danger: #EF4444;
    --info: #3B82F6;
    --dark: #1F2937;
    --light: #F9FAFB;
    --gray: #6B7280;
    --gray-light: #E5E7EB;
    --radius: 14px;
    --shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ========== HEADER SECTION ========== */
.anggota-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 2px solid var(--gray-light);
}

.header-left h1 {
    font-size: 28px;
    font-weight: 800;
    color: var(--dark);
    margin-bottom: 8px;
    background: linear-gradient(135deg, var(--primary), var(--accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.header-left p {
    color: var(--gray);
    font-size: 16px;
}

.btn-tambah {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: var(--transition);
    box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
}

.btn-tambah:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(124, 58, 237, 0.4);
}

/* ========== SEARCH SECTION ========== */
.search-section {
    background: white;
    border-radius: var(--radius);
    padding: 24px;
    margin-bottom: 32px;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
}

.search-title {
    font-size: 18px;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.search-title i {
    color: var(--primary);
}

.search-form {
    display: flex;
    gap: 16px;
    align-items: center;
}

.search-input {
    flex: 1;
    padding: 14px 20px;
    border: 2px solid var(--gray-light);
    border-radius: var(--radius);
    font-size: 15px;
    transition: var(--transition);
    background: var(--light);
}

.search-input:focus {
    outline: none;
    border-color: var(--primary);
    background: white;
    box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
}

.search-btn {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: var(--radius);
    font-weight: 600;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: var(--transition);
    cursor: pointer;
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(124, 58, 237, 0.3);
}

/* ========== STATS BAR ========== */
.stats-bar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}

.stat-item {
    background: white;
    border-radius: var(--radius);
    padding: 20px;
    text-align: center;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
    transition: var(--transition);
}

.stat-item:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    color: white;
    font-size: 22px;
}

.stat-value {
    font-size: 32px;
    font-weight: 800;
    color: var(--dark);
    margin-bottom: 5px;
    line-height: 1;
}

.stat-label {
    color: var(--gray);
    font-size: 14px;
    font-weight: 500;
}

/* ========== ANGGOTA TABLE ========== */
.table-container {
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
    margin-bottom: 32px;
}

.table-header {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    padding: 20px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.table-header h3 {
    color: white;
    font-size: 18px;
    font-weight: 600;
    margin: 0;
}

.table-count {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
}

.table-responsive {
    overflow-x: auto;
}

.anggota-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 1000px;
}

.anggota-table thead th {
    background: var(--light);
    padding: 18px 20px;
    text-align: left;
    font-weight: 600;
    color: var(--dark);
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid var(--gray-light);
    position: sticky;
    top: 0;
    z-index: 10;
}

.anggota-table tbody td {
    padding: 20px;
    border-bottom: 1px solid var(--gray-light);
    vertical-align: middle;
    transition: var(--transition);
}

.anggota-table tbody tr {
    transition: var(--transition);
}

.anggota-table tbody tr:hover {
    background: rgba(124, 58, 237, 0.05);
}

.anggota-table tbody tr:hover td {
    transform: scale(1.02);
}

/* ========== USER AVATAR ========== */
.user-cell {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-avatar {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary), var(--accent));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 18px;
    flex-shrink: 0;
}

.user-info {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 4px;
}

.user-nis {
    font-size: 13px;
    color: var(--gray);
    font-weight: 500;
}

/* ========== BADGE STYLES ========== */
.role-badge {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-admin {
    background: linear-gradient(135deg, var(--danger), #DC2626);
    color: white;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
}

.badge-siswa {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.2);
}

/* ========== ACTION BUTTONS ========== */
.action-buttons {
    display: flex;
    gap: 10px;
}

.btn-action {
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
    border: 2px solid transparent;
    cursor: pointer;
}

.btn-edit {
    background: linear-gradient(135deg, var(--accent), #FBBF24);
    color: white;
}

.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.3);
}

.btn-delete {
    background: linear-gradient(135deg, var(--danger), #DC2626);
    color: white;
}

.btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
}

.btn-delete:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
}

/* ========== EMPTY STATE ========== */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--gray);
}

.empty-icon {
    width: 80px;
    height: 80px;
    background: var(--light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: var(--gray-light);
    font-size: 36px;
}

.empty-state h4 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--dark);
}

.empty-state p {
    font-size: 15px;
    max-width: 400px;
    margin: 0 auto 20px;
}

/* ========== PAGINATION ========== */
.pagination-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    padding: 24px;
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
}

.pagination-info {
    color: var(--gray);
    font-size: 14px;
    font-weight: 500;
}

.custom-pagination {
    display: flex;
    align-items: center;
    gap: 8px;
}

.page-link {
    min-width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 2px solid var(--gray-light);
    border-radius: 10px;
    color: var(--dark);
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    font-size: 14px;
}

.page-link:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

.page-link.active {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border-color: var(--primary);
}

.page-link.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 1024px) {
    .search-form {
        flex-direction: column;
        gap: 12px;
    }
    
    .search-input, .search-btn {
        width: 100%;
    }
    
    .stats-bar {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .anggota-header {
        flex-direction: column;
        gap: 20px;
        align-items: flex-start;
    }
    
    .btn-tambah {
        width: 100%;
        justify-content: center;
    }
    
    .stats-bar {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 8px;
    }
    
    .btn-action {
        justify-content: center;
    }
    
    .pagination-container {
        flex-direction: column;
        gap: 20px;
    }
}

@media (max-width: 480px) {
    .user-cell {
        flex-direction: column;
        text-align: center;
        gap: 8px;
    }
    
    .anggota-table tbody td {
        padding: 15px 10px;
    }
}
</style>

<div class="anggota-header">
    <div class="header-left">
        <h1>Data Anggota</h1>
        <p>Kelola data anggota perpustakaan</p>
    </div>
    <a href="{{ route('anggota.create') }}" class="btn-tambah">
        <i class="fas fa-user-plus"></i>
        <span>Tambah Anggota</span>
    </a>
</div>

<!-- Search Section -->
<div class="search-section">
    <div class="search-title">
        <i class="fas fa-search"></i>
        <span>Cari Anggota</span>
    </div>
    <form method="GET" action="{{ route('anggota.index') }}" class="search-form">
        <input type="text"
               name="search"
               class="search-input"
               placeholder="Cari berdasarkan NIS, Nama, Kelas, Jurusan, atau Email..."
               value="{{ request('search') }}"
               autocomplete="off">
        <button type="submit" class="search-btn">
            <i class="fas fa-search"></i>
            <span>Cari</span>
        </button>
    </form>
</div>

<!-- Table Container -->
<div class="table-container">
    <div class="table-header">
        <h3>Daftar Anggota</h3>
        <div class="table-count">
            <i class="fas fa-list me-2"></i>
            {{ $users->count() }} dari {{ $users->total() }} data
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="anggota-table">
            <thead>
                <tr>
                    <th style="width: 60px">No</th>
                    <th>Anggota</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th style="width: 200px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr>
                    <td class="text-center fw-bold text-muted">
                        {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                    </td>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="user-info">
                                <div class="user-name">{{ $user->name }}</div>
                                <div class="user-nis">NIS: {{ $user->nis }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="fw-medium">{{ $user->kelas }}</span>
                    </td>
                    <td>
                        <span class="fw-medium">{{ $user->jurusan }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-envelope text-muted"></i>
                            <span>{{ $user->email }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="role-badge badge-{{ $user->role }}">
                            {{ strtoupper($user->role) }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('anggota.edit', $user->id) }}" 
                               class="btn-action btn-edit">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </a>
                            
                            @if(auth()->id() !== $user->id)
                            <form action="{{ route('anggota.destroy', $user->id) }}"
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirmDelete('{{ $user->name }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">
                                    <i class="fas fa-trash"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                            @else
                            <button class="btn-action btn-delete" disabled title="Tidak dapat menghapus diri sendiri">
                                <i class="fas fa-ban"></i>
                                <span>Hapus</span>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4>Data Tidak Ditemukan</h4>
                            <p>Tidak ada anggota yang sesuai dengan pencarian Anda</p>
                            @if(request('search'))
                            <a href="{{ route('anggota.index') }}" class="btn-tambah" style="display: inline-flex; width: auto;">
                                <i class="fas fa-undo me-2"></i>
                                Reset Pencarian
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($users->hasPages())
<div class="pagination-container">
    <div class="pagination-info">
        Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} data
    </div>
    
    <div class="custom-pagination">
        {{-- Previous Page Link --}}
        @if ($users->onFirstPage())
            <span class="page-link disabled">
                <i class="fas fa-chevron-left"></i>
            </span>
        @else
            <a href="{{ $users->previousPageUrl() }}" class="page-link">
                <i class="fas fa-chevron-left"></i>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
            @if ($page == $users->currentPage())
                <span class="page-link active">{{ $page }}</span>
            @elseif ($page >= $users->currentPage() - 2 && $page <= $users->currentPage() + 2)
                <a href="{{ $url }}" class="page-link">{{ $page }}</a>
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($users->hasMorePages())
            <a href="{{ $users->nextPageUrl() }}" class="page-link">
                <i class="fas fa-chevron-right"></i>
            </a>
        @else
            <span class="page-link disabled">
                <i class="fas fa-chevron-right"></i>
            </span>
        @endif
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirm delete dialog
    window.confirmDelete = function(name) {
        return Swal.fire({
            title: 'Hapus Anggota?',
            html: `Apakah Anda yakin ingin menghapus <strong>${name}</strong>?<br>
                   <small class="text-muted">Tindakan ini tidak dapat dibatalkan</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            return result.isConfirmed;
        });
    };
    
    // Add animation to stats bar
    const statsItems = document.querySelectorAll('.stat-item');
    statsItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        item.style.transitionDelay = `${index * 0.1}s`;
        
        setTimeout(() => {
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        }, 100);
    });
    
    // Search input animation
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        searchInput.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    }
    
    // Table row hover animation
    const tableRows = document.querySelectorAll('.anggota-table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
            this.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
            this.style.boxShadow = 'none';
        });
    });
    
    // Update stats in real-time
    function updateStats() {
        const totalUsers = {{ $users->total() }};
        const adminCount = {{ $users->where('role', 'admin')->count() }};
        const siswaCount = {{ $users->where('role', 'siswa')->count() }};
        
        // Animate counter for total users
        animateCounter('.stat-item:nth-child(1) .stat-value', totalUsers);
        animateCounter('.stat-item:nth-child(2) .stat-value', siswaCount);
        animateCounter('.stat-item:nth-child(3) .stat-value', adminCount);
    }
    
    function animateCounter(selector, target) {
        const element = document.querySelector(selector);
        if (!element) return;
        
        let current = parseInt(element.textContent) || 0;
        const increment = target > current ? 1 : -1;
        const speed = Math.min(50, Math.abs(target - current) * 10);
        
        const timer = setInterval(() => {
            current += increment;
            element.textContent = current;
            
            if (current === target) {
                clearInterval(timer);
            }
        }, speed);
    }
    
    // Initialize stats animation
    setTimeout(updateStats, 1000);
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Focus search on Ctrl+F or Cmd+F
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.focus();
            }
        }
        
        // Add new member on Ctrl+N or Cmd+N
        if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
            e.preventDefault();
            const addBtn = document.querySelector('.btn-tambah');
            if (addBtn) {
                addBtn.click();
            }
        }
    });
    
    // Auto-clear search when empty
    const searchForm = document.querySelector('.search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="search"]');
            if (searchInput.value.trim() === '') {
                e.preventDefault();
                window.location.href = '{{ route("anggota.index") }}';
            }
        });
    }
});
</script>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        icon: 'success',
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        title: 'Error!',
        text: '{{ session('error') }}',
        icon: 'error',
        timer: 4000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
});
</script>
@endif

@endsection