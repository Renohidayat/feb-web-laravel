@extends('admin.layouts.app')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Total User</p>
                            <h3 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-users text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="card border-start border-purple border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Admin</p>
                            <h3 class="fw-bold mb-0">{{ $stats['admins'] ?? 0 }}</h3>
                        </div>
                        <div class="bg-purple bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-user-shield text-purple fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Mahasiswa</p>
                            <h3 class="fw-bold mb-0">{{ $stats['users'] ?? 0 }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-user-graduate text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Aktif</p>
                            <h3 class="fw-bold mb-0">{{ $stats['active'] ?? 0 }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-check-circle text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg">
            <div class="card border-start border-danger border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Nonaktif</p>
                            <h3 class="fw-bold mb-0">{{ $stats['inactive'] ?? 0 }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-times-circle text-danger fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Actions -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Cari nama, NIM, prodi..." 
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select name="role" class="form-select" id="roleFilter">
                            <option value="">Semua Role</option>
                            <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Mahasiswa</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>

            @if(auth()->user()->isSuperAdmin())
            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                        <i class="fas fa-user-plus me-2"></i>Tambah User
                    </a>
                </div>
                
                {{-- Bulk Delete Actions --}}
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-danger" 
                            onclick="confirmBulkDelete('user')"
                            {{ $stats['users'] == 0 ? 'disabled' : '' }}>
                        <i class="fas fa-trash-alt me-2"></i>Hapus Semua Mahasiswa ({{ $stats['users'] ?? 0 }})
                    </button>
                    
                    <button type="button" class="btn btn-outline-danger" 
                            onclick="confirmBulkDelete('admin')"
                            {{ $stats['admins'] == 0 ? 'disabled' : '' }}>
                        <i class="fas fa-user-shield me-2"></i>Hapus Semua Admin ({{ $stats['admins'] ?? 0 }})
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Table (Desktop) -->
    <div class="card d-none d-lg-block">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>NIM / ID</th>
                        <th>Program Studi</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    @php
                        // Get student data if available
                        $student = $user->student;
                        $nim = $student->nim ?? '-';
                        $prodi = $student->program_studi ?? '-';
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex justify-content-center align-items-center fw-bold" 
                                     style="width: 40px; height: 40px; font-size: 16px;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    @if($user->role !== 'user' && $user->email)
                                        <small class="text-muted">{{ $user->email }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($user->role === 'user')
                                <span class="badge bg-primary bg-opacity-10 text-primary font-monospace">{{ $nim }}</span>
                            @else
                                <span class="text-muted small">Admin User</span>
                            @endif
                        </td>
                        <td>
                            @if($user->role === 'user')
                                <div class="fw-semibold">{{ $prodi }}</div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($user->role === 'super_admin')
                                <span class="badge bg-warning">
                                    <i class="fas fa-crown me-1"></i>Super Admin
                                </span>
                            @elseif($user->role === 'admin')
                                <span class="badge bg-purple">
                                    <i class="fas fa-user-shield me-1"></i>Admin
                                </span>
                            @else
                                <span class="badge bg-info">
                                    <i class="fas fa-user-graduate me-1"></i>Mahasiswa
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success">
                                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>Aktif
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>Nonaktif
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($user->last_login_at)
                                <div>{{ $user->last_login_at->diffForHumans() }}</div>
                                <small class="text-muted">{{ $user->last_login_at->format('d/m/Y H:i') }}</small>
                            @else
                                <small class="text-muted">Belum pernah</small>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                @include('admin.users.partials.action-buttons', ['user' => $user])
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-2 fw-semibold">Tidak ada data user</p>
                            <p class="text-muted small">Coba ubah filter atau tambahkan user baru</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Cards (Mobile) -->
    <div class="d-lg-none">
        @forelse($users as $user)
        @php
            $student = $user->student;
            $nim = $student->nim ?? '-';
            $prodi = $student->program_studi ?? '-';
        @endphp
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex gap-3 mb-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex justify-content-center align-items-center fw-bold" 
                         style="width: 50px; height: 50px; font-size: 18px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="fw-semibold mb-1">{{ $user->name }}</h6>
                        
                        @if($user->role === 'user')
                            <p class="text-muted small mb-1"><i class="fas fa-id-card me-1"></i>{{ $nim }}</p>
                            <p class="text-muted small mb-2"><i class="fas fa-graduation-cap me-1"></i>{{ $prodi }}</p>
                        @else
                            @if($user->email)
                                <p class="text-muted small mb-2"><i class="fas fa-envelope me-1"></i>{{ $user->email }}</p>
                            @endif
                        @endif
                        
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            @if($user->role === 'super_admin')
                                <span class="badge bg-warning"><i class="fas fa-crown me-1"></i>Super Admin</span>
                            @elseif($user->role === 'admin')
                                <span class="badge bg-purple"><i class="fas fa-user-shield me-1"></i>Admin</span>
                            @else
                                <span class="badge bg-info"><i class="fas fa-user-graduate me-1"></i>Mahasiswa</span>
                            @endif
                            
                            @if($user->is_active)
                                <span class="badge bg-success"><i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>Aktif</span>
                            @else
                                <span class="badge bg-danger"><i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>Nonaktif</span>
                            @endif
                        </div>

                        <p class="text-muted small mb-0">
                            <i class="fas fa-clock me-1"></i>
                            @if($user->last_login_at)
                                Login {{ $user->last_login_at->diffForHumans() }}
                            @else
                                Belum pernah login
                            @endif
                        </p>
                    </div>
                </div>

                <div class="d-flex gap-1 justify-content-end pt-2 border-top">
                    @include('admin.users.partials.action-buttons', ['user' => $user])
                </div>
            </div>
        </div>
        @empty
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 mb-2 fw-semibold">Tidak ada data user</p>
                <p class="text-muted small">Coba ubah filter atau tambahkan user baru</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $users->links() }}
    </div>
    @endif
</div>

<!-- Bulk Delete Confirmation Modal -->
<div class="modal fade" id="bulkDeleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus Massal
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger mb-3">
                    <strong><i class="fas fa-skull-crossbones me-2"></i>PERINGATAN!</strong>
                    <p class="mb-0 mt-2">Aksi ini akan menghapus:</p>
                </div>
                
                <div id="deleteInfo" class="mb-3"></div>
                
                <p class="text-danger fw-bold mb-2">Data yang akan dihapus TIDAK DAPAT dikembalikan!</p>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="confirmDelete">
                    <label class="form-check-label fw-bold" for="confirmDelete">
                        Saya paham risiko dan ingin melanjutkan
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="bulkDeleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="confirmDeleteBtn" disabled>
                        <i class="fas fa-trash-alt me-2"></i>Ya, Hapus Semuanya
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-check-circle me-2"></i>
                <span id="successMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>

    <div id="errorToast" class="toast align-items-center text-white bg-danger border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-exclamation-circle me-2"></i>
                <span id="errorMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Show toast notifications
@if(session('success'))
    showToast('success', '{{ session('success') }}');
@endif

@if(session('error'))
    showToast('error', '{{ session('error') }}');
@endif

function showToast(type, message) {
    const toastElement = document.getElementById(type + 'Toast');
    const messageElement = document.getElementById(type + 'Message');
    
    messageElement.textContent = message;
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: 5000
    });
    toast.show();
}

