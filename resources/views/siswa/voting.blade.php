@extends('layouts.siswa')

@section('title', 'Voting OSIS')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/siswa/voting.css') }}">
@endpush

@section('content')
    <!-- Hero Section with Background Pattern -->
    <div class="hero-section">
        <div class="hero-pattern"></div>
        <div class="container position-relative">
            <!-- School Logo & Info Banner -->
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
                    <i class="bi bi-award-fill"></i>
                    <span>Pemilihan Ketua OSIS</span>
                </h1>
                <p class="page-subtitle">Pilih pemimpin terbaik untuk masa depan organisasi kita</p>

                <!-- Stats Banner -->
                @if (!$hasVoted && $votingSetting->isVotingActive())
                    <div class="stats-banner">
                        <div class="stat-item">
                            <i class="bi bi-people-fill"></i>
                            <div class="stat-content">
                                <span class="stat-value">{{ $candidates->count() }}</span>
                                <span class="stat-label">Kandidat</span>
                            </div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item">
                            <i class="bi bi-clock-fill"></i>
                            <div class="stat-content">
                                <span class="stat-value" id="votingTimeLeft">Aktif</span>
                                <span class="stat-label">Status Voting</span>
                            </div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item">
                            <i class="bi bi-shield-check"></i>
                            <div class="stat-content">
                                <span class="stat-value">Aman</span>
                                <span class="stat-label">Privasi</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="container">
        @if ($hasVoted)
            <!-- Already Voted -->
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8">
                    <div class="success-card">
                        <div class="success-icon-wrapper">
                            <dotlottie-wc src="https://lottie.host/3bdf097f-ea63-4c5a-8da8-4e0bfa8be5eb/01tpBbifKD.lottie"
                                background="transparent" speed="1" style="width:200px;height:200px" loop autoplay>
                            </dotlottie-wc>
                        </div>
                        <h3 class="success-title">Terima Kasih Sudah Melakukan Voting!</h3>
                        <p class="success-subtitle">Suara Anda telah berhasil tersimpan dengan aman</p>

                        @if ($votedCandidate)
                            <div class="voted-info">
                                <i class="bi bi-person-check-fill"></i>
                                <div>
                                    <span class="voted-label">Anda telah memilih:</span>
                                    <strong class="voted-name">{{ $votedCandidate->name }}</strong>
                                </div>
                            </div>
                        @endif

                        <!-- Pengumuman Hasil -->
                        @if ($votingSetting->announcement_date)
                            @if ($votingSetting->canViewResults())
                                <div class="announcement-card announcement-ready">
                                    <i class="bi bi-trophy-fill"></i>
                                    <div class="announcement-content">
                                        <h4>Hasil Voting Sudah Tersedia!</h4>
                                        <p>Lihat siapa pemenangnya</p>
                                    </div>
                                    <a href="{{ route('siswa.results') }}" class="btn-view-results">
                                        <i class="bi bi-bar-chart-fill"></i> Lihat Hasil
                                    </a>
                                </div>
                            @else
                                <div class="announcement-card announcement-waiting">
                                    <i class="bi bi-calendar-event"></i>
                                    <div class="announcement-content">
                                        <h4>Pengumuman Hasil</h4>
                                        <p class="announcement-date">
                                            {{ $votingSetting->getFormattedAnnouncementDate() }}
                                        </p>
                                        <div class="countdown-wrapper">
                                            <div class="countdown-badge" id="countdown">
                                                {{ $votingSetting->getTimeUntilAnnouncement() }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="announcement-card announcement-pending">
                                <i class="bi bi-info-circle"></i>
                                <div class="announcement-content">
                                    <h4>Pengumuman Segera</h4>
                                    <p>Tanggal pengumuman akan diinformasikan kemudian</p>
                                </div>
                            </div>
                        @endif

                        <!-- Motivational Quote -->
                        <div class="quote-card">
                            <i class="bi bi-quote"></i>
                            <p class="quote-text">"Pemimpin yang baik tidak dilahirkan, tetapi dipilih oleh orang-orang yang
                                percaya pada visinya."</p>
                        </div>
                    </div>
                </div>
            </div>
        @elseif(!$votingSetting->isVotingActive())
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8">
                    <div class="empty-state">
                        <div class="empty-animation d-flex justify-content-center mb-4">
                            <dotlottie-wc src="https://lottie.host/d85b4073-96ee-4c81-a545-a4dcd57bb821/DTJcYMRZXf.lottie"
                                background="transparent" speed="1" style="width:300px;height:300px" loop autoplay>
                            </dotlottie-wc>
                        </div>
                        <h3 class="empty-title">Voting Belum Dibuka</h3>
                        <p class="empty-text">
                            Periode voting belum dimulai. Mohon tunggu pengumuman resmi dari panitia.
                        </p>
                        <div class="info-boxes">
                            <div class="info-box">
                                <i class="bi bi-bell-fill"></i>
                                <p>Anda akan mendapatkan notifikasi saat voting dibuka</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Info Marquee -->
            <div class="marquee-container">
                <div class="marquee-content">
                    <span class="marquee-item"><i class="bi bi-info-circle-fill"></i> Pilih kandidat dengan cermat</span>
                    <span class="marquee-item"><i class="bi bi-shield-lock-fill"></i> Suara Anda dijamin
                        kerahasiaannya</span>
                    <span class="marquee-item"><i class="bi bi-check-circle-fill"></i> Pilihan tidak dapat diubah setelah
                        dikirim</span>
                    <span class="marquee-item"><i class="bi bi-people-fill"></i> Setiap siswa hanya bisa memilih 1
                        kali</span>
                </div>
            </div>

            <!-- Voting Instructions -->
            <div class="instruction-card">
                <h3 class="instruction-title">
                    <i class="bi bi-lightbulb-fill"></i> <span>Cara Memilih</span>
                </h3>
                <div class="instruction-steps">
                    <div class="step-item">
                        <span class="step-number">1</span>
                        <p>Baca visi & misi setiap kandidat</p>
                    </div>
                    <div class="step-item">
                        <span class="step-number">2</span>
                        <p>Pilih kandidat yang sesuai</p>
                    </div>
                    <div class="step-item">
                        <span class="step-number">3</span>
                        <p>Klik tombol "Kirim Suara Saya"</p>
                    </div>
                </div>
            </div>

            <!-- Voting Form -->
            <form id="votingForm" action="{{ route('siswa.vote.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="candidate_id" id="selectedCandidateId">

                <div class="candidates-section">
                    <h2 class="section-title">
                        <i class="bi bi-person-badge"></i> <span>Kandidat Ketua OSIS</span>
                    </h2>
                    <div class="row g-3 g-md-4">
                        @forelse($candidates as $candidate)
                            <div class="col-12 col-sm-6 col-lg-4">
                                <div class="candidate-card" id="card-{{ $candidate->id }}">
                                    <!-- Badge Nomor Urut -->
                                    <div class="candidate-badge">{{ $loop->iteration }}</div>

                                    <!-- Photo -->
                                    <div class="candidate-photo-wrapper" onclick="selectCandidate({{ $candidate->id }})">
                                        @if ($candidate->photo)
                                            <img src="{{ asset('uploads/candidates/' . $candidate->photo) }}"
                                                alt="{{ $candidate->name }}" class="candidate-photo">
                                        @else
                                            <div class="candidate-photo-placeholder">
                                                <i class="bi bi-person-circle"></i>
                                            </div>
                                        @endif
                                        <div class="photo-overlay">
                                            <i class="bi bi-hand-index"></i>
                                            <span>Klik untuk memilih</span>
                                        </div>
                                    </div>

                                    <!-- Body -->
                                    <div class="candidate-body">
                                        <h3 class="candidate-name">{{ $candidate->name }}</h3>

                                        <!-- Info -->
                                        <div class="candidate-info-row">
                                            <span class="info-label"><i class="bi bi-card-text"></i> NIS</span>
                                            <span class="info-value">{{ $candidate->nis }}</span>
                                        </div>
                                        <div class="candidate-info-row">
                                            <span class="info-label"><i class="bi bi-book"></i> Kelas</span>
                                            <span class="info-value">{{ $candidate->class }}</span>
                                        </div>
                                        <div class="candidate-info-row">
                                            <span class="info-label"><i class="bi bi-calendar3"></i> Tahun Ajaran</span>
                                            <span class="info-value">{{ $candidate->academic_year }}</span>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="d-flex gap-2 mt-3 mb-3">
                                            <button type="button" class="btn-detail"
                                                onclick="event.stopPropagation(); showDetail({{ $candidate->id }}, 'visi')">
                                                <i class="bi bi-lightbulb"></i> Visi
                                            </button>
                                            <button type="button" class="btn-detail"
                                                onclick="event.stopPropagation(); showDetail({{ $candidate->id }}, 'misi')">
                                                <i class="bi bi-bullseye"></i> Misi
                                            </button>
                                        </div>

                                        <button type="button" class="btn-vote"
                                            onclick="selectCandidate({{ $candidate->id }})">
                                            <i class="bi bi-circle vote-icon-{{ $candidate->id }}"></i>
                                            <span class="vote-text-{{ $candidate->id }}">Pilih Kandidat</span>
                                        </button>
                                    </div>

                                    <!-- Hidden data for modal -->
                                    <div class="d-none" id="data-{{ $candidate->id }}">
                                        <div class="name-full">{{ $candidate->name }}</div>
                                        <div class="visi-full">{{ $candidate->vision }}</div>
                                        <div class="misi-full">{{ $candidate->mission }}</div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body text-center py-5">
                                        <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                                        <p class="text-muted mt-3">Belum ada kandidat tersedia</p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if ($candidates->count() > 0)
                    <div class="submit-section">
                        <button type="button" id="submitBtn" class="submit-btn" onclick="confirmVote()" disabled>
                            <i class="bi bi-send-fill me-2"></i>
                            Kirim Suara Saya
                        </button>
                        <p class="submit-info">
                            <i class="bi bi-shield-check"></i>
                            <span>Suara Anda akan tersimpan dengan aman dan rahasia</span>
                        </p>
                    </div>
                @endif
            </form>
        @endif
    </div>

    <!-- Modal Detail Visi -->
    <div class="modal fade" id="visiModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-gradient-blue border-0 pb-4">
                    <div class="d-flex align-items-center gap-3 w-100">
                        <div class="lottie-icon-wrapper">
                            <dotlottie-wc src="https://assets9.lottiefiles.com/packages/lf20_qp1q7mct.json"
                                background="transparent" speed="1" loop autoplay>
                            </dotlottie-wc>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="modal-title text-white mb-1 fw-bold">Visi Kandidat</h5>
                            <p class="text-white-50 mb-0 small" id="visiCandidateName"></p>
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

    <!-- Modal Detail Misi -->
    <div class="modal fade" id="misiModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-gradient-green border-0 pb-4">
                    <div class="d-flex align-items-center gap-3 w-100">
                        <div class="lottie-icon-wrapper">
                            <dotlottie-wc src="https://assets2.lottiefiles.com/packages/lf20_V9t630.json"
                                background="transparent" speed="1" loop autoplay>
                            </dotlottie-wc>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="modal-title text-white mb-1 fw-bold">Misi Kandidat</h5>
                            <p class="text-white-50 mb-0 small" id="misiCandidateName"></p>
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
    <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.8.11/dist/dotlottie-wc.js" type="module"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let selectedCandidateId = null;

        function selectCandidate(candidateId) {
            if (selectedCandidateId) {
                const prevCard = document.getElementById('card-' + selectedCandidateId);
                if (prevCard) {
                    prevCard.classList.remove('selected');
                    const prevIcon = document.querySelector('.vote-icon-' + selectedCandidateId);
                    const prevText = document.querySelector('.vote-text-' + selectedCandidateId);
                    if (prevIcon) prevIcon.className = 'bi bi-circle vote-icon-' + selectedCandidateId;
                    if (prevText) prevText.textContent = 'Pilih Kandidat';
                }
            }

            const card = document.getElementById('card-' + candidateId);
            card.classList.add('selected');

            const icon = document.querySelector('.vote-icon-' + candidateId);
            const text = document.querySelector('.vote-text-' + candidateId);
            if (icon) icon.className = 'bi bi-check-circle-fill vote-icon-' + candidateId;
            if (text) text.textContent = 'Terpilih';

            selectedCandidateId = candidateId;
            document.getElementById('selectedCandidateId').value = candidateId;
            document.getElementById('submitBtn').disabled = false;

            setTimeout(() => {
                document.querySelector('.submit-section').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }, 300);
        }

        function showDetail(candidateId, type) {
            const dataDiv = document.getElementById('data-' + candidateId);
            const name = dataDiv.querySelector('.name-full').textContent;

            if (type === 'visi') {
                const content = dataDiv.querySelector('.visi-full').textContent;
                document.getElementById('visiCandidateName').textContent = name;
                document.getElementById('visiContent').textContent = content;
                new bootstrap.Modal(document.getElementById('visiModal')).show();
            } else {
                const content = dataDiv.querySelector('.misi-full').textContent;
                document.getElementById('misiCandidateName').textContent = name;
                document.getElementById('misiContent').textContent = content;
                new bootstrap.Modal(document.getElementById('misiModal')).show();
            }
        }

        function confirmVote() {
            if (!selectedCandidateId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Kandidat',
                    text: 'Silakan pilih kandidat terlebih dahulu!',
                    confirmButtonColor: '#3b82f6'
                });
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Pilihan',
                text: 'Apakah Anda yakin dengan pilihan ini? Pilihan tidak dapat diubah.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Kirim!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Mengirim...',
                        html: 'Mohon tunggu',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    document.getElementById('votingForm').submit();
                }
            });
        }

        @if ($hasVoted && $votingSetting->announcement_date && !$votingSetting->canViewResults())
            const announcementDate = new Date('{{ $votingSetting->announcement_date }}').getTime();

            setInterval(function() {
                const now = new Date().getTime();
                const distance = announcementDate - now;

                if (distance < 0) {
                    document.getElementById('countdown').textContent = 'Hasil sudah diumumkan!';
                    setTimeout(() => window.location.reload(), 2000);
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                let text = '';
                if (days > 0) text = days + ' hari ' + hours + ' jam';
                else if (hours > 0) text = hours + ' jam ' + minutes + ' menit';
                else text = minutes + ' menit ' + seconds + ' detik';

                document.getElementById('countdown').textContent = text + ' lagi';
            }, 1000);
        @endif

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
                confirmButtonColor: '#ef4444'
            });
        @endif
    </script>
@endsection
