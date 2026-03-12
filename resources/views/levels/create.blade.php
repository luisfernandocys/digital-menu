@extends('layouts.app', [
    'title' => __('Crear Nivel'),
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
                                    <h3 class="mb-0">{{ __('Nuevo Nivel Académico') }}</h3>
                                </div>
                                <div class="col-4 text-right">
                                    <a href="{{ route('levels.index') }}" class="btn btn-sm btn-primary">
                                        {{ __('Volver a la lista') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            
                            {{-- 1. AGREGAMOS UN ID AL FORMULARIO "form-create-level" --}}
                            <form id="form-create-level" action="{{ route('levels.store') }}" method="post" autocomplete="off">
                                @csrf

                                <h6 class="heading-small text-muted mb-4">{{ __('Información del Nivel') }}</h6>
                                
                                <div class="pl-lg-4">
                                    {{-- CAMPO: NOMBRE --}}
                                    <div class="form-group">
                                        <label class="form-control-label" for="input-name">{{ __('Nombre del Nivel') }}</label>
                                        <input type="text" name="name" id="input-name" class="form-control form-control-alternative" placeholder="{{ __('Ej: Cinturón Blanco, Inglés Básico...') }}" required autofocus>
                                    </div>

                                    <div class="row">
                                        {{-- CAMPO: ORDEN (SEQUENCE) --}}
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-control-label" for="input-sequence">{{ __('Orden / Jerarquía') }}</label>
                                                <input type="number" name="sequence_order" id="input-sequence" class="form-control form-control-alternative" placeholder="1" value="1" required>
                                                <small class="text-muted">El número 1 es el nivel más bajo (principiante).</small>
                                            </div>
                                        </div>

                                        {{-- CAMPO: COLOR --}}
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-control-label" for="input-color">{{ __('Color Identificativo') }}</label>
                                                <div class="input-group">
                                                    <input type="color" name="color" id="input-color" class="form-control" style="height: 45px; width: 100px;" value="#11CDEF">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- CAMPO: DESCRIPCIÓN --}}
                                    <div class="form-group">
                                        <label class="form-control-label" for="input-description">{{ __('Descripción (Opcional)') }}</label>
                                        <textarea name="description" id="input-description" class="form-control form-control-alternative" rows="3" placeholder="¿Qué requisitos tiene este nivel?"></textarea>
                                    </div>

                                    <div class="text-center">
                                        {{-- 2. CAMBIAMOS A type="button" E ID "btn-save" --}}
                                        <button type="button" id="btn-save" class="btn btn-success mt-4">
                                            {{ __('Guardar Nivel') }}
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
    // NOTA: No definimos const ButtonLoader aquí porque YA ESTÁ en tu layout.

    $(document).ready(function() {
        
        $('#btn-save').on('click', function(e) {
            e.preventDefault();
            
            var btnSelector = '#btn-save';
            var $form = $('#form-create-level');

            // 1. Validación HTML5
            if (!$form[0].checkValidity()) {
                $form[0].reportValidity();
                return;
            }

            // 2. Activar Loader
            ButtonLoader.show(btnSelector);

            // 3. Petición AJAX
            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: $form.serialize(),
                success: function(response) {
                    // ÉXITO
                    // CORRECCIÓN: Usamos swal() directo, sin .fire()
                    // Usamos 'type' en lugar de 'icon'
                    swal({
                        title: '¡Excelente!',
                        text: 'Nivel creado con éxito',
                        type: 'success', 
                        buttonsStyling: false,
                        confirmButtonClass: 'btn btn-success'
                    }).then(function() {
                        // Redirigir
                        window.location.href = "{{ route('levels.index') }}";
                    }).catch(swal.noop); // catch necesario en versiones antiguas para evitar error al cerrar
                },
                error: function(xhr) {
                    // ERROR
                    var errorMessage = 'Ocurrió un error inesperado.';
                    
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = '';
                        // Convertir objeto de errores a string simple
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            errorMessage += value[0] + '\n';
                        });
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    // CORRECCIÓN: Sintaxis antigua
                    swal({
                        title: 'Atención',
                        text: errorMessage,
                        type: 'error',
                        buttonsStyling: false,
                        confirmButtonClass: 'btn btn-danger'
                    }).catch(swal.noop);
                },
                complete: function() {
                    // FINALMENTE
                    ButtonLoader.hide(btnSelector);
                }
            });
        });
    });
</script>
@endpush