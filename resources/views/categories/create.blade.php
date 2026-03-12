@extends('layouts.app', [
    'title' => __('Nueva Categoría'),
    'class' => '',
    'folderActive' => 'menu',
    'elementActive' => 'categories',
])

@section('content')
    <div class="content">
        <div class="container-fluid mt--6">
            <div class="row">
                <div class="col-xl-12 order-xl-1">
                    <div class="card shadow">
                        <div class="card-header border-0">
                            <div class="row align-items-center">
                                <div class="col-12 col-sm-8">
                                    <h3 class="mb-0">{{ __('Agregar Nueva Categoría') }}</h3>
                                </div>
                                <div class="col-12 col-sm-4 text-sm-right mt-3 mt-sm-0">
                                    <a href="{{ route('category.index') }}"
                                        class="btn btn-sm btn-primary btn-block d-sm-inline-block">{{ __('Regresar a la lista') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="post" action="{{ route('category.store') }}" autocomplete="off">
                                @csrf

                                <h6 class="heading-small text-muted mb-4">{{ __('Información de la Categoría') }}</h6>
                                <div class="pl-lg-4">
                                    <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                        <label class="form-control-label" for="input-name">{{ __('Nombre') }}</label>
                                        <input type="text" name="name" id="input-name"
                                            class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                            placeholder="{{ __('Ej. Entradas, Platos Fuertes, Bebidas...') }}"
                                            value="{{ old('name') }}" required autofocus>

                                        @include('alerts.feedback', ['field' => 'name'])
                                    </div>
                                    <div class="form-group{{ $errors->has('description') ? ' has-danger' : '' }}">
                                        <label class="form-control-label"
                                            for="input-description">{{ __('Descripción (Opcional)') }}</label>
                                        <textarea name="description" id="input-description" cols="30" rows="4"
                                            class="form-control{{ $errors->has('description') ? ' is-invalid' : '' }}"
                                            placeholder="{{ __('Describe brevemente esta sección del menú...') }}">{{ old('description') }}</textarea>

                                        @include('alerts.feedback', ['field' => 'description'])
                                    </div>

                                    <div class="text-center">
                                        <button type="submit"
                                            class="btn btn-success mt-4">{{ __('Guardar Categoría') }}</button>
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
