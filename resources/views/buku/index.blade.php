@extends('layouts.app')

@section('title', 'Data Buku')
@section('page-title', 'Koleksi Buku')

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
    --radius: 12px;
    --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ========== HEADER SECTION ========== */
.buku-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px;
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
}

.header-left h1 {
    font-size: 24px;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 6px;
}

.header-left p {
    color: var(--gray);
    font-size: 14px;
    margin: 0;
}

.btn-tambah {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.2);
}

.btn-tambah:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
}

/* ========== SEARCH SECTION ========== */
.search-section {
    background: white;
    border-radius: var(--radius);
    padding: 20px;
    margin-bottom: 24px;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
}

.search-form {
    display: flex;
    gap: 12px;
    align-items: center;
}

.search-input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid var(--gray-light);
    border-radius: 8px;
    font-size: 14px;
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
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
    cursor: pointer;
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(124, 58, 237, 0.3);
}

/* ========== TABLE CONTAINER ========== */
.table-container {
    background: white;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
}

.table-header {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    padding: 18px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.table-header h3 {
    color: white;
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-count {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.table-responsive {
    overflow-x: auto;
}

.buku-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    min-width: 1000px;
}

.buku-table thead th {
    background: var(--light);
    padding: 16px 20px;
    text-align: left;
    font-weight: 600;
    color: var(--dark);
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid var(--gray-light);
    position: sticky;
    top: 0;
    z-index: 10;
    white-space: nowrap;
}

.buku-table tbody td {
    padding: 16px 20px;
    border-bottom: 1px solid var(--gray-light);
    vertical-align: middle;
    transition: var(--transition);
}

.buku-table tbody tr {
    transition: var(--transition);
}

.buku-table tbody tr:hover {
    background: rgba(124, 58, 237, 0.04);
}

.buku-table tbody tr:hover td {
    transform: translateX(4px);
}

/* ========== TABLE CELL STYLES ========== */
.book-cover-cell {
    text-align: center;
}

.book-cover {
    width: 60px;
    height: 80px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid var(--gray-light);
    transition: var(--transition);
}

.book-cover:hover {
    transform: scale(1.05);
    border-color: var(--primary);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.book-cover-placeholder {
    width: 60px;
    height: 80px;
    border-radius: 8px;
    background: linear-gradient(135deg, var(--primary-light), var(--primary));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    border: 2px solid var(--gray-light);
}

.book-title {
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 4px;
    line-height: 1.4;
}

.book-author {
    font-size: 13px;
    color: var(--gray);
    display: flex;
    align-items: center;
    gap: 6px;
}

.book-code {
    background: var(--light);
    color: var(--dark);
    padding: 6px 12px;
    border-radius: 6px;
    font-family: 'Monaco', 'Menlo', monospace;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid var(--gray-light);
    display: inline-block;
}

.year-badge {
    background: var(--light);
    color: var(--dark);
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid var(--gray-light);
}

/* ========== ACTION BUTTONS ========== */
.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-action {
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: var(--transition);
    border: 2px solid transparent;
    cursor: pointer;
    text-decoration: none;
}

.btn-edit {
    background: linear-gradient(135deg, var(--accent), #FBBF24);
    color: white;
}

.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.btn-delete {
    background: linear-gradient(135deg, var(--danger), #DC2626);
    color: white;
    border: none;
}

.btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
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
    font-size: 32px;
}

.empty-state h4 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--dark);
}

.empty-state p {
    font-size: 14px;
    max-width: 400px;
    margin: 0 auto 20px;
}

/* ========== PAGINATION ========== */
.pagination-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: white;
    border-radius: var(--radius);
    margin-top: 24px;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-light);
}

.pagination-info {
    color: var(--gray);
    font-size: 13px;
    font-weight: 500;
}

.custom-pagination {
    display: flex;
    align-items: center;
    gap: 6px;
}

