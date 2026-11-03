<x-default-layout>

    @section('title')
        Profil Akun Pengguna
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('profile.edit') }}
    @endsection

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center p-5 mb-5">
            <span class="svg-icon svg-icon-2hx svg-icon-success me-4">{!! getIcon('check-circle', 'fs-2 text-success') !!}</span>
            <div class="d-flex flex-column">
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger d-flex align-items-center p-5 mb-5">
            <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">{!! getIcon('information-5', 'fs-2 text-danger') !!}</span>
            <div class="d-flex flex-column">
                <h4 class="mb-1 text-danger">Terdapat Kesalahan</h4>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="row g-5 g-xl-8">
        <!--begin::User Summary Card-->
        <div class="col-xl-4">
            <div class="card card-flush h-100">
                <div class="card-body text-center pt-9">
                    <div class="symbol symbol-100px symbol-circle mb-5">
                        <span class="symbol-label bg-light-primary text-primary fs-1 fw-bolder">
                            {{ substr($user->name, 0, 1) }}
                        </span>
                    </div>

                    <h3 class="text-gray-900 fw-bold fs-3 mb-1">{{ $user->name }}</h3>
                    <div class="text-muted fw-semibold fs-6 mb-4">{{ $user->email }}</div>

                    <div class="d-flex justify-content-center flex-wrap gap-2 mb-6">
                        @foreach($user->roles as $role)
                            <span class="badge badge-light-primary fs-7 fw-bold">{{ $role->name }}</span>
                        @endforeach
                    </div>

                    <div class="border border-dashed rounded p-4 text-start">
                        <div class="text-muted fs-7 mb-1">Terakhir Masuk:</div>
                        <div class="text-gray-800 fw-bold fs-7 mb-3">{{ $user->last_login_at ? $user->last_login_at->format('d M Y, H:i') : 'Pertama kali login' }}</div>

                        <div class="text-muted fs-7 mb-1">IP Terakhir:</div>
                        <div class="text-gray-800 fw-bold fs-7">{{ $user->last_login_ip ?? '127.0.0.1' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::User Summary Card-->

        <!--begin::Forms Column-->
        <div class="col-xl-8">
            <!--begin::Update Profile Form-->
            <div class="card card-flush mb-6">
                <div class="card-header">
                    <h3 class="card-title fw-bold text-dark">Informasi Akun</h3>
                </div>
                <div class="card-body pt-0">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-6">
                            <div class="col-md-6 fv-row">
                                <label class="required fs-6 fw-semibold mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control form-control-solid" required />
                            </div>
                            <div class="col-md-6 fv-row">
                                <label class="required fs-6 fw-semibold mb-2">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control form-control-solid" required />
                            </div>
                        </div>

                        <div class="row mb-6">
                            @if($user->hasRole('Mahasiswa'))
                                <div class="col-md-6 fv-row">
                                    <label class="fs-6 fw-semibold mb-2">Nomor Induk Mahasiswa (NIM)</label>
                                    <input type="text" name="nim" value="{{ old('nim', $user->nim) }}" class="form-control form-control-solid" placeholder="Contoh: 2023435001" />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="fs-6 fw-semibold mb-2">Program Studi</label>
                                    <input type="text" name="study_program" value="{{ old('study_program', $user->study_program) }}" class="form-control form-control-solid" placeholder="Contoh: Teknik Informatika" />
                                </div>
                            @elseif($user->hasRole('Teknisi'))
                                <div class="col-md-6 fv-row">
                                    <label class="fs-6 fw-semibold mb-2">Nomor Induk Pegawai (NIP)</label>
                                    <input type="text" name="nip" value="{{ old('nip', $user->nip) }}" class="form-control form-control-solid" placeholder="NIP Pegawai" />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="fs-6 fw-semibold mb-2">Bidang Spesialisasi</label>
                                    <input type="text" name="specialization" value="{{ old('specialization', $user->specialization) }}" class="form-control form-control-solid" placeholder="Contoh: Teknisi Elektrikal & AC" />
                                </div>
                            @else
                                <div class="col-md-6 fv-row">
                                    <label class="fs-6 fw-semibold mb-2">Nomor Induk Pegawai (NIP)</label>
                                    <input type="text" name="nip" value="{{ old('nip', $user->nip) }}" class="form-control form-control-solid" placeholder="NIP Pegawai" />
                                </div>
                                <div class="col-md-6 fv-row">
                                    <label class="fs-6 fw-semibold mb-2">Nomor Kontak / WhatsApp</label>
                                    <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="form-control form-control-solid" placeholder="08xxxxxxxxxx" />
                                </div>
                            @endif
                        </div>

                        @if($user->hasRole('Mahasiswa') || $user->hasRole('Teknisi'))
                        <div class="row mb-6">
                            <div class="col-md-6 fv-row">
                                <label class="fs-6 fw-semibold mb-2">Nomor Kontak / WhatsApp</label>
                                <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="form-control form-control-solid" placeholder="08xxxxxxxxxx" />
                            </div>
                        </div>
                        @endif

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!--end::Update Profile Form-->

            <!--begin::Update Password Form-->
            <div class="card card-flush">
                <div class="card-header">
                    <h3 class="card-title fw-bold text-dark">Ubah Kata Sandi</h3>
                </div>
                <div class="card-body pt-0">
                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="fv-row mb-6">
                            <label class="required fs-6 fw-semibold mb-2">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="form-control form-control-solid" required />
                        </div>

                        <div class="row mb-6">
                            <div class="col-md-6 fv-row">
                                <label class="required fs-6 fw-semibold mb-2">Kata Sandi Baru</label>
                                <input type="password" name="password" class="form-control form-control-solid" required />
                            </div>
                            <div class="col-md-6 fv-row">
                                <label class="required fs-6 fw-semibold mb-2">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-solid" required />
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Perbarui Kata Sandi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!--end::Update Password Form-->
        </div>
        <!--end::Forms Column-->
    </div>

</x-default-layout>

