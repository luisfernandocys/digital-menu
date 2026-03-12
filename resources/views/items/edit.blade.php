@extends('layouts.app', [
    'title' => __('Editar Platillo'),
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
                        <div class="col-8">
                            <h3 class="mb-0">{{ __('Editar Platillo') }}</h3>
                        </div>
                        <div class="col-4 text-right">
                            <a href="{{ route('item.index') }}" class="btn btn-sm btn-primary">{{ __('Volver') }}</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('item.update', $item) }}" enctype="multipart/form-data">
                        @csrf
                        @method('put')

                        <div class="pl-lg-4">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="form-control-label">{{ __('Nombre') }}</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $item->name) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">{{ __('Precio ($)') }}</label>
                                        <input type="number" step="0.01" name="price" class="form-control"
                                            value="{{ old('price', $item->price) }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-control-label">{{ __('Categoría') }}</label>
                                        <select name="category_id" class="form-control" required>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ $item->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                {{-- Los dos Checkboxes --}}
                                <div class="col-md-4 d-flex align-items-center mt-4">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="is_available" class="custom-control-input"
                                            id="is_available" {{ $item->is_available ? 'checked' : '' }}>
                                        <label class="custom-control-label"
                                            for="is_available">{{ __('Disponible') }}</label>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex align-items-center mt-4">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="is_featured" class="custom-control-input"
                                            id="is_featured" {{ $item->is_featured ? 'checked' : '' }}>
                                        <label class="custom-control-label"
                                            for="is_featured">{{ __('Destacado ⭐') }}</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-control-label">{{ __('Descripción') }}</label>
                                <textarea name="description" rows="3" class="form-control">{{ old('description', $item->description) }}</textarea>
                            </div>

                            {{-- Zona de Imagen con Preview --}}
                            <div class="form-group">
                                <label class="form-control-label">{{ __('Imagen del Platillo') }}</label>
                                <div class="image-upload-container text-center"
                                    onclick="document.getElementById('input-picture').click()"
                                    style="cursor: pointer; border: 2px dashed #adb5bd; border-radius: 10px; padding: 20px; background: #f8f9fe;">
                                    <input type="file" name="picture" id="input-picture" class="d-none" accept="image/*"
                                        onchange="previewImage(event)">

                                    <div id="preview-placeholder" class="{{ $item->picture ? 'd-none' : '' }}">
                                        <i class="nc-icon nc-camera-compact" style="font-size: 2.5rem; color: #adb5bd;"></i>
                                        <p class="mt-2 mb-0">{{ __('Haz clic para cambiar la foto') }}</p>
                                    </div>
                                    <img id="image-preview"
                                        src="{{ $item->picture ? asset('storage/' . $item->picture) : '#' }}"
                                        class="{{ $item->picture ? '' : 'd-none' }} img-fluid rounded shadow"
                                        style="max-height: 180px;">
                                    @include('alerts.feedback', ['field' => 'picture'])
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit"
                                    class="btn btn-success mt-4">{{ __('Actualizar Platillo') }}</button>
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
            const preview = document.getElementById('image-preview');
            const placeholder = document.getElementById('preview-placeholder');
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    placeholder.classList.add('d-none');
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
@endpush
