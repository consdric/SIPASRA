<x-default-layout>

    @section('title')
        Detail Tiket: {{ $ticket->ticket_number }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('tickets.show', $ticket) }}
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

    @if ($errors->any())
        <div class="alert alert-danger d-flex align-items-center p-5 mb-5">
            <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">{!! getIcon('information-5', 'fs-2 text-danger') !!}</span>
            <div class="d-flex flex-column">
                @foreach ($errors->all() as $error)
                    <span>{{ $error }}</span>
                @endforeach
            </div>
        </div>
    @endif

    <!--begin::Ticket Summary Header-->
    <div class="card card-flush mb-6">
        <div class="card-body pt-9 pb-6">
            <div class="d-flex flex-wrap flex-sm-nowrap">
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                        <div class="d-flex flex-column">
                            <div class="d-flex align-items-center mb-2">
                                <h1 class="text-gray-900 fs-2x fw-bold me-3 mb-0">{{ $ticket->ticket_number }}</h1>
                                <span class="badge {{ $ticket->status_badge_class }} me-2 fs-7">{{ $ticket->status }}</span>
                                <span class="badge {{ $ticket->priority_badge_class }} fs-7">Prioritas: {{ $ticket->priority }}</span>
                            </div>
                            <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                <span class="d-flex align-items-center text-gray-500 me-5 mb-2">
                                    {!! getIcon('profile-circle', 'fs-4 me-1') !!}
                                    Pelapor: <strong class="text-gray-800 ms-1">{{ $ticket->user?->name }}</strong>
                                </span>
                                <span class="d-flex align-items-center text-gray-500 me-5 mb-2">
                                    {!! getIcon('calendar', 'fs-4 me-1') !!}
                                    Dilaporkan: <span class="text-gray-800 ms-1">{{ $ticket->reported_at?->format('d F Y, H:i') }}</span>
                                </span>
                                <span class="d-flex align-items-center text-gray-500 mb-2">
                                    {!! getIcon('wrench', 'fs-4 me-1') !!}
                                    Teknisi: <strong class="text-primary ms-1">{{ $ticket->latestAssignment?->technician?->name ?? 'Belum Ditugaskan' }}</strong>
                                </span>
                            </div>
                        </div>

                        <!--begin::Action Buttons-->
                        <div class="d-flex my-4 gap-2 flex-wrap">
                            @can('ticket.verify')
                                <button type="button" class="btn btn-sm btn-light-warning" data-bs-toggle="modal" data-bs-target="#modal_verify">
                                    {!! getIcon('shield-tick', 'fs-3') !!} Verifikasi & Prioritas
                                </button>
                            @endcan

                            @can('ticket.assign')
                                <button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#modal_assign">
                                    {!! getIcon('user-tick', 'fs-3') !!} Tugaskan Teknisi
                                </button>
                            @endcan

                            @can('ticket.update-status', $ticket)
                                <button type="button" class="btn btn-sm btn-light-info" data-bs-toggle="modal" data-bs-target="#modal_status">
                                    {!! getIcon('status', 'fs-3') !!} Ubah Status
                                </button>
                            @endcan

                            @can('worklog.create')
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal_work_log">
                                    {!! getIcon('plus-square', 'fs-3') !!} Catat Log Pengerjaan
                                </button>
                            @endcan

                            @can('ticket.delete')
                                <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tiket ini?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light-danger">
                                        {!! getIcon('trash', 'fs-3') !!}
                                    </button>
                                </form>
                            @endcan
                        </div>
                        <!--end::Action Buttons-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Ticket Summary Header-->

    <!--begin::Detail Content Row-->
    <div class="row g-5 g-xl-10">
        <!--begin::Left Column (Informasi & Bukti)-->
        <div class="col-xl-8">
            <!--begin::Deskripsi & Fasilitas Card-->
            <div class="card card-flush mb-6">
                <div class="card-header">
                    <h3 class="card-title fw-bold text-dark">Informasi Kerusakan</h3>
                </div>
                <div class="card-body pt-0">
                    <div class="row mb-6">
                        <div class="col-sm-4 mb-3">
                            <span class="text-muted fs-7 fw-bold text-uppercase d-block">Gedung</span>
                            <span class="text-gray-800 fw-bold fs-6">{{ $ticket->building?->name }} ({{ $ticket->building?->code }})</span>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <span class="text-muted fs-7 fw-bold text-uppercase d-block">Ruangan & Lantai</span>
                            <span class="text-gray-800 fw-bold fs-6">{{ $ticket->room?->name }} ({{ $ticket->room?->floor ?? 'Lantai -' }})</span>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <span class="text-muted fs-7 fw-bold text-uppercase d-block">Jenis Fasilitas</span>
                            <span class="badge badge-light-primary fs-7 fw-bold">{{ $ticket->facilityType?->name }}</span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <span class="text-muted fs-7 fw-bold text-uppercase d-block mb-2">Deskripsi Kendala</span>
                        <div class="p-5 bg-light rounded text-gray-800 fs-6 lh-base">
                            {{ $ticket->description }}
                        </div>
                    </div>

                    @if($ticket->rejected_reason)
                        <div class="alert alert-danger d-flex align-items-center p-4 mb-6">
                            <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">{!! getIcon('cross-circle', 'fs-2 text-danger') !!}</span>
                            <div class="d-flex flex-column">
                                <h5 class="mb-1 text-danger">Tiket Ditolak</h5>
                                <span>Alasan: {{ $ticket->rejected_reason }}</span>
                            </div>
                        </div>
                    @endif

                    <!--begin::Attachments-->
                    <div>
                        <span class="text-muted fs-7 fw-bold text-uppercase d-block mb-3">Foto / Bukti Kerusakan Terlampir</span>
                        @if($ticket->attachments->isNotEmpty())
                            <div class="row g-4">
                                @foreach($ticket->attachments as $att)
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card card-bordered">
                                            <a href="{{ $att->url }}" target="_blank">
                                                <img src="{{ $att->url }}" class="card-img-top h-150px w-100 object-fit-cover" alt="{{ $att->file_name }}">
                                            </a>
                                            <div class="card-footer p-2 text-center">
                                                <span class="fs-8 text-gray-600 text-truncate d-block">{{ $att->file_name }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-muted fs-7 italic">Tidak ada foto bukti kerusakan yang dilampirkan.</div>
                        @endif
                    </div>
                    <!--end::Attachments-->
                </div>
            </div>
            <!--end::Deskripsi & Fasilitas Card-->

            <!--begin::Work Logs Card-->
            <div class="card card-flush mb-6">
                <div class="card-header">
                    <h3 class="card-title fw-bold text-dark">Log Pengerjaan Teknisi</h3>
                    @can('worklog.create')
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-light-success" data-bs-toggle="modal" data-bs-target="#modal_work_log">
                            {!! getIcon('plus', 'fs-3') !!} Tambah Log
                        </button>
                    </div>
                    @endcan
                </div>
                <div class="card-body pt-0">
                    @forelse($ticket->workLogs as $log)
                        <div class="border rounded p-5 mb-4 bg-light-subtle">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center">
                                    <span class="symbol symbol-35px me-3">
                                        <span class="symbol-label bg-light-primary text-primary fw-bold">
                                            {{ substr($log->technician?->name ?? 'T', 0, 1) }}
                                        </span>
                                    </span>
                                    <div>
                                        <span class="text-gray-900 fw-bold d-block">{{ $log->technician?->name }}</span>
                                        <span class="text-muted fs-8">{{ $log->created_at->format('d F Y, H:i') }}</span>
                                    </div>
                                </div>
                                <span class="badge badge-light-info">{{ $log->status ?? $ticket->status }}</span>
                            </div>

                            <div class="text-gray-800 fs-6 my-3">
                                {{ $log->notes }}
                            </div>

                            @if($log->attachments->isNotEmpty())
                                <div class="row g-3 mt-2">
                                    @foreach($log->attachments as $logAtt)
                                        <div class="col-sm-4 col-6">
                                            <div class="card card-bordered">
                                                <a href="{{ $logAtt->url }}" target="_blank">
                                                    <img src="{{ $logAtt->url }}" class="h-100px w-100 object-fit-cover rounded-top" alt="Foto Pengerjaan">
                                                </a>
                                                <div class="p-1 text-center bg-light">
                                                    <span class="badge badge-sm badge-light-{{ $logAtt->file_type === 'before' ? 'warning' : 'success' }} fs-9">
                                                        {{ $logAtt->file_type === 'before' ? 'Sebelum Perbaikan' : 'Sesudah Perbaikan' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-8 text-muted">
                            Belum ada catatan log pengerjaan dari teknisi untuk tiket ini.
                        </div>
                    @endforelse
                </div>
            </div>
            <!--end::Work Logs Card-->
        </div>
        <!--end::Left Column-->

        <!--begin::Right Column (Timeline & Info Teknisi)-->
        <div class="col-xl-4">
            <!--begin::Technician Card-->
            <div class="card card-flush mb-6">
                <div class="card-header">
                    <h3 class="card-title fw-bold text-dark">Penugasan Teknisi</h3>
                </div>
                <div class="card-body pt-0">
                    @if($ticket->latestAssignment)
                        <div class="d-flex align-items-center mb-4">
                            <div class="symbol symbol-45px me-3">
                                <span class="symbol-label bg-light-primary text-primary fw-bold fs-4">
                                    {{ substr($ticket->latestAssignment->technician?->name ?? 'T', 0, 1) }}
                                </span>
                            </div>
                            <div class="d-flex flex-column">
                                <span class="text-gray-900 fw-bold fs-6">{{ $ticket->latestAssignment->technician?->name }}</span>
                                <span class="text-muted fs-7">{{ $ticket->latestAssignment->technician?->email }}</span>
                            </div>
                        </div>
                        <div class="text-gray-600 fs-7 mb-2">
                            Ditugaskan oleh: <strong>{{ $ticket->latestAssignment->assigner?->name ?? 'Sistem' }}</strong>
                        </div>
                        <div class="text-gray-600 fs-7 mb-2">
                            Waktu: {{ $ticket->latestAssignment->assigned_at?->format('d/m/Y H:i') }}
                        </div>
                        @if($ticket->latestAssignment->notes)
                            <div class="bg-light p-3 rounded text-gray-700 fs-7 mt-2">
                                <em>"{{ $ticket->latestAssignment->notes }}"</em>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5 text-muted">
                            Tiket ini belum ditugaskan kepada teknisi.
                            @can('ticket.assign')
                                <div class="mt-3">
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal_assign">
                                        Pilih Teknisi
                                    </button>
                                </div>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
            <!--end::Technician Card-->

            <!--begin::Timeline History Card-->
            <div class="card card-flush">
                <div class="card-header">
                    <h3 class="card-title fw-bold text-dark">Riwayat Status Tiket</h3>
                </div>
                <div class="card-body pt-0">
                    <div class="timeline-label">
                        @forelse($ticket->statusHistories as $history)
                            <div class="timeline-item">
                                <div class="timeline-label fw-bold text-gray-800 fs-8 w-60px">
                                    {{ $history->created_at->format('H:i') }}<br>
                                    <span class="fs-9 text-muted">{{ $history->created_at->format('d/m/y') }}</span>
                                </div>
                                <div class="timeline-badge">
                                    <i class="fa fa-genderless text-primary fs-1"></i>
                                </div>
                                <div class="timeline-content d-flex flex-column ps-3 mb-4">
                                    <span class="fw-bold text-gray-800 fs-7">
                                        Status: <span class="badge badge-light-primary">{{ $history->new_status }}</span>
                                    </span>
                                    <span class="text-gray-600 fs-7 mt-1">{{ $history->notes }}</span>
                                    @if($history->user)
                                        <span class="text-muted fs-8">Oleh: {{ $history->user->name }}</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-muted fs-7">Belum ada riwayat aktivitas.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <!--end::Timeline History Card-->
        </div>
        <!--end::Right Column-->
    </div>
    <!--end::Detail Content Row-->

    <!--begin::MODAL VERIFIKASI-->
    @can('ticket.verify')
    <div class="modal fade" id="modal_verify" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">
                <form action="{{ route('tickets.verify', $ticket) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="fw-bold">Verifikasi Tiket & Tentukan Prioritas</h2>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal">
                            {!! getIcon('cross', 'fs-1') !!}
                        </div>
                    </div>
                    <div class="modal-body py-5 px-lg-8">
                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Tingkat Prioritas</label>
                            <select name="priority" class="form-select form-select-solid" required>
                                <option value="Rendah" {{ $ticket->priority == 'Rendah' ? 'selected' : '' }}>Rendah</option>
                                <option value="Sedang" {{ $ticket->priority == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="Mendesak" {{ $ticket->priority == 'Mendesak' ? 'selected' : '' }}>Mendesak</option>
                            </select>
                        </div>
                        <div class="fv-row mb-4">
                            <label class="fs-6 fw-semibold mb-2">Catatan Verifikasi</label>
                            <textarea name="notes" rows="3" class="form-control form-control-solid" placeholder="Tambahkan catatan verifikasi jika diperlukan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Verifikasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <!--end::MODAL VERIFIKASI-->

    <!--begin::MODAL TUGASKAN TEKNISI-->
    @can('ticket.assign')
    <div class="modal fade" id="modal_assign" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">
                <form action="{{ route('tickets.assign', $ticket) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="fw-bold">Tugaskan Teknisi</h2>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal">
                            {!! getIcon('cross', 'fs-1') !!}
                        </div>
                    </div>
                    <div class="modal-body py-5 px-lg-8">
                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Pilih Teknisi</label>
                            <select name="technician_id" class="form-select form-select-solid" required>
                                <option value="">Pilih Teknisi Tersedia...</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ $ticket->latestAssignment?->technician_id == $tech->id ? 'selected' : '' }}>
                                        {{ $tech->name }} ({{ $tech->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="fv-row mb-4">
                            <label class="fs-6 fw-semibold mb-2">Instruksi / Catatan Penugasan</label>
                            <textarea name="notes" rows="3" class="form-control form-control-solid" placeholder="Contoh: Bawa peralatan penggantian lampu kabel..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Tugaskan Teknisi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <!--end::MODAL TUGASKAN TEKNISI-->

    <!--begin::MODAL UBAH STATUS-->
    @can('ticket.update-status', $ticket)
    <div class="modal fade" id="modal_status" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">
                <form action="{{ route('tickets.update-status', $ticket) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="fw-bold">Perbarui Status Tiket</h2>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal">
                            {!! getIcon('cross', 'fs-1') !!}
                        </div>
                    </div>
                    <div class="modal-body py-5 px-lg-8">
                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Pilih Status Baru</label>
                            <select name="status" id="select_ticket_status" class="form-select form-select-solid" required>
                                <option value="Menunggu Verifikasi" {{ $ticket->status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                <option value="Sedang Ditangani" {{ $ticket->status == 'Sedang Ditangani' ? 'selected' : '' }}>Sedang Ditangani</option>
                                <option value="Selesai" {{ $ticket->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="Ditolak" {{ $ticket->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="fv-row mb-6" id="field_rejected_reason" style="display: {{ $ticket->status == 'Ditolak' ? 'block' : 'none' }};">
                            <label class="required fs-6 fw-semibold mb-2 text-danger">Alasan Penolakan</label>
                            <textarea name="rejected_reason" rows="2" class="form-control form-control-solid" placeholder="Tuliskan alasan penolakan tiket pengaduan ini...">{{ $ticket->rejected_reason }}</textarea>
                        </div>
                        <div class="fv-row mb-4">
                            <label class="fs-6 fw-semibold mb-2">Catatan Perubahan Status</label>
                            <textarea name="notes" rows="3" class="form-control form-control-solid" placeholder="Keterangan tambahan untuk riwayat tiket..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('select_ticket_status')?.addEventListener('change', function() {
            var reasonField = document.getElementById('field_rejected_reason');
            if (this.value === 'Ditolak') {
                reasonField.style.display = 'block';
            } else {
                reasonField.style.display = 'none';
            }
        });
    </script>
    @endpush
    @endcan
    <!--end::MODAL UBAH STATUS-->

    <!--begin::MODAL LOG PENGERJAAN TEKNISI-->
    @can('worklog.create')
    <div class="modal fade" id="modal_work_log" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-600px">
            <div class="modal-content">
                <form action="{{ route('tickets.work-logs.store', $ticket) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h2 class="fw-bold">Catat Log Pengerjaan Teknisi</h2>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal">
                            {!! getIcon('cross', 'fs-1') !!}
                        </div>
                    </div>
                    <div class="modal-body py-5 px-lg-8">
                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Catatan Pengerjaan / Tindakan Perbaikan</label>
                            <textarea name="notes" rows="4" class="form-control form-control-solid" placeholder="Jelaskan tindakan perbaikan yang telah dilakukan, suku cadang yang diganti, dsb..." required></textarea>
                        </div>
                        <div class="fv-row mb-6">
                            <label class="fs-6 fw-semibold mb-2">Pembaruan Status Tiket</label>
                            <select name="status" class="form-select form-select-solid">
                                <option value="Sedang Ditangani" {{ $ticket->status == 'Sedang Ditangani' ? 'selected' : '' }}>Masih Dalam Pengerjaan</option>
                                <option value="Selesai" {{ $ticket->status == 'Selesai' ? 'selected' : '' }}>Pengerjaan Selesai</option>
                            </select>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6 fv-row">
                                <label class="fs-7 fw-semibold mb-2">Foto Sebelum Perbaikan (Opsional)</label>
                                <input type="file" name="before_photos[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control form-control-solid form-control-sm" />
                            </div>
                            <div class="col-md-6 fv-row">
                                <label class="fs-7 fw-semibold mb-2">Foto Sesudah Perbaikan (Opsional)</label>
                                <input type="file" name="after_photos[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control form-control-solid form-control-sm" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Log Pengerjaan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
    <!--end::MODAL LOG PENGERJAAN TEKNISI-->

</x-default-layout>

