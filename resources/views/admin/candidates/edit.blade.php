@extends('layouts.admin')

@section('title', 'Edit Kandidat')
@section('page-title', 'Edit Kandidat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Form Edit Kandidat</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.candidates.update', $candidate) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $candidate->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" 
                                   value="{{ old('nis', $candidate->nis) }}" required>
                            @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kelas <span class="text-danger">*</span></label>
                            <input type="text" name="class" class="form-control @error('class') is-invalid @enderror" 
                                   value="{{ old('class', $candidate->class) }}" placeholder="Contoh: XII IPA 1" required>
                            @error('class')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                            <input type="text" name="academic_year" class="form-control @error('academic_year') is-invalid @enderror" 
                                   value="{{ old('academic_year', $candidate->academic_year) }}" placeholder="Contoh: 2024/2025" required>
                            @error('academic_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Kandidat</label>
                        @if($candidate->photo)
                        <div class="mb-2">
                            <img src="{{ asset('uploads/candidates/' . $candidate->photo) }}" 
                                 alt="{{ $candidate->name }}" 
                                 class="img-thumbnail" 
                                 style="max-width: 200px; max-height: 200px; object-fit: cover;">
                        </div>
                        @endif
                        <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                        @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Visi <span class="text-danger">*</span></label>
                        <textarea name="vision" class="form-control @error('vision') is-invalid @enderror" rows="4" required>{{ old('vision', $candidate->vision) }}</textarea>
                        @error('vision')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Misi <span class="text-danger">*</span></label>
                        <textarea name="mission" class="form-control @error('mission') is-invalid @enderror" rows="4" required>{{ old('mission', $candidate->mission) }}</textarea>
                        @error('mission')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Perbarui
                        </button>
                        <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection