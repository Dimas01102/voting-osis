@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

        <div class="row g-4 mb-4">

            <!-- WARNING: Voting Final -->
            @if ($votingSetting->isVotingFinalized())
                <div class="col-12">
                    <div class="alert alert-danger-soft d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-lock-fill text-danger me-2"></i>
                            <strong>Voting Sudah Final!</strong>
                            Hasil sudah diumumkan pada {{ $votingSetting->getFormattedAnnouncementDate() }}.
                        </div>
                        <button type="button" class="btn btn-warning-soft" onclick="confirmReset()">
                            <i class="bi bi-arrow-clockwise"></i> Reset & Mulai Baru
                        </button>
                    </div>
                </div>
            @endif

            <!-- INFO: Ada Data Vote -->
            @if (!$votingSetting->is_active && !$votingSetting->isVotingFinalized() && \App\Models\Vote::count() > 0)
                <div class="col-12">
                    <div class="alert alert-warning-soft d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                            <strong>Perhatian:</strong>
                            Ada {{ \App\Models\Vote::count() }} suara tersimpan.
                            Jika membuka voting lagi, semua data akan direset otomatis.
                        </div>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="confirmReset()">
                            <i class="bi bi-trash"></i> Reset Sekarang
                        </button>
                    </div>
                </div>
            @endif

            <!-- Voting Status Card -->
            <div class="col-12">
                <div class="card card-elevated">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <h5 class="mb-2 text-dark fw-bold">
                                    <i class="bi bi-power text-primary me-2"></i>
                                    Status Voting
                                </h5>
                                <p class="mb-2 text-muted">Kontrol status voting untuk seluruh siswa</p>

                                <!-- Info Tanggal Pengumuman -->
                                @if ($votingSetting->announcement_date)
                                    @if ($votingSetting->canViewResults())
                                        <div class="mt-3">
                                            <span class="badge badge-success-soft">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Hasil diumumkan: {{ $votingSetting->getFormattedAnnouncementDate() }}
                                            </span>
                                        </div>
                                    @else
                                        <div class="mt-3">
                                            <span class="badge badge-info-soft">
                                                <i class="bi bi-clock me-1"></i>
                                                Pengumuman: {{ $votingSetting->getFormattedAnnouncementDate() }}
                                            </span>
                                            <br>
                                            <span
                                                class="badge badge-primary mt-2">{{ $votingSetting->getTimeUntilAnnouncement() }}</span>
                                        </div>
                                    @endif
                                @else
                                    <div class="mt-3">
                                        <span class="badge bg-light text-muted">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Tanggal pengumuman belum diatur
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <button type="button"
                                class="btn {{ $votingSetting->is_active ? 'btn-danger' : 'btn-success' }} btn-lg px-4"
                                onclick="confirmToggle({{ $votingSetting->is_active ? 'false' : 'true' }}, {{ \App\Models\Vote::count() }})"
                                @if ($votingSetting->isVotingFinalized()) disabled @endif>
                                <i class="bi bi-{{ $votingSetting->is_active ? 'x-circle' : 'check-circle' }} me-2"></i>
                                {{ $votingSetting->is_active ? 'Tutup Voting' : 'Buka Voting' }}
                            </button>
                        </div>

                        <div class="mt-3">
                            @if ($votingSetting->is_active)
                                <div class="alert alert-success-soft mb-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Voting sedang <strong>AKTIF</strong>. Siswa dapat melakukan voting sekarang.
                                </div>
                            @else
                                <div class="alert alert-secondary-soft mb-0">
                                    <i class="bi bi-x-circle-fill text-secondary me-2"></i>
                                    Voting sedang <strong>TIDAK AKTIF</strong>. Siswa tidak dapat melakukan voting.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="col-md-3 col-6">
                <div class="stat-card stat-card-primary">
                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Kandidat</p>
                        <h3 class="stat-value">{{ $totalCandidates }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card stat-card-info">
                    <div class="stat-icon">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Pemilih</p>
                        <h3 class="stat-value">{{ $totalVoters }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card stat-card-success">
                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Suara Masuk</p>
                        <h3 class="stat-value">{{ $totalVotes }}</h3>
                        <small class="text-muted">dari {{ $totalVoters }}</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card stat-card-warning">
                    <div class="stat-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Partisipasi</p>
                        @php
                            $participation = $totalVoters > 0 ? ($totalVotes / $totalVoters) * 100 : 0;
                        @endphp
                        <h3 class="stat-value">{{ number_format($participation, 1) }}%</h3>
                        <small class="text-muted">{{ $totalVotes }}/{{ $totalVoters }}</small>
                    </div>
                </div>
            </div>

            <!-- Pengumuman Hasil -->
            <div class="col-12">
                <div class="card card-elevated">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-calendar-event text-primary me-2"></i>
                            Pengumuman Hasil
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                @if ($votingSetting->announcement_date)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-clock text-primary me-2 fs-5"></i>
                                        <div>
                                            <small class="text-muted d-block">Tanggal Pengumuman</small>
                                            <strong
                                                class="text-primary">{{ $votingSetting->getFormattedAnnouncementDate() }}</strong>
                                        </div>
                                    </div>

                                    @if ($votingSetting->canViewResults())
                                        <span class="badge badge-success-soft">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Hasil sudah dapat dilihat siswa
                                        </span>
                                    @else
                                        <span class="badge badge-warning-soft">
                                            <i class="bi bi-hourglass-split me-1"></i>
                                            Menunggu pengumuman
                                        </span>
                                    @endif
                                @else
                                    <div class="text-muted">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Tanggal pengumuman belum diatur
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <button type="button" class="btn btn-primary btn-sm px-4" data-bs-toggle="modal"
                                    data-bs-target="#announcementModal" @if ($votingSetting->isVotingFinalized()) disabled @endif>
                                    <i class="bi bi-calendar-plus me-2"></i>
                                    {{ $votingSetting->announcement_date ? 'Ubah' : 'Atur' }} Tanggal
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Set Announcement Date -->
        <div class="modal fade" id="announcementModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-calendar-event text-primary me-2"></i>
                            Atur Tanggal Pengumuman
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="announcementForm" action="{{ route('admin.announcement-date') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tanggal & Waktu Pengumuman</label>
                                @php
                                    $announcementDateValue = '';
                                    if ($votingSetting->announcement_date) {
                                        try {
                                            $date =
                                                $votingSetting->announcement_date instanceof \Carbon\Carbon
                                                    ? $votingSetting->announcement_date
                                                    : \Carbon\Carbon::parse($votingSetting->announcement_date);
                                            $announcementDateValue = $date->format('Y-m-d\TH:i');
                                        } catch (\Exception $e) {
                                            $announcementDateValue = '';
                                        }
                                    }
                                @endphp
                                <input type="datetime-local" name="announcement_date" class="form-control form-control-lg"
                                    value="{{ $announcementDateValue }}" required>
                                <div class="form-text">
                                    <i class="bi bi-info-circle text-primary"></i>
                                    Siswa hanya bisa melihat hasil setelah tanggal ini. Voting akan otomatis tutup total.
                                </div>
                            </div>

                            @if ($votingSetting->is_active)
                                <div class="alert alert-warning-soft">
                                    <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                                    <small><strong>Perhatian:</strong> Voting masih aktif. Siswa masih bisa vote sampai tanggal
                                        pengumuman.</small>
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-2"></i>
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Quick Results -->
        <div class="row">
            <div class="col-12">
                <div class="card card-elevated">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">
                                <i class="bi bi-bar-chart text-primary me-2"></i>
                                Perolehan Suara Sementara
                            </h6>
                            <a href="{{ route('admin.results') }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-arrow-right-circle me-2"></i>
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($candidates->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="60" class="text-center">No</th>
                                            <th>Kandidat</th>
                                            <th width="150" class="text-center">Jumlah Suara</th>
                                            <th width="250">Persentase</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($candidates as $index => $candidate)
                                            <tr>
                                                <td class="text-center">
                                                    <span class="fw-bold text-muted">{{ $index + 1 }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if ($candidate->photo)
                                                            <img src="{{ asset('uploads/candidates/' . $candidate->photo) }}"
                                                                alt="{{ $candidate->name }}" class="rounded-circle me-3"
                                                                style="width: 45px; height: 45px; object-fit: cover; border: 2px solid #e0e0e0;">
                                                        @else
                                                            <div class="bg-light rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                                style="width: 45px; height: 45px; border: 2px solid #e0e0e0;">
                                                                <i class="bi bi-person text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <strong class="text-dark">{{ $candidate->name }}</strong>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-primary-soft fs-6 px-3 py-2">
                                                        {{ $candidate->votes_count }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $percentage =
                                                            $totalVotes > 0
                                                                ? ($candidate->votes_count / $totalVotes) * 100
                                                                : 0;
                                                    @endphp
                                                    <div class="d-flex align-items-center">
                                                        <div class="progress flex-grow-1" style="height: 28px;">
                                                            <div class="progress-bar bg-gradient-primary" role="progressbar"
                                                                style="width: {{ $percentage }}%">
                                                                <strong>{{ number_format($percentage, 1) }}%</strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                                <p class="text-muted mt-3 mb-4">Belum ada kandidat terdaftar</p>
                                <a href="{{ route('admin.candidates.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i>
                                    Tambah Kandidat
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Hidden Forms -->
        <form id="toggleVotingForm" action="{{ route('admin.toggle-voting') }}" method="POST" style="display:none;">
            @csrf
        </form>

        <form id="resetVotingForm" action="{{ route('admin.reset-voting') }}" method="POST" style="display:none;">
            @csrf
        </form>
    @endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmToggle(willOpen, voteCount) {
            if (willOpen) {
                if (voteCount > 0) {
                    Swal.fire({
                        title: 'Perhatian!',
                        html: `
                    <p class="mb-2">Ada <strong>${voteCount} suara</strong> tersimpan.</p>
                    <p class="mb-0">Semua data akan <span class="text-danger"><strong>dihapus otomatis</strong></span>.</p>
                `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Buka Voting',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#10b981',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) document.getElementById('toggleVotingForm').submit();
                    });
                } else {
                    Swal.fire({
                        title: 'Buka Voting?',
                        text: 'Siswa akan mulai bisa melakukan voting.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Buka',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#10b981',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) document.getElementById('toggleVotingForm').submit();
                    });
                }
            } else {
                Swal.fire({
                    title: 'Tutup Voting?',
                    text: 'Siswa tidak akan bisa melakukan voting.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Tutup',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) document.getElementById('toggleVotingForm').submit();
                });
            }
        }

        function confirmReset() {
            const voteCount = {{ \App\Models\Vote::count() }};
            Swal.fire({
                title: 'Reset Semua Data?',
                html: `
            <div class="text-start">
                <p class="mb-2"><strong>Data yang akan dihapus:</strong></p>
                <ul class="mb-3">
                    <li>${voteCount} suara</li>
                    <li>Status semua siswa</li>
                    <li>Tanggal pengumuman</li>
                </ul>
                <p class="text-danger mb-0"><strong>Tidak dapat dibatalkan!</strong></p>
            </div>
        `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Reset',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('resetVotingForm').submit();
            });
        }

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#10b981',
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#dc3545'
            });
        @endif
    </script>
@endsection