.page-link {
    min-width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 2px solid var(--gray-light);
    border-radius: 8px;
    color: var(--dark);
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    font-size: 13px;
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
@media (max-width: 768px) {
    .buku-header {
        flex-direction: column;
        gap: 16px;
        align-items: flex-start;
    }
    
    .btn-tambah {
        width: 100%;
        justify-content: center;
    }
    
    .search-form {
        flex-direction: column;
        gap: 12px;
    }
    
    .search-input, .search-btn {
        width: 100%;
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
        gap: 16px;
    }
}

@media (max-width: 480px) {
    .table-header {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
    }
    
    .buku-table tbody td {
        padding: 12px 10px;
    }
}
</style>

<div class="buku-header">
    <div class="header-left">
        <h1>Koleksi Buku</h1>
        <p>Kelola data buku perpustakaan</p>
    </div>
    <a href="{{ route('buku.create') }}" class="btn-tambah">
        <i class="fas fa-plus-circle"></i>
        <span>Tambah Buku</span>
    </a>
</div>

<!-- Search Section -->
<div class="search-section">
    <form method="GET" action="{{ route('buku.index') }}" class="search-form">
        <input type="text"
               name="search"
               class="search-input"
               placeholder="Cari judul, pengarang, penerbit, atau kode buku..."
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
        <h3>
            <i class="fas fa-book"></i>
            <span>Daftar Buku</span>
        </h3>
        <div class="table-count">
            {{ $bukus->count() }} buku
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="buku-table">
            <thead>
                <tr>
                    <th style="width: 50px">No</th>
                    <th style="width: 100px">Kode</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th style="width: 80px">Tahun</th>
                    <th style="width: 90px">Cover</th>
                    <th style="width: 180px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                <tr>
                    <td class="text-center fw-bold text-muted">
                        {{ $loop->iteration }}
                    </td>
                    <td>
                        <span class="book-code">{{ $buku->kode }}</span>
                    </td>
                    <td>
                        <div class="book-title">{{ $buku->judul }}</div>
                    </td>
                    <td>
                        <div class="book-author">
                            <i class="fas fa-user-edit text-muted"></i>
                            {{ $buku->pengarang }}
                        </div>
                    </td>
                    <td>
                        <span class="fw-medium">{{ $buku->penerbit }}</span>
                    </td>
                    <td class="text-center">
                        <span class="year-badge">{{ $buku->tahun }}</span>
                    </td>
                    <td class="book-cover-cell">
                        @if($buku->cover && file_exists(public_path('cover/' . $buku->cover)))
                            <img src="{{ asset('cover/'.$buku->cover) }}" 
                                 alt="{{ $buku->judul }}" 
                                 class="book-cover">
                        @else
                            <div class="book-cover-placeholder">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('buku.edit', $buku->id) }}" 
                               class="btn-action btn-edit">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </a>
                            
                            <form action="{{ route('buku.destroy', $buku->id) }}"
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirmDelete('{{ $buku->judul }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">
                                    <i class="fas fa-trash"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <h4>Tidak Ada Buku</h4>
                            <p>Belum ada buku dalam koleksi perpustakaan.</p>
                            @if(request('search'))
                            <a href="{{ route('buku.index') }}" class="btn-tambah" style="display: inline-flex; width: auto;">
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
@if($bukus instanceof \Illuminate\Pagination\LengthAwarePaginator && $bukus->hasPages())
<div class="pagination-container">
    <div class="pagination-info">
        Menampilkan {{ $bukus->firstItem() ?? 0 }} - {{ $bukus->lastItem() ?? 0 }} dari {{ $bukus->total() }} buku
    </div>
    
    <div class="custom-pagination">
        {{-- Previous Page Link --}}
        @if ($bukus->onFirstPage())
            <span class="page-link disabled">
                <i class="fas fa-chevron-left"></i>
            </span>
        @else
            <a href="{{ $bukus->previousPageUrl() }}" class="page-link">
                <i class="fas fa-chevron-left"></i>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($bukus->getUrlRange(1, $bukus->lastPage()) as $page => $url)
            @if ($page == $bukus->currentPage())
                <span class="page-link active">{{ $page }}</span>
            @elseif ($page >= $bukus->currentPage() - 2 && $page <= $bukus->currentPage() + 2)
                <a href="{{ $url }}" class="page-link">{{ $page }}</a>
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($bukus->hasMorePages())
            <a href="{{ $bukus->nextPageUrl() }}" class="page-link">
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
    window.confirmDelete = function(title) {
        return Swal.fire({
            title: 'Hapus Buku?',
            html: `Apakah Anda yakin ingin menghapus <strong>"${title}"</strong>?<br>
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
    
    // Add animation to table rows
    const tableRows = document.querySelectorAll('.buku-table tbody tr');
    tableRows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        row.style.transitionDelay = `${index * 0.05}s`;
        
        setTimeout(() => {
            row.style.opacity = '1';
            row.style.transform = 'translateX(0)';
        }, 100);
    });
    
    // Search input focus effect
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
            this.parentElement.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.1)';
        });
        
        searchInput.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
            this.parentElement.style.boxShadow = 'var(--shadow)';
        });
    }
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Focus search on Ctrl+F
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            if (searchInput) {
                searchInput.focus();
            }
        }
        
        // Add new book on Ctrl+N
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
                window.location.href = '{{ route("buku.index") }}';
            }
        });
    }
    
    // Cover image hover effect
    const bookCovers = document.querySelectorAll('.book-cover');
    bookCovers.forEach(cover => {
        cover.addEventListener('mouseenter', function() {
            const parentRow = this.closest('tr');
            parentRow.style.transform = 'scale(1.01)';
            parentRow.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.15)';
        });
        
        cover.addEventListener('mouseleave', function() {
            const parentRow = this.closest('tr');
            parentRow.style.transform = 'scale(1)';
            parentRow.style.boxShadow = 'none';
        });
    });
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