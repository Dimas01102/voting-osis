@extends('layouts.admin')

@section('title', 'Hasil Voting')
@section('page-title', 'Hasil Voting')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/results.css') }}">


    @section('content')

        <div class="col-12 mb-3">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>
                Kembali ke Dashboard
            </a>
        </div>

        <div class="row g-4">
            <!-- Header Stats -->
            <div class="col-12">
                <div class="card card-elevated">
                    <div class="card-body p-4">
                        <div class="row align-items-center g-4">
                            <div class="col-md-6">
                                <h5 class="mb-3 fw-bold text-dark">
                                    <i class="bi bi-trophy text-warning me-2"></i>
                                    Hasil Voting OSIS
                                </h5>
                                @if ($votingSetting->is_active)
                                    <div class="alert alert-success-soft mb-0">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        Voting sedang <strong>AKTIF</strong>
                                    </div>
                                @else
                                    <div class="alert alert-secondary-soft mb-0">
                                        <i class="bi bi-x-circle-fill text-secondary me-2"></i>
                                        Voting sudah <strong>DITUTUP</strong>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="row g-3">
                                    <div class="col-4">
                                        <div class="text-center">
                                            <div class="fs-2 fw-bold text-primary">{{ $totalVotes }}</div>
                                            <small class="text-muted">Total Suara</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-center">
                                            <div class="fs-2 fw-bold text-info">{{ $totalVoters }}</div>
                                            <small class="text-muted">Total Pemilih</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-center">
                                            <div class="fs-2 fw-bold text-success">
                                                {{ $totalVoters > 0 ? number_format(($totalVotes / $totalVoters) * 100, 1) : 0 }}%
                                            </div>
                                            <small class="text-muted">Partisipasi</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Card -->
            <div class="col-12">
                <div class="card card-elevated">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-bar-chart-fill text-primary me-2"></i>
                            Grafik Perolehan Suara
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <canvas id="votingChart" height="80"></canvas>
                    </div>
                </div>
            </div>

            <!-- Results Table -->
            <div class="col-12">
                <div class="card card-elevated">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-list-ol text-primary me-2"></i>
                            Ranking Kandidat
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        @if ($candidates->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="100" class="text-center ps-4">Peringkat</th>
                                            <th width="100">Foto</th>
                                            <th>Kandidat</th>
                                            <th width="150" class="text-center">Jumlah Suara</th>
                                            <th width="300" class="pe-4">Persentase</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($candidates as $index => $candidate)
                                            <tr>
                                                <td class="text-center ps-4">
                                                    @if ($index == 0)
                                                        <div class="ranking-badge ranking-gold">
                                                            <i class="bi bi-trophy-fill"></i>
                                                            <span class="ms-1">#1</span>
                                                        </div>
                                                    @elseif($index == 1)
                                                        <div class="ranking-badge ranking-silver">
                                                            <i class="bi bi-award-fill"></i>
                                                            <span class="ms-1">#2</span>
                                                        </div>
                                                    @elseif($index == 2)
                                                        <div class="ranking-badge ranking-bronze">
                                                            <i class="bi bi-award-fill"></i>
                                                            <span class="ms-1">#3</span>
                                                        </div>
                                                    @else
                                                        <span
                                                            class="badge bg-light text-dark fw-semibold">#{{ $index + 1 }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($candidate->photo)
                                                        <img src="{{ asset('uploads/candidates/' . $candidate->photo) }}"
                                                            alt="{{ $candidate->name }}" class="candidate-photo">
                                                    @else
                                                        <div class="candidate-photo-placeholder">
                                                            <i class="bi bi-person"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div>
                                                        <strong class="text-dark fs-6">{{ $candidate->name }}</strong>
                                                        <div class="text-muted small mt-1">
                                                            {{ Str::limit($candidate->vision, 80) }}</div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-primary-soft fs-6 px-3 py-2">
                                                        {{ $candidate->votes_count }} suara
                                                    </span>
                                                </td>
                                                <td class="pe-4">
                                                    @php
                                                        $percentage =
                                                            $totalVotes > 0
                                                                ? ($candidate->votes_count / $totalVotes) * 100
                                                                : 0;
                                                    @endphp
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="progress flex-grow-1" style="height: 32px;">
                                                            <div class="progress-bar 
                                                        @if ($index == 0) bg-gradient-gold
                                                        @elseif($index == 1) bg-gradient-silver
                                                        @elseif($index == 2) bg-gradient-bronze
                                                        @else bg-gradient-primary @endif"
                                                                role="progressbar" style="width: {{ $percentage }}%">
                                                                <strong
                                                                    class="px-2">{{ number_format($percentage, 1) }}%</strong>
                                                            </div>
                                                        </div>
                                                        <span class="text-muted fw-semibold" style="min-width: 55px;">
                                                            {{ number_format($percentage, 1) }}%
                                                        </span>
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
                                <p class="text-muted mt-3">Belum ada data hasil voting</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Back Button -->
        </div>
    @endsection

    @section('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var ctx = document.getElementById('votingChart');
                if (ctx) {
                    ctx = ctx.getContext('2d');

                    const labels = [
                        @foreach ($candidates as $candidate)
                            '{{ $candidate->name }}',
                        @endforeach
                    ];

                    const data = [
                        @foreach ($candidates as $candidate)
                            {{ $candidate->votes_count }},
                        @endforeach
                    ];

                    // Generate colors based on ranking
                    const colors = labels.map((label, index) => {
                        if (index === 0) return 'rgba(251, 191, 36, 0.8)'; // Gold
                        if (index === 1) return 'rgba(148, 163, 184, 0.8)'; // Silver
                        if (index === 2) return 'rgba(234, 88, 12, 0.8)'; // Bronze
                        return 'rgba(59, 130, 246, 0.8)'; // Blue
                    });

                    const borderColors = labels.map((label, index) => {
                        if (index === 0) return 'rgba(251, 191, 36, 1)';
                        if (index === 1) return 'rgba(148, 163, 184, 1)';
                        if (index === 2) return 'rgba(234, 88, 12, 1)';
                        return 'rgba(59, 130, 246, 1)';
                    });

                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Jumlah Suara',
                                data: data,
                                backgroundColor: colors,
                                borderColor: borderColors,
                                borderWidth: 2,
                                borderRadius: 8,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                title: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                    padding: 12,
                                    titleFont: {
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    bodyFont: {
                                        size: 13
                                    },
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: function(context) {
                                            return ' ' + context.parsed.y + ' suara';
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1,
                                        font: {
                                            size: 12
                                        }
                                    },
                                    grid: {
                                        color: 'rgba(0, 0, 0, 0.05)',
                                        drawBorder: false
                                    }
                                },
                                x: {
                                    ticks: {
                                        font: {
                                            size: 12,
                                            weight: '600'
                                        }
                                    },
                                    grid: {
                                        display: false,
                                        drawBorder: false
                                    }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endsection
