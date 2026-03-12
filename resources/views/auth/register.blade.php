@extends('layouts.app', [
    'class' => 'register-page',
    'backgroundImagePath' => asset('img/back.webp'),
])

@section('content')
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-7 ml-auto mr-auto">

                    <div class="card card-signup text-center">
                        <div class="text-center mb-3" style="margin-top:12px">
                            <img src="{{ asset('img/logo.png') }}" alt="Digital Menu"
                                style="height: 60px; object-fit: contain;">
                        </div>
                        <div class="card-header ">
                            <h4 class="card-title">Crea tu cuenta y administra tu restaurante</h4>
                            <div class="social">
                                {{-- BOTÓN DE GOOGLE SSO --}}
                                <a href="{{ route('auth.google') }}" class="btn btn-outline-danger btn-round btn-block">
                                    <i class="fa fa-google"></i> Regístrate con Google
                                </a>
                            </div>
                            <p class="card-description"> o usa tu correo electrónico </p>
                        </div>
                        <div class="card-body ">
                            <form class="form" method="POST" action="{{ route('register') }}">
                                @csrf
                                {{-- Nombre --}}
                                <div class="input-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="nc-icon nc-single-02"></i></span>
                                    </div>
                                    <input name="name" type="text" class="form-control" placeholder="Nombre completo"
                                        value="{{ old('name') }}" required autofocus>
                                    @if ($errors->has('name'))
                                        <span class="invalid-feedback"
                                            style="display: block;">{{ $errors->first('name') }}</span>
                                    @endif
                                </div>
                                {{-- Email --}}
                                <div class="input-group{{ $errors->has('email') ? ' has-danger' : '' }}">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="nc-icon nc-email-85"></i></span>
                                    </div>
                                    <input name="email" type="email" class="form-control"
                                        placeholder="Email profesional" value="{{ old('email') }}" required>
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback"
                                            style="display: block;">{{ $errors->first('email') }}</span>
                                    @endif
                                </div>
                                {{-- Password --}}
                                <div class="input-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text "><i class="nc-icon nc-key-25"></i></span>
                                    </div>
                                    <input name="password" id="password" type="password" class="form-control"
                                        placeholder="Contraseña" required>
                                    <div class="input-group-append" style="cursor:pointer;"
                                        onclick="togglePassword('password', this)">
                                        <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                    </div>
                                    @if ($errors->has('password'))
                                        <span class="invalid-feedback"
                                            style="display: block;">{{ $errors->first('password') }}</span>
                                    @endif
                                </div>
                                {{-- Confirmación --}}
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="nc-icon nc-key-25"></i></span>
                                    </div>
                                    <input name="password_confirmation" id="password_confirmation" type="password"
                                        class="form-control" placeholder="Confirmar contraseña" required>
                                    <div class="input-group-append" style="cursor:pointer;"
                                        onclick="togglePassword('password_confirmation', this)">
                                        <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                    </div>
                                </div>

                                <div class="form-check text-left">
                                    <label class="form-check-label">
                                        Al registrarte , aceptas los términos y condiciones del servicio, puedes
                                        encontrarlos dando <a href="https://www.digitalmenu.mx/terminos"
                                            target="_blank">Clic aquí</a>
                                    </label>
                                </div>

                                <div class="card-footer ">
                                    <button type="submit" class="btn btn-info btn-round btn-block">Comenzar Gratis</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function togglePassword(fieldId, btn) {
            const input = document.getElementById(fieldId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
@endsection
