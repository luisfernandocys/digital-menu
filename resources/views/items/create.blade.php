@extends('layouts.app', [
    'title' => __('Nuevo Platillo'),
    'folderActive' => 'menu',
    'elementActive' => 'items',
    'class' => '',
])

@section('content')
    <div class="content">
        <div class="container-fluid mt--6">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12 col-sm-8">
                            <h3 class="mb-0">{{ __('Agregar Nuevo Platillo') }}</h3>
                        </div>
                        <div class="col-12 col-sm-4 text-sm-right mt-3 mt-sm-0">
                            <a href="{{ route('item.index') }}"
                                class="btn btn-sm btn-primary btn-block d-sm-inline-block">{{ __('Volver al listado') }}</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('item.store') }}" enctype="multipart/form-data"
                        autocomplete="off">
                        @csrf

                        <div class="pl-lg-4">
                            <div class="row">
                                {{-- Nombre --}}
                                <div class="col-md-8">
                                    <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                        <label class="form-control-label">{{ __('Nombre del Platillo') }}</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Ej. Tacos al Pastor" value="{{ old('name') }}" required
                                            autofocus>
                                        @include('alerts.feedback', ['field' => 'name'])
                                    </div>
                                </div>
                                {{-- Precio --}}
                                <div class="col-md-4">
                                    <div class="form-group{{ $errors->has('price') ? ' has-danger' : '' }}">
                                        <label class="form-control-label">{{ __('Precio ($)') }}</label>
                                        <input type="number" step="0.01" name="price" class="form-control"
                                            placeholder="0.00" value="{{ old('price') }}" required>
                                        @include('alerts.feedback', ['field' => 'price'])
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                {{-- Categoría --}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">{{ __('Categoría') }}</label>
                                        <select name="category_id" class="form-control" required>
                                            <option value="">{{ __('Selecciona una categoría') }}</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                {{-- Disponibilidad --}}
                                <div class="col-md-4 d-flex align-items-center mt-4">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="is_available" class="custom-control-input"
                                            id="is_available" {{ old('is_available', true) ? 'checked' : '' }}>
                                        <label class="custom-control-label"
                                            for="is_available">{{ __('Disponible para venta') }}</label>
                                    </div>
                                </div>
                                {{-- DESTACADO (El que faltaba) --}}
                                <div class="col-md-4 d-flex align-items-center mt-4">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="is_featured" class="custom-control-input"
                                            id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                                        <label class="custom-control-label"
                                            for="is_featured">{{ __('Platillo Destacado ⭐') }}</label>
                                    </div>
                                </div>
                            </div>

                            {{-- Descripción --}}
                            <div class="form-group{{ $errors->has('description') ? ' has-danger' : '' }}">
                                <label class="form-control-label">{{ __('Descripción e Ingredientes') }}</label>
                                <textarea name="description" rows="3" class="form-control"
                                    placeholder="Ej. Deliciosos tacos con piña, cebolla y cilantro...">{{ old('description') }}</textarea>
                                @include('alerts.feedback', ['field' => 'description'])
                            </div>

                            {{-- Zona de Imagen con Preview --}}
                            <div class="form-group">
                                <label class="form-control-label">{{ __('Foto del Platillo (Opcional)') }}</label>
                                <div class="image-upload-container text-center"
                                    onclick="document.getElementById('input-picture').click()"
                                    style="cursor: pointer; border: 2px dashed #adb5bd; border-radius: 10px; padding: 25px; background: #f8f9fe; transition: 0.3s;">
                                    <input type="file" name="picture" id="input-picture" class="d-none" accept="image/*"
                                        onchange="previewImage(event)">


                                    <div id="preview-placeholder">
                                        <i class="nc-icon nc-camera-compact" style="font-size: 2.5rem; color: #adb5bd;"></i>
                                        <p class="mt-2 mb-0" style="color: #8898aa; font-weight: 600;">
                                            {{ __('Haz clic para subir una foto') }}</p>
                                    </div>

                                    <img id="image-preview" src="#" alt="Preview"
                                        class="d-none img-fluid rounded shadow" style="max-height: 200px; margin: 0 auto;">
                                    @include('alerts.feedback', ['field' => 'picture'])
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-success mt-4">{{ __('Crear Platillo') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('image-preview');
                var placeholder = document.getElementById('preview-placeholder');

                output.src = reader.result;
                output.classList.remove('d-none');
                placeholder.classList.add('d-none');
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endpush
