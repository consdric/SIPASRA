<x-auth-layout>

    <!--begin::Form-->
    <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" data-kt-redirect-url="{{ route('dashboard') }}" action="{{ route('login') }}" method="POST">
        @csrf

        <!--begin::Heading-->
        <div class="text-center mb-11">
            <!--begin::Title-->
            <h1 class="text-dark fw-bolder mb-3 fs-2x">
                SIPASRA
            </h1>
            <!--end::Title-->

            <!--begin::Subtitle-->
            <div class="text-gray-500 fw-semibold fs-6">
                Sistem Informasi Pengaduan Sarana dan Prasarana
            </div>
            <!--end::Subtitle--->
        </div>
        <!--begin::Heading-->

        @if (session('status'))
            <div class="alert alert-success d-flex align-items-center p-4 mb-7">
                <span class="menu-icon me-3">{!! getIcon('check-circle', 'fs-2 text-success') !!}</span>
                <div class="d-flex flex-column">
                    <span>{{ session('status') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-center p-4 mb-7">
                <span class="menu-icon me-3">{!! getIcon('information-5', 'fs-2 text-danger') !!}</span>
                <div class="d-flex flex-column">
                    @foreach ($errors->all() as $error)
                        <span>{{ $error }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <!--begin::Input group--->
        <div class="fv-row mb-8">
            <!--begin::Email-->
            <label class="form-label fs-6 fw-bolder text-dark">Email Pengguna</label>
            <input type="text" placeholder="Masukkan email terdaftar" name="email" autocomplete="off" class="form-control bg-transparent @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus/>
            <!--end::Email-->
        </div>

        <!--end::Input group--->
        <div class="fv-row mb-6">
            <!--begin::Password-->
            <label class="form-label fs-6 fw-bolder text-dark">Kata Sandi</label>
            <input type="password" placeholder="Masukkan kata sandi" name="password" autocomplete="off" class="form-control bg-transparent @error('password') is-invalid @enderror" required/>
            <!--end::Password-->
        </div>
        <!--end::Input group--->

        <!--begin::Wrapper-->
        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
            <div class="form-check form-check-custom form-check-solid">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me" {{ old('remember') ? 'checked' : '' }} />
                <label class="form-check-label text-gray-700 fs-7" for="remember_me">
                    Ingat Saya
                </label>
            </div>

            <!--begin::Link-->
            <a href="{{ route('password.request') }}" class="link-primary fs-7">
                Lupa Kata Sandi?
            </a>
            <!--end::Link-->
        </div>
        <!--end::Wrapper-->

        <!--begin::Submit button-->
        <div class="d-grid mb-10">
            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                @include('partials/general/_button-indicator', ['label' => 'Masuk ke SIPASRA'])
            </button>
        </div>
        <!--end::Submit button-->

        <!--begin::Help Notice-->
        <div class="text-gray-500 text-center fw-semibold fs-7">
            Akses sistem diperuntukkan bagi Mahasiswa, Petugas Sarpras, Teknisi, dan Pimpinan Kampus.
        </div>
        <!--end::Help Notice-->
    </form>
    <!--end::Form-->

</x-auth-layout>
