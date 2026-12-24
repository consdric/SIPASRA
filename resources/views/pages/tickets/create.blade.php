<x-default-layout>

    @section('title')
        Buat Pengaduan Sarana dan Prasarana
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('tickets.create') }}
    @endsection

    <div class="card card-flush">
        <div class="card-header">
            <div class="card-title">
                <h2>Formulir Pengaduan Kerusakan Sarpras</h2>
            </div>
        </div>

        <div class="card-body pt-0">
            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center p-5 mb-7">
                    <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">{!! getIcon('information-5', 'fs-2 text-danger') !!}</span>
                    <div class="d-flex flex-column">
                        <h4 class="mb-1 text-danger">Terdapat Kesalahan Pengisian</h4>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="form">
                @csrf

                <div class="row mb-7">
                    <div class="col-md-6 fv-row">
                        <label class="required fs-6 fw-semibold mb-2">Gedung</label>
                        <select name="building_id" id="building_select" class="form-select form-select-solid" required>
                            <option value="">Pilih Gedung...</option>
                            @foreach($buildings as $building)
                                <option value="{{ $building->id }}" {{ old('building_id') == $building->id ? 'selected' : '' }}>
                                    {{ $building->name }} ({{ $building->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 fv-row">
                        <label class="required fs-6 fw-semibold mb-2">Ruangan</label>
                        <select name="room_id" id="room_select" class="form-select form-select-solid" required>
                            <option value="">Pilih Ruangan...</option>
                            @foreach($buildings as $building)
                                @foreach($building->rooms as $room)
                                    <option value="{{ $room->id }}" data-building="{{ $building->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }} ({{ $room->floor ?? 'Lantai -' }})
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-7">
                    <div class="col-md-6 fv-row">
                        <label class="required fs-6 fw-semibold mb-2">Jenis Fasilitas</label>
                        <select name="facility_type_id" class="form-select form-select-solid" required>
                            <option value="">Pilih Jenis Fasilitas...</option>
                            @foreach($facilityTypes as $facility)
                                <option value="{{ $facility->id }}" {{ old('facility_type_id') == $facility->id ? 'selected' : '' }}>
                                    {{ $facility->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @can('ticket.verify')
                    <div class="col-md-6 fv-row">
                        <label class="fs-6 fw-semibold mb-2">Prioritas Pengaduan</label>
                        <select name="priority" class="form-select form-select-solid">
                            <option value="Rendah" {{ old('priority') == 'Rendah' ? 'selected' : '' }}>Rendah (Kerusakan ringan / tidak mendesak)</option>
                            <option value="Sedang" {{ old('priority', 'Sedang') == 'Sedang' ? 'selected' : '' }}>Sedang (Kendala standar ruangan)</option>
                            <option value="Mendesak" {{ old('priority') == 'Mendesak' ? 'selected' : '' }}>Mendesak (Mengganggu perkuliahan / bahaya)</option>
                        </select>
                    </div>
                    @else
                    <div class="col-md-6 fv-row d-flex flex-column justify-content-center">
                        <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-4">
                            <span class="svg-icon svg-icon-2tx svg-icon-primary me-3">{!! getIcon('information-5', 'fs-2 text-primary') !!}</span>
                            <div class="d-flex flex-stack flex-grow-1">
                                <div class="fw-semibold">
                                    <div class="fs-7 text-gray-700">Tingkat prioritas akan diverifikasi dan ditetapkan oleh petugas Helpdesk Sarpras.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endcan
                </div>

                <div class="fv-row mb-7">
                    <label class="required fs-6 fw-semibold mb-2">Deskripsi Kerusakan / Kendala</label>
                    <textarea name="description" rows="4" class="form-control form-control-solid" placeholder="Jelaskan secara detail kerusakan sarana/prasarana yang ditemukan..." required>{{ old('description') }}</textarea>
                </div>

                <div class="fv-row mb-7">
                    <label class="fs-6 fw-semibold mb-2">Foto / Bukti Kerusakan (Maksimal 5 foto, format JPG/PNG/WEBP, maks 5MB/file)</label>
                    <input type="file" name="attachments[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control form-control-solid" />
                    <div class="text-muted fs-7 mt-1">Unggah bukti visual kerusakan untuk mempercepat verifikasi dan penanganan oleh teknisi.</div>
                </div>

                <div class="d-flex justify-content-end gap-3 pt-5">
                    <a href="{{ route('tickets.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        {!! getIcon('send', 'fs-3') !!} Kirim Pengaduan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var buildingSelect = document.getElementById('building_select');
            var roomSelect = document.getElementById('room_select');
            var roomOptions = Array.from(roomSelect.options);

            function filterRooms() {
                var selectedBuilding = buildingSelect.value;
                roomSelect.innerHTML = '';

                var defaultOpt = document.createElement('option');
                defaultOpt.value = '';
                defaultOpt.textContent = 'Pilih Ruangan...';
                roomSelect.appendChild(defaultOpt);

                if (!selectedBuilding) return;

                // First attempt via preloaded options
                var matched = false;
                roomOptions.forEach(function(opt) {
                    if (!opt.value) return;
                    if (opt.getAttribute('data-building') === selectedBuilding) {
                        roomSelect.appendChild(opt.cloneNode(true));
                        matched = true;
                    }
                });

                // Fallback via AJAX endpoint if not preloaded
                if (!matched) {
                    fetch('/api/buildings/' + selectedBuilding + '/rooms')
                        .then(function(res) { return res.json(); })
                        .then(function(data) {
                            data.forEach(function(r) {
                                var opt = document.createElement('option');
                                opt.value = r.id;
                                opt.textContent = r.name + ' (' + (r.floor || 'Lantai -') + ')';
                                roomSelect.appendChild(opt);
                            });
                        })
                        .catch(function(err) { console.error('Error fetching rooms:', err); });
                }
            }

            buildingSelect.addEventListener('change', filterRooms);
            if (buildingSelect.value) {
                filterRooms();
            }
        });
    </script>
    @endpush

</x-default-layout>

