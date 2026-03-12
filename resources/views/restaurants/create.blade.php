@extends('layouts.app', [
    'title' => __('Agregar Restaurante'),
    'folderActive' => 'restaurants',
    'class' => '',
])

@section('content')
    <div class="content">
        <div class="container-fluid mt--6">
            <div class="row">
                <div class="col-xl-8 order-xl-1">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h3 class="mb-0">{{ __('Nuevo Restaurante') }}</h3>
                                </div>
                                <div class="col-4 text-right">
                                    <a href="{{ route('home') }}" class="btn btn-sm btn-primary">{{ __('Volver') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="post" action="{{ route('restaurant.store') }}" autocomplete="off"
                                enctype="multipart/form-data">
                                @include('restaurants._form')
                                <div class="text-center">
                                    <button type="submit"
                                        class="btn btn-success mt-4">{{ __('Crear Restaurante') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
