<x-default-layout>

    @section('title')
        Rekapitulasi & Laporan Pengaduan Sarpras
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('reports.index') }}
    @endsection

    <!--begin::Filter Card-->
    <div class="card card-flush mb-6">
        <div class="card-header pt-6">
            <div class="card-title">
                <h3 class="fw-bold text-dark">Filter Periode & Parameter Laporan</h3>
            </div>
        </div>
        <div class="card-body pt-0">
            <form action="{{ route('reports.index') }}" method="GET" class="row g-4 align-items-end">
                <div class="col-md-3 col-sm-6">
                    <label class="fs-7 fw-bold text-gray-700 mb-2">Tanggal Awal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-solid" />
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="fs-7 fw-bold text-gray-700 mb-2">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-solid" />
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="fs-7 fw-bold text-gray-700 mb-2">Status</label>
                    <select name="status" class="form-select form-select-solid">
                        <option value="">Semua Status</option>
                        <option value="Menunggu Verifikasi" {{ $status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="Sedang Ditangani" {{ $status == 'Sedang Ditangani' ? 'selected' : '' }}>Sedang Ditangani</option>
                        <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="fs-7 fw-bold text-gray-700 mb-2">Prioritas</label>
                    <select name="priority" class="form-select form-select-solid">
                        <option value="">Semua Prioritas</option>
                        <option value="Rendah" {{ $priority == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="Sedang" {{ $priority == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="Mendesak" {{ $priority == 'Mendesak' ? 'selected' : '' }}>Mendesak</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        {!! getIcon('filter', 'fs-3') !!} Filter
                    </button>
                    <a href="{{ route('reports.index') }}" class="btn btn-light-danger">Reset</a>
                </div>
            </form>
        </div>
    </div>
    <!--end::Filter Card-->

    <!--begin::Stats Row-->
    <div class="row g-5 g-xl-8 mb-6">
        <div class="col-xl col-sm-6">
            <div class="card bg-light-primary text-primary card-flush h-100">
                <div class="card-body py-5 text-center">
                    <span class="fs-2hx fw-bold d-block">{{ $stats['total'] }}</span>
                    <span class="fs-7 fw-bold text-uppercase">Total Pengaduan</span>
                </div>
            </div>
        </div>
        <div class="col-xl col-sm-6">
            <div class="card bg-light-warning text-warning card-flush h-100">
                <div class="card-body py-5 text-center">
                    <span class="fs-2hx fw-bold d-block">{{ $stats['pending'] }}</span>
                    <span class="fs-7 fw-bold text-uppercase">Menunggu Verifikasi</span>
                </div>
            </div>
        </div>
        <div class="col-xl col-sm-6">
            <div class="card bg-light-info text-info card-flush h-100">
                <div class="card-body py-5 text-center">
                    <span class="fs-2hx fw-bold d-block">{{ $stats['processing'] }}</span>
                    <span class="fs-7 fw-bold text-uppercase">Sedang Ditangani</span>
                </div>
            </div>
        </div>
        <div class="col-xl col-sm-6">
            <div class="card bg-light-success text-success card-flush h-100">
                <div class="card-body py-5 text-center">
                    <span class="fs-2hx fw-bold d-block">{{ $stats['completed'] }}</span>
                    <span class="fs-7 fw-bold text-uppercase">Selesai Diperbaiki</span>
                </div>
            </div>
        </div>
        <div class="col-xl col-sm-6">
            <div class="card bg-light-danger text-danger card-flush h-100">
                <div class="card-body py-5 text-center">
                    <span class="fs-2hx fw-bold d-block">{{ $stats['rejected'] }}</span>
                    <span class="fs-7 fw-bold text-uppercase">Tiket Ditolak</span>
                </div>
            </div>
        </div>
    </div>
    <!--end::Stats Row-->

    <!--begin::Recap Section-->
    <div class="row g-5 g-xl-8 mb-6">
        <div class="col-xl-6">
            <div class="card card-flush h-100">
                <div class="card-header pt-5">
                    <h3 class="card-title fw-bold text-dark">Rekapitulasi Berdasarkan Fasilitas</h3>
                </div>
                <div class="card-body pt-2">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-7 gy-3">
                            <thead>
                                <tr class="text-muted fw-bold text-uppercase">
                                    <th>Nama Fasilitas</th>
                                    <th class="text-end">Jumlah Pengaduan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recapFacility as $facName => $count)
                                    <tr>
                                        <td class="text-gray-800 fw-bold">{{ $facName }}</td>
                                        <td class="text-end">
                                            <span class="badge badge-light-primary fw-bold">{{ $count }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Belum ada data periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card card-flush h-100">
                <div class="card-header pt-5">
                    <h3 class="card-title fw-bold text-dark">Rekapitulasi Berdasarkan Prioritas</h3>
                </div>
                <div class="card-body pt-2">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-7 gy-3">
                            <thead>
                                <tr class="text-muted fw-bold text-uppercase">
                                    <th>Tingkat Prioritas</th>
                                    <th class="text-end">Jumlah Pengaduan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-danger fw-bold">Mendesak</td>
                                    <td class="text-end">
                                        <span class="badge badge-light-danger fw-bold">{{ $recapPriority['Mendesak'] ?? 0 }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-warning fw-bold">Sedang</td>
                                    <td class="text-end">
                                        <span class="badge badge-light-warning fw-bold">{{ $recapPriority['Sedang'] ?? 0 }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-info fw-bold">Rendah</td>
                                    <td class="text-end">
                                        <span class="badge badge-light-info fw-bold">{{ $recapPriority['Rendah'] ?? 0 }}</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Recap Section-->

    <!--begin::Table Detail Laporan-->
    <div class="card card-flush">
        <div class="card-header align-items-center py-5">
            <div class="card-title">
                <h3 class="fw-bold text-dark">Detail Data Pengaduan Periode Terpilih</h3>
            </div>
            <div class="card-toolbar gap-3">
                <a href="{{ route('reports.export.excel', request()->query()) }}" class="btn btn-sm btn-light-success">
                    {!! getIcon('file-sheet', 'fs-3') !!} Export Excel (.xlsx)
                </a>
                <a href="{{ route('reports.print', request()->query()) }}" target="_blank" class="btn btn-sm btn-light-primary">
                    {!! getIcon('printer', 'fs-3') !!} Cetak / Simpan PDF
                </a>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5">
                    <thead>
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                            <th>No</th>
                            <th>Nomor Tiket</th>
                            <th>Pelapor</th>
                            <th>Lokasi & Fasilitas</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Teknisi</th>
                            <th>Waktu Lapor</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 fw-semibold">
                        @forelse($tickets as $index => $t)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('tickets.show', $t) }}" class="text-gray-800 text-hover-primary fw-bold">
                                        {{ $t->ticket_number }}
                                    </a>
                                </td>
                                <td>{{ $t->user?->name }}</td>
                                <td>{{ $t->building?->name }} - {{ $t->room?->name }} ({{ $t->facilityType?->name }})</td>
                                <td><span class="badge {{ $t->priority_badge_class }}">{{ $t->priority }}</span></td>
                                <td><span class="badge {{ $t->status_badge_class }}">{{ $t->status }}</span></td>
                                <td>{{ $t->latestAssignment?->technician?->name ?? '-' }}</td>
                                <td>{{ $t->reported_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-10 text-muted">
                                    Tidak ada data pengaduan untuk kriteria periode dan filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!--end::Table Detail Laporan-->

</x-default-layout>

