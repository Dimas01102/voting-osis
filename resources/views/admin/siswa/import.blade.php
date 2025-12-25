@extends('layouts.admin')

@section('title', 'Import Siswa')
@section('page-title', 'Import Data Siswa dari Excel')

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-spreadsheet"></i> Upload File Excel/CSV</h5>
                </div>
                <div class="card-body">
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-x-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle"></i> {{ session('warning') }}
                            @if (session('import_errors'))
                                <hr>
                                <strong>Detail Error:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach (session('import_errors') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.siswa.import.process') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">File Excel/CSV <span class="text-danger">*</span></label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                                accept=".xlsx,.xls,.csv" required>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: .xlsx, .xls, atau .csv (Maks 2MB)</small>
                        </div>

                        <div class="alert alert-info">
                            <strong><i class="bi bi-info-circle"></i> Catatan Penting:</strong>
                            <ul class="mb-0 mt-2">
                                <li>File harus mengikuti format template yang disediakan</li>
                                <li>Kolom wajib: NIS, Nama, Kelas, Email</li>
                                <li>Kolom Password opsional (default: siswa123)</li>
                                <li>Email yang sudah terdaftar akan dilewati</li>
                                <li>Pastikan tidak ada email duplikat dalam file</li>
                            </ul>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload"></i> Upload & Import
                            </button>
                            <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-download"></i> Download Template</h5>
                </div>
                <div class="card-body">
                    <p>Download template Excel untuk memudahkan import data siswa.</p>

                    <a href="{{ route('admin.siswa.template') }}" class="btn btn-success w-100 mb-3">
                        <i class="bi bi-file-earmark-excel"></i> Download Template Excel
                    </a>

                    <div class="alert alert-light border">
                        <strong>Format Template:</strong>
                        <table class="table table-sm table-bordered mt-2 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2024001</td>
                                    <td>Budi</td>
                                    <td>XII IPA 1</td>
                                    <td>budi@siswa.sch.id</td>
                                    <td>siswa123</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
