@extends('layouts.admin')

@section('title', 'Data Siswa')
@section('page-title', 'Manajemen Siswa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/siswa.css') }}">
@endpush

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-elevated">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-people text-primary me-2"></i>
                            Daftar Siswa Pemilih
                        </h5>
                        <div class="d-flex gap-2 flex-wrap">
                            @if ($siswa->total() > 0)
                                <button type="button" class="btn btn-danger btn-sm"
                                    onclick="confirmDeleteAll({{ $siswa->total() }})">
                                    <i class="bi bi-trash me-1"></i>
                                    Hapus Semua
                                </button>
                            @endif

                            <a href="{{ route('admin.siswa.import') }}" class="btn btn-success btn-sm">
                                <i class="bi bi-file-earmark-spreadsheet me-1"></i>
                                Import Excel
                            </a>
                            <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>
                                Tambah Siswa
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success-soft alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger-soft alert-dismissible fade show" role="alert">
                            <i class="bi bi-x-circle text-danger me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Search Bar -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <form action="{{ route('admin.siswa.index') }}" method="GET" class="search-form">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Cari nama, NIS, kelas, atau email..." value="{{ request('search') }}">
                                    @if (request('search'))
                                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">
                                            <i class="bi bi-x"></i>
                                        </a>
                                    @else
                                        <button type="submit" class="btn btn-primary">
                                            Cari
                                        </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <small class="text-muted">
                                Menampilkan {{ $siswa->firstItem() ?? 0 }} - {{ $siswa->lastItem() ?? 0 }}
                                dari {{ $siswa->total() }} siswa
                            </small>
                        </div>
                    </div>

                    @if ($siswa->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60" class="text-center">No</th>
                                        <th width="120">NIS</th>
                                        <th>Nama</th>
                                        <th width="150">Kelas</th>
                                        <th>Email</th>
                                        <th width="120" class="text-center">Status</th>
                                        <th width="180" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($siswa as $index => $s)
                                        <tr>
                                            <td class="text-center">
                                                <span class="fw-semibold text-muted">
                                                    {{ ($siswa->currentPage() - 1) * $siswa->perPage() + $index + 1 }}
                                                </span>
                                            </td>
                                            <td>
                                                <strong class="text-dark">{{ $s->nis ?? '-' }}</strong>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle me-2">
                                                        {{ strtoupper(substr($s->name, 0, 1)) }}
                                                    </div>
                                                    <span class="text-dark">{{ $s->name }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-info-soft">{{ $s->class ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $s->email }}</small>
                                            </td>
                                            <td class="text-center">
                                                @if ($s->has_voted)
                                                    <span class="badge badge-success-soft">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Sudah Vote
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted">
                                                        <i class="bi bi-circle me-1"></i>
                                                        Belum Vote
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('admin.siswa.edit', $s) }}"
                                                        class="btn btn-outline-primary" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>

                                                    @if ($s->has_voted)
                                                        <form action="{{ route('admin.siswa.reset-vote', $s) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Reset status voting siswa ini?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-info"
                                                                title="Reset Vote">
                                                                <i class="bi bi-arrow-clockwise"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <form action="{{ route('admin.siswa.destroy', $s) }}" method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger"
                                                            title="Hapus">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">
                            <div>
                                <small class="text-muted">
                                    Halaman {{ $siswa->currentPage() }} dari {{ $siswa->lastPage() }}
                                </small>
                            </div>
                            <div>
                                {{ $siswa->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            @if (request('search'))
                                <i class="bi bi-search text-muted" style="font-size: 4rem;"></i>
                                <p class="text-muted mt-3 mb-2">Tidak ada hasil untuk "{{ request('search') }}"</p>
                                <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Kembali ke Semua Siswa
                                </a>
                            @else
                                <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                                <p class="text-muted mt-3 mb-4">Belum ada data siswa</p>
                                <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i>
                                    Tambah Siswa
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden Form for Delete All -->
    <form id="deleteAllForm" action="{{ route('admin.siswa.delete-all') }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDeleteAll(totalStudents) {
            Swal.fire({
                title: 'Hapus Semua Siswa?',
                html: `
            <div class="text-start">
                <p class="mb-3"><strong>PERHATIAN!</strong></p>
                <p class="mb-2">Anda akan menghapus:</p>
                <ul class="mb-3">
                    <li><strong>${totalStudents} data siswa</strong></li>
                    <li>Semua vote yang terkait</li>
                    <li>Semua status voting siswa</li>
                </ul>
                <p class="text-danger mb-0"><strong>Aksi ini TIDAK DAPAT dibatalkan!</strong></p>
            </div>
        `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus Semua',
                cancelButtonText: '<i class="bi bi-x-circle"></i> Batal',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteAllForm').submit();
                }
            });
        }
    </script>
@endsection
