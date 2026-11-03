<x-default-layout>

    @section('title')
        Data Master Ruangan
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('master.rooms.index') }}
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
                <form action="{{ route('master.rooms.index') }}" method="GET" class="d-flex align-items-center gap-3">
                    <div class="position-relative my-1">
                        <span class="position-absolute ms-4">{!! getIcon('magnifier', 'fs-3') !!}</span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-solid w-200px ps-12" placeholder="Cari nama / kode..." />
                    </div>
                    <select name="building_id" class="form-select form-select-solid w-200px" onchange="this.form.submit()">
                        <option value="">Semua Gedung</option>
                        @foreach($buildings as $b)
                            <option value="{{ $b->id }}" {{ request('building_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_add_room">
                    {!! getIcon('plus', 'fs-2') !!} Tambah Ruangan
                </button>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5">
                    <thead>
                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                            <th>Kode Ruangan</th>
                            <th>Nama Ruangan</th>
                            <th>Gedung</th>
                            <th>Lantai</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 fw-semibold">
                        @forelse($rooms as $r)
                            <tr>
                                <td><span class="badge badge-light-primary fw-bold">{{ $r->code }}</span></td>
                                <td class="text-gray-900 fw-bold">{{ $r->name }}</td>
                                <td>{{ $r->building?->name }}</td>
                                <td>{{ $r->floor ?? '-' }}</td>
                                <td>{{ $r->description ?? '-' }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-light btn-active-light-primary me-2" data-bs-toggle="modal" data-bs-target="#modal_edit_room_{{ $r->id }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('master.rooms.destroy', $r) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ruangan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light-danger">
                                            Hapus
                                        </button>
                                    </form>

                                    <!--begin::Modal Edit Room-->
                                    <div class="modal fade" id="modal_edit_room_{{ $r->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered mw-500px">
                                            <div class="modal-content text-start">
                                                <form action="{{ route('master.rooms.update', $r) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h2 class="fw-bold">Edit Ruangan</h2>
                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal">
                                                            {!! getIcon('cross', 'fs-1') !!}
                                                        </div>
                                                    </div>
                                                    <div class="modal-body py-5 px-lg-8">
                                                        <div class="fv-row mb-6">
                                                            <label class="required fs-6 fw-semibold mb-2">Gedung</label>
                                                            <select name="building_id" class="form-select form-select-solid" required>
                                                                @foreach($buildings as $b)
                                                                    <option value="{{ $b->id }}" {{ $r->building_id == $b->id ? 'selected' : '' }}>
                                                                        {{ $b->name }} ({{ $b->code }})
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="fv-row mb-6">
                                                            <label class="required fs-6 fw-semibold mb-2">Kode Ruangan</label>
                                                            <input type="text" name="code" value="{{ $r->code }}" class="form-control form-control-solid" required />
                                                        </div>
                                                        <div class="fv-row mb-6">
                                                            <label class="required fs-6 fw-semibold mb-2">Nama Ruangan</label>
                                                            <input type="text" name="name" value="{{ $r->name }}" class="form-control form-control-solid" required />
                                                        </div>
                                                        <div class="fv-row mb-6">
                                                            <label class="fs-6 fw-semibold mb-2">Lantai</label>
                                                            <input type="text" name="floor" value="{{ $r->floor }}" class="form-control form-control-solid" />
                                                        </div>
                                                        <div class="fv-row mb-4">
                                                            <label class="fs-6 fw-semibold mb-2">Deskripsi</label>
                                                            <textarea name="description" rows="3" class="form-control form-control-solid">{{ $r->description }}</textarea>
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
                                    <!--end::Modal Edit Room-->
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-muted">Belum ada data ruangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-4">
                {{ $rooms->links() }}
            </div>
        </div>
    </div>

    <!--begin::Modal Add Room-->
    <div class="modal fade" id="modal_add_room" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-500px">
            <div class="modal-content">
                <form action="{{ route('master.rooms.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h2 class="fw-bold">Tambah Ruangan Baru</h2>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal">
                            {!! getIcon('cross', 'fs-1') !!}
                        </div>
                    </div>
                    <div class="modal-body py-5 px-lg-8">
                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Gedung</label>
                            <select name="building_id" class="form-select form-select-solid" required>
                                <option value="">Pilih Gedung...</option>
                                @foreach($buildings as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Kode Ruangan</label>
                            <input type="text" name="code" placeholder="Contoh: A101" class="form-control form-control-solid" required />
                        </div>
                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Nama Ruangan</label>
                            <input type="text" name="name" placeholder="Contoh: Ruang Kelas A101" class="form-control form-control-solid" required />
                        </div>
                        <div class="fv-row mb-6">
                            <label class="fs-6 fw-semibold mb-2">Lantai</label>
                            <input type="text" name="floor" placeholder="Contoh: Lantai 1" class="form-control form-control-solid" />
                        </div>
                        <div class="fv-row mb-4">
                            <label class="fs-6 fw-semibold mb-2">Deskripsi</label>
                            <textarea name="description" rows="3" class="form-control form-control-solid" placeholder="Keterangan ruangan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Ruangan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--end::Modal Add Room-->

</x-default-layout>

