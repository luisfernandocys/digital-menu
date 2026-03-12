@extends('layouts.app', [
    'title' => __('Configuración de Restaurante'),
    'class' => '',
    'folderActive' => 'onboarding',
    'elementActive' => 'create',
])

@section('content')
    <div class="content">
        <div class="container-fluid mt--6">
            <div class="row justify-content-center">
                <div class="col-xl-8 order-xl-1">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-12">
                                    <h3 class="mb-0">{{ __('Configura tu primer Restaurante') }}</h3>
                                    <p class="text-sm mb-0">Esta información será la base de tu menú digital.</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="post" action="{{ route('onboarding.store') }}" autocomplete="off"
                                enctype="multipart/form-data">
                                @csrf

                                <h6 class="heading-small text-muted mb-4">{{ __('Información del Negocio') }}</h6>
                                <div class="pl-lg-4">
                                    {{-- Nombre del Restaurante --}}
                                    <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                        <label class="form-control-label"
                                            for="input-name">{{ __('Nombre del Restaurante') }}</label>
                                        <input type="text" name="name" id="input-name"
                                            class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                            placeholder="{{ __('Ej. Tacos El Chino') }}" value="{{ old('name') }}"
                                            required autofocus>

                                        @include('alerts.feedback', ['field' => 'name'])
                                    </div>

                                    {{-- Logo del Restaurante (Adaptado del de Usuario) --}}
                                    <div
                                        class="form-group{{ $errors->has('logo') ? ' has-danger' : '' }} d-flex flex-column">
                                        <label class="form-control-label"
                                            for="input-logo">{{ __('Logo del Restaurante') }}</label>
                                        <div class="fileinput fileinput-new text-center" data-provides="fileinput">
                                            <div class="fileinput-new thumbnail img-raised">
                                                {{-- Usamos el placeholder que ya tiene tu proyecto --}}
                                                <img src="{{ asset('img/No Profile Picture.png') }}" alt="...">
                                            </div>
                                            <div class="fileinput-preview fileinput-exists thumbnail img-raised"></div>
                                            <div>
                                                <span class="btn btn-raised btn-default btn-file">
                                                    <span class="fileinput-new">{{ __('Seleccionar Logo') }}</span>
                                                    <span class="fileinput-exists">{{ __('Cambiar') }}</span>
                                                    <input type="file" name="logo" id="input-logo" accept="image/*" />
                                                </span>
                                                <a href="#pablo" class="btn btn-danger btn-round fileinput-exists"
                                                    data-dismiss="fileinput">
                                                    <i class="fa fa-times"></i> {{ __('Quitar') }}
                                                </a>
                                            </div>
                                            @include('alerts.feedback', ['field' => 'logo'])
                                        </div>
                                        <small class="text-muted text-center">Optimizado automáticamente para carga
                                            rápida.</small>
                                    </div>

                                    {{-- Nota: La moneda MXN se asigna automáticamente en el controlador por ahora --}}

                                    <div class="text-center">
                                        <button type="submit"
                                            class="btn btn-success mt-4">{{ __('Crear mi Menú Digital') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
