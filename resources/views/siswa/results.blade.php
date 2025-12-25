@extends('layouts.siswa')

@section('title', 'Hasil Voting')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/siswa/results.css') }}">
    <link rel="stylesheet" href="{{ asset('css/siswa/voting.css') }}">
@endpush

@section('content')
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-pattern"></div>
        <div class="container position-relative">
            <!-- School Banner -->
            <div class="school-banner">
                <div class="school-logo-wrapper">
                    <img src="{{ asset('images/logo-sekolah.jpg') }}" alt="Logo Sekolah" class="school-logo">
                </div>
                <div class="school-info">
                    <h2 class="school-name">SMA NEGERI 1 BATAM</h2>
                    <p class="school-tagline">Membentuk Pemimpin Masa Depan</p>
                </div>
            </div>

            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">
                    <i class="bi bi-trophy-fill"></i>
                    <span>Hasil Voting OSIS</span>
                </h1>
                <p class="page-subtitle">Terima kasih atas partisipasi Anda dalam pemilihan Ketua OSIS</p>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Winner Section -->
        @if ($candidates->count() > 0)
            @php
                $winner = $candidates->first();
                $percentage = $totalVotes > 0 ? ($winner->votes_count / $totalVotes) * 100 : 0;
            @endphp
            <div class="winner-section">
                <div class="winner-badge">
                    <i class="bi bi-trophy-fill"></i>
                    <span>Ketua OSIS Terpilih</span>
                </div>

                <div class="winner-content">
                    <div class="winner-photo-wrapper">
                        @if ($winner->photo)
                            <img src="{{ asset('uploads/candidates/' . $winner->photo) }}" alt="{{ $winner->name }}"
                                class="winner-photo">
                        @else
                            <div class="winner-photo-placeholder">
                                <i class="bi bi-person-circle"></i>
                            </div>
                        @endif
                    </div>

                    <div class="winner-info">
                        <h2 class="winner-name">{{ $winner->name }}</h2>

                        <div class="winner-details">
                            <div class="winner-detail-item">
                                <i class="bi bi-card-text"></i>
                                <span><strong>NIS:</strong> {{ $winner->nis }}</span>
                            </div>
                            <div class="winner-detail-item">
                                <i class="bi bi-book"></i>
                                <span><strong>Kelas:</strong> {{ $winner->class }}</span>
                            </div>
                            <div class="winner-detail-item">
                                <i class="bi bi-calendar3"></i>
                                <span><strong>Tahun:</strong> {{ $winner->academic_year }}</span>
                            </div>
                        </div>

                        <div class="winner-votes-box">
                            <i class="bi bi-star-fill"></i>
                            <div>
                                <span class="votes-count">{{ $winner->votes_count }}</span>
                                <span class="votes-label">suara</span>
                                <span class="votes-percentage">({{ number_format($percentage, 1) }}%)</span>
                            </div>
                        </div>

                        <!-- Visi Misi Buttons -->
                        <div class="winner-actions">
                            <button type="button" class="btn-detail" onclick="showWinnerDetail('visi')">
                                <i class="bi bi-lightbulb"></i> Lihat Visi
                            </button>
                            <button type="button" class="btn-detail" onclick="showWinnerDetail('misi')">
                                <i class="bi bi-bullseye"></i> Lihat Misi
                            </button>
                        </div>

                        <!-- Hidden data for modal -->
                        <div class="d-none" id="winner-data">
                            <div class="winner-visi">{{ $winner->vision }}</div>
                            <div class="winner-misi">{{ $winner->mission }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Info Box Stats -->
        <div class="stats-banner results-stats">
            <div class="stat-item">
                <i class="bi bi-people-fill"></i>
                <div class="stat-content">
                    <span class="stat-value">{{ $totalVotes }}</span>
                    <span class="stat-label">Total Suara</span>
                </div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <i class="bi bi-person-badge-fill"></i>
                <div class="stat-content">
                    <span class="stat-value">{{ $candidates->count() }}</span>
                    <span class="stat-label">Kandidat</span>
                </div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <i class="bi bi-graph-up-arrow"></i>
                <div class="stat-content">
                    <span class="stat-value">
                        {{ $totalVoters > 0 ? number_format(($totalVotes / $totalVoters) * 100, 1) : 0 }}%
                    </span>
                    <span class="stat-label">Partisipasi</span>
                </div>
            </div>
        </div>

        <!-- All Results -->
        <div class="results-list">
            <h5 class="results-list-title">
                <i class="bi bi-list-ol"></i>
                <span>Perolehan Seluruh Kandidat</span>
            </h5>

            @forelse($candidates as $index => $candidate)
                @php
                    $percentage = $totalVotes > 0 ? ($candidate->votes_count / $totalVotes) * 100 : 0;
                @endphp
                <div class="result-item {{ $index === 0 ? 'winner-item' : '' }}">
                    <div class="result-rank rank-{{ $index + 1 }}">
                        @if ($index === 0)
                            <i class="bi bi-trophy-fill"></i>
                        @elseif($index === 1)
                            <i class="bi bi-award-fill"></i>
                        @elseif($index === 2)
                            <i class="bi bi-award-fill"></i>
                        @else
                            <span>#{{ $index + 1 }}</span>
                        @endif
                    </div>

                    <div class="result-photo-wrapper">
                        @if ($candidate->photo)
                            <img src="{{ asset('uploads/candidates/' . $candidate->photo) }}" alt="{{ $candidate->name }}"
                                class="result-photo">
                        @else
                            <div class="result-photo-placeholder">
                                <i class="bi bi-person-circle"></i>
                            </div>
                        @endif
                    </div>

                    <div class="result-info">
                        <div class="result-name">{{ $candidate->name }}</div>
                        <div class="result-details">
                            <span><i class="bi bi-card-text"></i> {{ $candidate->nis }}</span>
                            <span class="separator">•</span>
                            <span><i class="bi bi-book"></i> {{ $candidate->class }}</span>
                            <span class="separator">•</span>
                            <span><i class="bi bi-calendar3"></i> {{ $candidate->academic_year }}</span>
                        </div>
                    </div>

                    <div class="result-votes">
                        <div class="result-count">{{ $candidate->votes_count }}</div>
                        <div class="result-percentage">{{ number_format($percentage, 1) }}%</div>
                        <div class="result-progress">
                            <div class="result-progress-bar" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state-small">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada data hasil</p>
                </div>
            @endforelse
        </div>

        <!-- Motivational Quote -->
        <div class="quote-card">
            <i class="bi bi-quote"></i>
            <p class="quote-text">"Terima kasih telah berpartisipasi dalam demokrasi sekolah. Setiap suara Anda sangat
                berarti untuk masa depan OSIS."</p>
        </div>
    </div>

    <!-- Modal Detail Visi Winner -->
    <div class="modal fade" id="visiModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-gradient-blue border-0 pb-4">
                    <div class="d-flex align-items-center gap-3 w-100">
                        <div class="lottie-icon-wrapper">
                            <i class="bi bi-lightbulb-fill" style="font-size: 2.5rem; color: white;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="modal-title text-white mb-1 fw-bold">Visi Ketua OSIS Terpilih</h5>
                            <p class="text-white-50 mb-0 small">{{ $winner->name ?? '' }}</p>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body p-4">
                    <div class="vision-content">
                        <div id="visiContent" style="white-space: pre-wrap; line-height: 1.8; color: #374151;"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Misi Winner -->
    <div class="modal fade" id="misiModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-gradient-green border-0 pb-4">
                    <div class="d-flex align-items-center gap-3 w-100">
                        <div class="lottie-icon-wrapper">
                            <i class="bi bi-bullseye" style="font-size: 2.5rem; color: white;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="modal-title text-white mb-1 fw-bold">Misi Ketua OSIS Terpilih</h5>
                            <p class="text-white-50 mb-0 small">{{ $winner->name ?? '' }}</p>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>
                <div class="modal-body p-4">
                    <div class="mission-content">
                        <div id="misiContent" style="white-space: pre-wrap; line-height: 1.8; color: #374151;"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <script>
        // Confetti celebration
        window.addEventListener('load', function() {
            @if ($candidates->count() > 0)
                setTimeout(() => {
                    confetti({
                        particleCount: 100,
                        spread: 70,
                        origin: {
                            y: 0.6
                        },
                        colors: ['#10b981', '#3b82f6', '#f59e0b']
                    });
                }, 300);
            @endif
        });

        // Show winner detail modal
        function showWinnerDetail(type) {
            const winnerData = document.getElementById('winner-data');

            if (type === 'visi') {
                const content = winnerData.querySelector('.winner-visi').textContent;
                document.getElementById('visiContent').textContent = content;
                new bootstrap.Modal(document.getElementById('visiModal')).show();
            } else {
                const content = winnerData.querySelector('.winner-misi').textContent;
                document.getElementById('misiContent').textContent = content;
                new bootstrap.Modal(document.getElementById('misiModal')).show();
            }
        }
    </script>

@endsection
