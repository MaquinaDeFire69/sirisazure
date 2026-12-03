@extends('layouts.acceso')

@section('content')
<div class="container-fluid">
    <div id="auth">
        <div class="row h-100">
            <div class="col-lg-5 col-12">
                <div id="auth-left">
                    <div>
                        <img class="img-fluid" style="width: 80%; height: auto;" src="{{ asset('logo_sesaeqroo.png') }}" alt="Logo">
                    </div>
                    <br />
                    <p class="auth-subtitle mb-5">Proporcione los datos que se le solicitan.</p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input id="email" type="email" class="form-control form-control-xl @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Correo electrónico">
                            <div class="form-control-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            <br />
                        @enderror

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input id="password" type="password" class="form-control form-control-xl @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Constraseña">
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            <br />
                        @enderror

                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Iniciar Sesión</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div class="py-xl-5" id="auth-right">
                    <h1 style="color: #FFFFFF;"><b>SIRIS.</b></h1>
                    <p class="mb-5" style="color: #FFFFFF;">Sistema de informes de registro de información de sancionados.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <!-- CSS específico para esta página -->
    @vite(['resources/dist/assets/compiled/css/auth.css'])
@endpush