@extends('layouts.admin')

@section('title', 'Kandidat')
@section('page-title', 'Manajemen Kandidat')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/candidate.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <!-- WARNING: Voting Aktif -->
        @if($votingSetting->is_active)
        <div class="alert alert-warning mb-3">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Perhatian:</strong> Voting sedang berlangsung. Edit dan hapus kandidat dinonaktifkan untuk menjaga integritas hasil voting.
        </div>
        @endif

        <!-- INFO: Ada Data Vote -->
        @if(!$votingSetting->is_active && \App\Models\Vote::count() > 0)
        <div class="alert alert-info mb-3">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Info:</strong> Ada {{ \App\Models\Vote::count() }} suara tersimpan. 
            Kandidat dengan suara tidak dapat dihapus. Buka voting baru untuk reset semua data.
        </div>
        @endif

        <div class="card">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-people text-primary me-2"></i>
                        Daftar Kandidat OSIS
                    </h5>
                    <a href="{{ route('admin.candidates.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Kandidat
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if($candidates->count() > 0)
                    @foreach($candidates as $index => $candidate)
                    <div class="candidate-card d-flex align-items-center gap-3">
                        <!-- Nomor -->
                        <div class="text-center" style="width: 40px;">
                            <span class="badge bg-primary fs-6">{{ $index + 1 }}</span>
                        </div>

                        <!-- Foto -->
                        @if($candidate->photo)
                        <img src="{{ asset('uploads/candidates/' . $candidate->photo) }}" 
                             alt="{{ $candidate->name }}" 
                             class="candidate-photo">
                        @else
                        <div class="candidate-photo-placeholder">
                            <i class="bi bi-person text-muted" style="font-size: 2.5rem;"></i>
                        </div>
                        @endif
                        
                        <!-- Info -->
                        <div class="candidate-info">
                            <h6 class="candidate-name">{{ $candidate->name }}</h6>
                            
                            <div class="candidate-meta">
                                <div class="meta-item">
                                    <i class="bi bi-card-text"></i>
                                    <span><strong>NIS:</strong> {{ $candidate->nis }}</span>
                                </div>
                                <div class="meta-item">
                                    <i class="bi bi-book"></i>
                                    <span><strong>Kelas:</strong> {{ $candidate->class }}</span>
                                </div>
                                <div class="meta-item">
                                    <i class="bi bi-calendar"></i>
                                    <span><strong>Tahun:</strong> {{ $candidate->academic_year }}</span>
                                </div>
                            </div>
                            
                            <p class="candidate-vision">
                                <i class="bi bi-lightbulb text-warning me-1"></i>
                                <strong>Visi:</strong> {{ Str::limit($candidate->vision, 100) }}
                            </p>
                            
                            <p class="candidate-vision">
                                <i class="bi bi-bullseye text-danger me-1"></i>
                                <strong>Misi:</strong> {{ Str::limit($candidate->mission, 100) }}
                            </p>
                        </div>
                        
                        <!-- Actions -->
                        <div class="candidate-actions">
                            <a href="{{ route('admin.candidates.edit', $candidate) }}" 
                               class="btn btn-warning btn-sm {{ $votingSetting->is_active ? 'disabled' : '' }}"
                               @if($votingSetting->is_active) 
                                   onclick="alert('Tidak dapat mengedit kandidat saat voting aktif!'); return false;"
                               @endif
                               title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            
                            <form action="{{ route('admin.candidates.destroy', $candidate) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirmDelete(event, {{ $votingSetting->is_active ? 'true' : 'false' }}, {{ $candidate->votes()->count() }})">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-danger btn-sm {{ ($votingSetting->is_active || $candidate->votes()->count() > 0) ? 'disabled' : '' }}"
                                        @if($votingSetting->is_active || $candidate->votes()->count() > 0) disabled @endif
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3 mb-4">Belum ada kandidat terdaftar</p>
                    <a href="{{ route('admin.candidates.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Kandidat
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(event, isActive, hasVotes) {
    if (isActive) {
        event.preventDefault();
        alert('Tidak dapat menghapus kandidat saat voting sedang berlangsung!');
        return false;
    }

    if (hasVotes > 0) {
        event.preventDefault();
        alert('Tidak dapat menghapus kandidat yang sudah pernah mendapat vote! Buka voting baru untuk reset.');
        return false;
    }

    return confirm('Yakin ingin menghapus kandidat ini?');
}
</script>
@endsection