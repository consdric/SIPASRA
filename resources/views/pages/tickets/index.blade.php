<x-default-layout>

    @section('title')
        Daftar Pengaduan Sarana dan Prasarana
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('tickets.index') }}
    @endsection

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center p-5 mb-5">
            <span class="svg-icon svg-icon-2hx svg-icon-success me-4">{!! getIcon('check-circle', 'fs-2 text-success') !!}</span>
            <div class="d-flex flex-column">
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger d-flex align-items-center p-5 mb-5">
            <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">{!! getIcon('information-5', 'fs-2 text-danger') !!}</span>
            <div class="d-flex flex-column">
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <div class="card card-flush">
        <!--begin::Card header-->
        <div class="card-header align-items-center py-5 gap-2 gap-md-5">
            <!--begin::Card title-->
            <div class="card-title">
                <!--begin::Search-->
                <form action="{{ route('tickets.index') }}" method="GET" class="d-flex align-items-center position-relative my-1">
                    <span class="position-absolute ms-4">{!! getIcon('magnifier', 'fs-3') !!}</span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-solid w-250px ps-12" placeholder="Cari nomor / deskripsi..." />
                </form>
                <!--end::Search-->
            </div>
            <!--end::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                <form action="{{ route('tickets.index') }}" method="GET" class="d-flex align-items-center gap-3 flex-wrap">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    <select name="status" class="form-select form-select-solid w-150px" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="Menunggu Verifikasi" {{ request('status') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="Sedang Ditangani" {{ request('status') == 'Sedang Ditangani' ? 'selected' : '' }}>Sedang Ditangani</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>

                    <select name="priority" class="form-select form-select-solid w-150px" onchange="this.form.submit()">
                        <option value="">Semua Prioritas</option>
                        <option value="Rendah" {{ request('priority') == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="Sedang" {{ request('priority') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="Mendesak" {{ request('priority') == 'Mendesak' ? 'selected' : '' }}>Mendesak</option>
                    </select>

                    @if(request('status') || request('priority') || request('search'))
                        <a href="{{ route('tickets.index') }}" class="btn btn-light-danger btn-sm">Reset</a>
                    @endif
                </form>

                @can('ticket.create')
                <a href="{{ route('tickets.create') }}" class="btn btn-primary">
                    {!! getIcon('plus', 'fs-2') !!} Buat Pengaduan
                </a>
                @endcan
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->

        <!--begin::Card body-->
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5">
                    <thead>
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                            <th>Nomor Tiket</th>
                            <th>Pelapor</th>
                            <th>Lokasi & Fasilitas</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Teknisi</th>
                            <th>Tanggal Lapor</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 fw-semibold">
                        @forelse($tickets as $ticket)
                            <tr>
                                <td>
                                    <a href="{{ route('tickets.show', $ticket) }}" class="text-gray-800 text-hover-primary fw-bold">
                                        {{ $ticket->ticket_number }}
                                    </a>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-gray-800 fw-bold">{{ $ticket->user?->name }}</span>
                                        <span class="text-muted fs-7">{{ $ticket->user?->email }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-gray-800">{{ $ticket->building?->name }} - {{ $ticket->room?->name }}</span>
                                        <span class="text-muted fs-7">{{ $ticket->facilityType?->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $ticket->priority_badge_class }}">{{ $ticket->priority }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $ticket->status_badge_class }}">{{ $ticket->status }}</span>
                                </td>
                                <td>
                                    {{ $ticket->latestAssignment?->technician?->name ?? '-' }}
                                </td>
                                <td>
                                    {{ $ticket->reported_at?->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-light btn-active-light-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-10 text-muted">
                                    Tidak ada tiket pengaduan yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-4">
                {{ $tickets->links() }}
            </div>
        </div>
        <!--end::Card body-->
    </div>

</x-default-layout>

