<x-default-layout>

    @section('title')
        Dashboard SIPASRA
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('dashboard') }}
    @endsection

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center p-5 mb-5">
            <span class="svg-icon svg-icon-2hx svg-icon-success me-4">{!! getIcon('check-circle', 'fs-2hx text-success') !!}</span>
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-success">Sukses</h4>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- 1. MAHASISWA DASHBOARD --}}
    @if(auth()->user()->hasRole('Mahasiswa'))
        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
            <div class="col-md-4">
                <div class="card card-flush bg-primary text-white h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <span class="fs-4 fw-bold">Total Pengaduan Saya</span>
                            {!! getIcon('notepad', 'fs-2hx text-white') !!}
                        </div>
                        <div class="d-flex align-items-baseline">
                            <span class="fs-2hx fw-bold">{{ $myTotal ?? 0 }}</span>
                            <span class="ms-2 fs-6 opacity-75">tiket dibuat</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-flush bg-warning text-white h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <span class="fs-4 fw-bold">Sedang Diproses</span>
                            {!! getIcon('time', 'fs-2hx text-white') !!}
                        </div>
                        <div class="d-flex align-items-baseline">
                            <span class="fs-2hx fw-bold">{{ $myProcessing ?? 0 }}</span>
                            <span class="ms-2 fs-6 opacity-75">dalam pengerjaan</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-flush bg-success text-white h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <span class="fs-4 fw-bold">Pengaduan Selesai</span>
                            {!! getIcon('verify', 'fs-2hx text-white') !!}
                        </div>
                        <div class="d-flex align-items-baseline">
                            <span class="fs-2hx fw-bold">{{ $myCompleted ?? 0 }}</span>
                            <span class="ms-2 fs-6 opacity-75">telah selesai diperbaiki</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-flush mb-5 mb-xl-10">
            <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                <div class="card-title">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 mb-1">Pengaduan Terakhir Saya</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">Daftar pengaduan sarpras yang telah Anda laporkan</span>
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route('tickets.create') }}" class="btn btn-sm btn-primary">
                        {!! getIcon('plus', 'fs-3') !!} Buat Pengaduan Baru
                    </a>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-5">
                        <thead>
                            <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                <th>Nomor Tiket</th>
                                <th>Lokasi / Ruangan</th>
                                <th>Fasilitas</th>
                                <th>Prioritas</th>
                                <th>Status</th>
                                <th>Waktu Lapor</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 fw-semibold">
                            @forelse($recentTickets ?? [] as $t)
                                <tr>
                                    <td>
                                        <a href="{{ route('tickets.show', $t) }}" class="text-gray-800 text-hover-primary fw-bold">
                                            {{ $t->ticket_number }}
                                        </a>
                                    </td>
                                    <td>{{ $t->building?->name }} - {{ $t->room?->name }}</td>
                                    <td>{{ $t->facilityType?->name }}</td>
                                    <td><span class="badge {{ $t->priority_badge_class }}">{{ $t->priority }}</span></td>
                                    <td><span class="badge {{ $t->status_badge_class }}">{{ $t->status }}</span></td>
                                    <td>{{ $t->reported_at?->format('d M Y H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('tickets.show', $t) }}" class="btn btn-sm btn-light btn-active-light-primary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-10 text-muted">
                                        Belum ada riwayat pengaduan. Silakan buat pengaduan baru jika menemukan kerusakan sarana/prasarana.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    {{-- 2. TEKNISI DASHBOARD --}}
    @elseif(auth()->user()->hasRole('Teknisi'))
        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
            <div class="col-md-4">
                <div class="card card-flush bg-primary text-white h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <span class="fs-4 fw-bold">Total Tugas Ditugaskan</span>
                            {!! getIcon('wrench', 'fs-2hx text-white') !!}
                        </div>
                        <div class="d-flex align-items-baseline">
                            <span class="fs-2hx fw-bold">{{ $assignedTotal ?? 0 }}</span>
                            <span class="ms-2 fs-6 opacity-75">tiket penugasan</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-flush bg-warning text-white h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <span class="fs-4 fw-bold">Sedang Dikerjakan</span>
                            {!! getIcon('time', 'fs-2hx text-white') !!}
                        </div>
                        <div class="d-flex align-items-baseline">
                            <span class="fs-2hx fw-bold">{{ $assignedProcessing ?? 0 }}</span>
                            <span class="ms-2 fs-6 opacity-75">perlu update log</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-flush bg-success text-white h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <span class="fs-4 fw-bold">Tugas Selesai</span>
                            {!! getIcon('verify', 'fs-2hx text-white') !!}
                        </div>
                        <div class="d-flex align-items-baseline">
                            <span class="fs-2hx fw-bold">{{ $assignedCompleted ?? 0 }}</span>
                            <span class="ms-2 fs-6 opacity-75">berhasil diperbaiki</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-flush mb-5 mb-xl-10">
            <div class="card-header align-items-center py-5">
                <div class="card-title">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 mb-1">Daftar Tugas Pengerjaan</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">Tiket pengaduan yang ditugaskan kepada Anda</span>
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-light-primary">
                        Lihat Seluruh Tugas
                    </a>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-5">
                        <thead>
                            <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                <th>Nomor Tiket</th>
                                <th>Pelapor</th>
                                <th>Lokasi / Ruangan</th>
                                <th>Fasilitas</th>
                                <th>Prioritas</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 fw-semibold">
                            @forelse($recentTickets ?? [] as $t)
                                <tr>
                                    <td>
                                        <a href="{{ route('tickets.show', $t) }}" class="text-gray-800 text-hover-primary fw-bold">
                                            {{ $t->ticket_number }}
                                        </a>
                                    </td>
                                    <td>{{ $t->user?->name }}</td>
                                    <td>{{ $t->building?->name }} - {{ $t->room?->name }}</td>
                                    <td>{{ $t->facilityType?->name }}</td>
                                    <td><span class="badge {{ $t->priority_badge_class }}">{{ $t->priority }}</span></td>
                                    <td><span class="badge {{ $t->status_badge_class }}">{{ $t->status }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('tickets.show', $t) }}" class="btn btn-sm btn-primary">
                                            Kerjakan / Isi Log
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-10 text-muted">
                                        Saat ini tidak ada penugasan tiket perbaikan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    {{-- 3. HELPDESK & MANAJEMEN DASHBOARD --}}
    @else
        <!--begin::Stat Cards Row-->
        <div class="row g-5 g-xl-8 mb-5 mb-xl-8">
            <div class="col-xl-3 col-sm-6">
                <div class="card bg-body hoverable card-xl-stretch mb-xl-8">
                    <div class="card-body">
                        <span class="svg-icon svg-icon-primary svg-icon-3x ms-n1">{!! getIcon('notepad', 'fs-2hx text-primary') !!}</span>
                        <div class="text-gray-900 fw-bold fs-2 mb-2 mt-5">{{ $totalTickets ?? 0 }}</div>
                        <div class="fw-semibold text-gray-500">Total Tiket Masuk</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card bg-body hoverable card-xl-stretch mb-xl-8">
                    <div class="card-body">
                        <span class="svg-icon svg-icon-warning svg-icon-3x ms-n1">{!! getIcon('shield-search', 'fs-2hx text-warning') !!}</span>
                        <div class="text-gray-900 fw-bold fs-2 mb-2 mt-5">{{ $pendingTickets ?? 0 }}</div>
                        <div class="fw-semibold text-gray-500">Menunggu Verifikasi</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card bg-body hoverable card-xl-stretch mb-xl-8">
                    <div class="card-body">
                        <span class="svg-icon svg-icon-info svg-icon-3x ms-n1">{!! getIcon('time', 'fs-2hx text-info') !!}</span>
                        <div class="text-gray-900 fw-bold fs-2 mb-2 mt-5">{{ $processingTickets ?? 0 }}</div>
                        <div class="fw-semibold text-gray-500">Sedang Ditangani</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card bg-body hoverable card-xl-stretch mb-xl-8">
                    <div class="card-body">
                        <span class="svg-icon svg-icon-success svg-icon-3x ms-n1">{!! getIcon('verify', 'fs-2hx text-success') !!}</span>
                        <div class="text-gray-900 fw-bold fs-2 mb-2 mt-5">{{ $completedTickets ?? 0 }}</div>
                        <div class="fw-semibold text-gray-500">Selesai Ditangani</div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Stat Cards Row-->

        <!--begin::Priority & Actions Row-->
        <div class="row g-5 g-xl-8 mb-5 mb-xl-8">
            <div class="col-xl-4">
                <div class="card card-flush h-100">
                    <div class="card-header pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-dark">Ringkasan Prioritas</span>
                            <span class="text-muted mt-1 fw-semibold fs-7">Status urgensi pengaduan</span>
                        </h3>
                    </div>
                    <div class="card-body pt-5">
                        <div class="d-flex align-items-center mb-6">
                            <span class="bullet bullet-vertical h-40px bg-danger me-5"></span>
                            <div class="flex-grow-1">
                                <span class="text-gray-800 fw-bold fs-6 d-block">Mendesak</span>
                                <span class="text-muted fw-semibold fs-7">Perlu penanganan segera</span>
                            </div>
                            <span class="badge badge-light-danger fs-8 fw-bold">{{ $urgentTickets ?? 0 }} Tiket</span>
                        </div>

                        <div class="d-flex align-items-center mb-6">
                            <span class="bullet bullet-vertical h-40px bg-warning me-5"></span>
                            <div class="flex-grow-1">
                                <span class="text-gray-800 fw-bold fs-6 d-block">Sedang</span>
                                <span class="text-muted fw-semibold fs-7">Penanganan standar</span>
                            </div>
                            <span class="badge badge-light-warning fs-8 fw-bold">{{ $mediumTickets ?? 0 }} Tiket</span>
                        </div>

                        <div class="d-flex align-items-center">
                            <span class="bullet bullet-vertical h-40px bg-info me-5"></span>
                            <div class="flex-grow-1">
                                <span class="text-gray-800 fw-bold fs-6 d-block">Rendah</span>
                                <span class="text-muted fw-semibold fs-7">Kerusakan ringan / terjadwal</span>
                            </div>
                            <span class="badge badge-light-info fs-8 fw-bold">{{ $lowTickets ?? 0 }} Tiket</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card card-flush h-100">
                    <div class="card-header pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-dark">Aktivitas Tiket Masuk Terbaru</span>
                            <span class="text-muted mt-1 fw-semibold fs-7">Pengaduan sarana dan prasarana terkini</span>
                        </h3>
                        <div class="card-toolbar">
                            <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-light-primary">Semua Tiket</a>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-4">
                                <thead>
                                    <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                        <th>Tiket</th>
                                        <th>Pelapor</th>
                                        <th>Lokasi</th>
                                        <th>Prioritas</th>
                                        <th>Status</th>
                                        <th>Teknisi</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600 fw-semibold">
                                    @forelse($recentTickets ?? [] as $t)
                                        <tr>
                                            <td>
                                                <a href="{{ route('tickets.show', $t) }}" class="text-gray-800 text-hover-primary fw-bold">
                                                    {{ $t->ticket_number }}
                                                </a>
                                            </td>
                                            <td>{{ $t->user?->name }}</td>
                                            <td>{{ $t->building?->name }} ({{ $t->room?->name }})</td>
                                            <td><span class="badge {{ $t->priority_badge_class }}">{{ $t->priority }}</span></td>
                                            <td><span class="badge {{ $t->status_badge_class }}">{{ $t->status }}</span></td>
                                            <td>{{ $t->latestAssignment?->technician?->name ?? '-' }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('tickets.show', $t) }}" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm">
                                                    {!! getIcon('arrow-right', 'fs-3') !!}
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-6 text-muted">Belum ada tiket pengaduan masuk.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Priority & Actions Row-->
    @endif

</x-default-layout>