// Bulk delete confirmation
function confirmBulkDelete(role) {
    const modal = new bootstrap.Modal(document.getElementById('bulkDeleteModal'));
    const form = document.getElementById('bulkDeleteForm');
    const deleteInfo = document.getElementById('deleteInfo');
    const confirmCheckbox = document.getElementById('confirmDelete');
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    
    // Reset checkbox
    confirmCheckbox.checked = false;
    confirmBtn.disabled = true;
    
    // Set form action
    form.action = "{{ route('admin.users.bulk-delete') }}";
    
    // Add hidden input for role
    const roleInput = document.createElement('input');
    roleInput.type = 'hidden';
    roleInput.name = 'role';
    roleInput.value = role;
    form.appendChild(roleInput);
    
    // Set delete info based on role
    if (role === 'user') {
        deleteInfo.innerHTML = `
            <ul class="list-unstyled mb-0">
                <li><i class="fas fa-user-graduate text-danger me-2"></i><strong>{{ $stats['users'] ?? 0 }} Mahasiswa</strong></li>
                <li><i class="fas fa-database text-danger me-2"></i>Semua data mahasiswa terkait</li>
                <li><i class="fas fa-file-alt text-danger me-2"></i>Riwayat pengajuan surat</li>
                <li><i class="fas fa-sign-in-alt text-danger me-2"></i>Riwayat login</li>
            </ul>
        `;
    } else if (role === 'admin') {
        deleteInfo.innerHTML = `
            <ul class="list-unstyled mb-0">
                <li><i class="fas fa-user-shield text-danger me-2"></i><strong>{{ $stats['admins'] ?? 0 }} Admin</strong></li>
                <li><i class="fas fa-key text-danger me-2"></i>Akses admin mereka</li>
                <li><i class="fas fa-sign-in-alt text-danger me-2"></i>Riwayat login</li>
            </ul>
        `;
    }
    
    // Enable/disable confirm button based on checkbox
    confirmCheckbox.addEventListener('change', function() {
        confirmBtn.disabled = !this.checked;
    });
    
    modal.show();
}
</script>
@endpush

<style>
.border-purple { border-color: #6f42c1 !important; }
.bg-purple { background-color: #6f42c1 !important; }
.text-purple { color: #6f42c1 !important; }
</style>
@endsection