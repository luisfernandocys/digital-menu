@extends('layouts.app', [
    'title' => __('Editar Nivel'),
    'class' => '',
    'folderActive' => 'academy',
    'elementActive' => 'levels'
])

@section('content')
    <div class="content">
        <div class="container-fluid mt--6">
            <div class="row">
                <div class="col-xl-12 order-xl-1">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h3 class="mb-0">{{ __('Editar Nivel') }}: {{ $level->name }}</h3>
                                </div>
                                <div class="col-4 text-right">
                                    <a href="{{ route('levels.index') }}" class="btn btn-sm btn-primary">
                                        {{ __('Volver a la lista') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            
                            {{-- IMPORTANTE: La ruta apunta a UPDATE y pasamos el ID del nivel --}}
                            <form id="form-edit-level" action="{{ route('levels.update', $level->id) }}" method="post" autocomplete="off">
                                @csrf
                                @method('PUT') {{-- ESTO ES VITAL PARA LARAVEL (Transforma POST en PUT) --}}

                                <h6 class="heading-small text-muted mb-4">{{ __('Información del Nivel') }}</h6>
                                
                                <div class="pl-lg-4">
                                    {{-- NOMBRE (Pre-llenado) --}}
                                    <div class="form-group">
                                        <label class="form-control-label" for="input-name">{{ __('Nombre del Nivel') }}</label>
                                        <input type="text" name="name" id="input-name" class="form-control form-control-alternative" 
                                               value="{{ old('name', $level->name) }}" required autofocus>
                                    </div>

                                    <div class="row">
                                        {{-- ORDEN (Pre-llenado) --}}
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-control-label" for="input-sequence">{{ __('Orden / Jerarquía') }}</label>
                                                <input type="number" name="sequence_order" id="input-sequence" class="form-control form-control-alternative" 
                                                       value="{{ old('sequence_order', $level->sequence_order) }}" required>
                                            </div>
                                        </div>

                                        {{-- COLOR (Pre-llenado) --}}
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-control-label" for="input-color">{{ __('Color Identificativo') }}</label>
                                                <div class="input-group">
                                                    <input type="color" name="color" id="input-color" class="form-control" style="height: 45px; width: 100px;" 
                                                           value="{{ old('color', $level->color) }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- DESCRIPCIÓN (Pre-llenado) --}}
                                    <div class="form-group">
                                        <label class="form-control-label" for="input-description">{{ __('Descripción (Opcional)') }}</label>
                                        <textarea name="description" id="input-description" class="form-control form-control-alternative" rows="3">{{ old('description', $level->description) }}</textarea>
                                    </div>

                                    <div class="text-center">
                                        <button type="button" id="btn-update" class="btn btn-info mt-4">
                                            {{ __('Actualizar Nivel') }}
                                        </button>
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

@push('scripts')
<script>
    // NOTA: Usamos ButtonLoader global del layout

    $(document).ready(function() {
        
        $('#btn-update').on('click', function(e) {
            e.preventDefault();
            
            var btnSelector = '#btn-update';
            var $form = $('#form-edit-level');

            // 1. Validación HTML5
            if (!$form[0].checkValidity()) {
                $form[0].reportValidity();
                return;
            }

            // 2. Activar Loader
            ButtonLoader.show(btnSelector);

            // 3. Petición AJAX (UPDATE)
            $.ajax({
                url: $form.attr('action'),
                method: 'POST', // En AJAX se envía como POST, pero el campo _method: PUT lo maneja Laravel
                data: $form.serialize(),
                success: function(response) {
                    swal({
                        title: '¡Actualizado!',
                        text: 'El nivel se ha actualizado correctamente',
                        type: 'success', 
                        buttonsStyling: false,
                        confirmButtonClass: 'btn btn-success'
                    }).then(function() {
                        // Redirigir al listado
                        window.location.href = "{{ route('levels.index') }}";
                    }).catch(swal.noop);
                },
                error: function(xhr) {
                    var errorMessage = 'Ocurrió un error inesperado.';
                    
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = '';
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            errorMessage += value[0] + '\n';
                        });
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    swal({
                        title: 'Error',
                        text: errorMessage,
                        type: 'error',
                        buttonsStyling: false,
                        confirmButtonClass: 'btn btn-danger'
                    }).catch(swal.noop);
                },
                complete: function() {
                    ButtonLoader.hide(btnSelector);
                }
            });
        });
    });
</script>
@endpush