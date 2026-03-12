@extends('layouts.app', [
    'class' => 'login-page',
    'backgroundImagePath' => asset('img/back.webp'),
    'elementActive' => '',
])

@section('content')
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-7 ml-auto mr-auto">
                    <div class="card card-login">
                        <div class="text-center mb-3" style="margin-top:12px">
                            <img src="{{ asset('img/logo.png') }}" alt="Digital Menu"
                                style="height: 60px; object-fit: contain;">
                        </div>
                        <div class="card-header">
                            <h3 class="header text-center">{{ __('Login') }}</h3>
                        </div>

                        <div class="card-body">
                            {{-- BOTÓN DE GOOGLE - Misma ruta que en registro --}}
                            <div class="social-line text-center mb-4">
                                <a href="{{ route('auth.google') }}" class="btn btn-outline-danger btn-round btn-block">
                                    <i class="fa fa-google"></i> {{ __('Entrar con Google') }}
                                </a>
                                <p class="card-description text-center mt-3"> {{ __('o usa tu correo') }} </p>
                            </div>

                            <form class="form" method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="nc-icon nc-single-02"></i></span>
                                    </div>
                                    <input class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                        placeholder="{{ __('Email') }}" type="email" name="email"
                                        value="{{ old('email') }}" required autofocus>

                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="nc-icon nc-key-25"></i></span>
                                    </div>
                                    <input class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}"
                                        name="password" placeholder="{{ __('Password') }}" type="password" required>

                                    @if ($errors->has('password'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                {{-- <div class="form-group">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input class="form-check-input" name="remember" type="checkbox"
                                                {{ old('remember') ? 'checked' : '' }}>
                                            <span class="form-check-sign"></span>
                                            {{ __('Recordarme') }}
                                        </label>
                                    </div>
                                </div> --}}

                                <div class="text-center">
                                    <button type="submit"
                                        class="btn btn-info btn-round btn-block">{{ __('Entrar') }}</button>
                                </div>
                            </form>
                        </div>

                        <div class="card-footer text-center text-red">
                            <a href="{{ route('password.request') }}" class="text-red footer-link">
                                {{ __('¿Olvidaste tu contraseña?') }}
                            </a>

                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <p class="text-white">¿No tienes cuenta? <a href="{{ route('register') }}"
                                class="text-info font-weight-bold">{{ __('Regístrate aquí') }}</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            demo.checkFullPageBackgroundImage();
        });
    </script>
@endpush
