<x-default-layout>

    @section('title')
        Data Master Jenis Fasilitas
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('master.facility-types.index') }}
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
        <div class="card-header align-items-center py-5">
            <div class="card-title">
                <form action="{{ route('master.facility-types.index') }}" method="GET" class="d-flex align-items-center position-relative my-1">
                    <span class="position-absolute ms-4">{!! getIcon('magnifier', 'fs-3') !!}</span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-solid w-250px ps-12" placeholder="Cari fasilitas..." />
                </form>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_add_facility">
                    {!! getIcon('plus', 'fs-2') !!} Tambah Fasilitas
                </button>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5">
                    <thead>
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                            <th>Kode Fasilitas</th>
                            <th>Nama Fasilitas</th>
                            <th>Deskripsi</th>
                            <th>Total Pengaduan Terkait</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 fw-semibold">
                        @forelse($facilityTypes as $f)
                            <tr>
                                <td><span class="badge badge-light-primary fw-bold">{{ $f->code }}</span></td>
                                <td class="text-gray-900 fw-bold">{{ $f->name }}</td>
                                <td>{{ $f->description ?? '-' }}</td>
                                <td><span class="badge badge-light-info">{{ $f->tickets_count }} Pengaduan</span></td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-light btn-active-light-primary me-2" data-bs-toggle="modal" data-bs-target="#modal_edit_fac_{{ $f->id }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('master.facility-types.destroy', $f) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jenis fasilitas ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light-danger">
                                            Hapus
                                        </button>
                                    </form>

                                    <!--begin::Modal Edit Facility-->
                                    <div class="modal fade" id="modal_edit_fac_{{ $f->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered mw-500px">
                                            <div class="modal-content text-start">
                                                <form action="{{ route('master.facility-types.update', $f) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h2 class="fw-bold">Edit Jenis Fasilitas</h2>
                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal">
                                                            {!! getIcon('cross', 'fs-1') !!}
                                                        </div>
                                                    </div>
                                                    <div class="modal-body py-5 px-lg-8">
                                                        <div class="fv-row mb-6">
                                                            <label class="required fs-6 fw-semibold mb-2">Kode Fasilitas</label>
                                                            <input type="text" name="code" value="{{ $f->code }}" class="form-control form-control-solid" required />
                                                        </div>
                                                        <div class="fv-row mb-6">
                                                            <label class="required fs-6 fw-semibold mb-2">Nama Fasilitas</label>
                                                            <input type="text" name="name" value="{{ $f->name }}" class="form-control form-control-solid" required />
                                                        </div>
                                                        <div class="fv-row mb-4">
                                                            <label class="fs-6 fw-semibold mb-2">Deskripsi</label>
                                                            <textarea name="description" rows="3" class="form-control form-control-solid">{{ $f->description }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end::Modal Edit Facility-->
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-muted">Belum ada data fasilitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-4">
                {{ $facilityTypes->links() }}
            </div>
        </div>
    </div>

    <!--begin::Modal Add Facility-->
    <div class="modal fade" id="modal_add_facility" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">
                <form action="{{ route('master.facility-types.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="fw-bold">Tambah Jenis Fasilitas Baru</h2>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal">
                            {!! getIcon('cross', 'fs-1') !!}
                        </div>
                    </div>
                    <div class="modal-body py-5 px-lg-8">
                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Kode Fasilitas</label>
                            <input type="text" name="code" placeholder="Contoh: FAC-AC" class="form-control form-control-solid" required />
                        </div>
                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Nama Fasilitas</label>
                            <input type="text" name="name" placeholder="Contoh: AC / Pendingin Ruangan" class="form-control form-control-solid" required />
                        </div>
                        <div class="fv-row mb-4">
                            <label class="fs-6 fw-semibold mb-2">Deskripsi</label>
                            <textarea name="description" rows="3" class="form-control form-control-solid" placeholder="Keterangan fasilitas..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Fasilitas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--end::Modal Add Facility-->

</x-default-layout>

