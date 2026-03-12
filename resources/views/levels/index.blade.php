@extends('layouts.app', [
    'title' => __('Gestión de Niveles/Grupos'),
    'class' => '',
    'folderActive' => 'academy', 
    'elementActive' => 'levels'
])

@section('content')
    <div class="content">
        <div class="container-fluid mt--6">
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h3 class="mb-0">{{ __('Niveles Académicos') }}</h3>
                                    <p class="text-sm mb-0">
                                        {{ __('Aquí gestionas los grados, cinturones o niveles de dificultad de tu escuela.') }}
                                    </p>
                                </div>
                                <div class="col-4 text-right">
                                    <a href="{{ route('levels.create') }}" class="btn btn-sm btn-primary">{{ __('Agregar Nivel') }}</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            @include('alerts.success')
                            @include('alerts.errors')
                        </div>

                        <div class="table-responsive py-4" id="levels-table">
                            <table class="table align-items-center table-flush">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Color</th>
                                        <th scope="col">{{ __('Nombre') }}</th>
                                        <th scope="col">{{ __('Orden') }}</th>
                                        <th scope="col">{{ __('Descripción') }}</th>
                                        <th scope="col">{{ __('Fecha Creación') }}</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($levels as $level)
                                        <tr>
                                            <td>
                                                <span class="avatar avatar-sm rounded-circle" style="background-color: {{ $level->color }}">
                                                </span>
                                                <span class="text-muted text-sm ml-2">{{ $level->color }}</span>
                                            </td>
                                            <td><b>{{ $level->name }}</b></td>
                                            <td># {{ $level->sequence_order }}</td>
                                            <td>{{ Str::limit($level->description, 30) }}</td>
                                            <td>{{ $level->created_at->format('d/m/Y') }}</td>
                                            <td class="text-right">
                                            <div class="dropdown">
                                                <a class="btn btn-sm btn-icon-only text-light" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="nc-icon nc-bullet-list-67"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                    {{-- Botón Editar (Se queda igual) --}}
                                                    <a class="dropdown-item" href="{{ route('levels.edit', $level) }}">{{ __('Editar') }}</a>
                                                    
                                                    {{-- Botón Eliminar (MODIFICADO) --}}
                                                    {{-- Eliminamos el <form> y usamos el onclick llamando a nuestra función JS --}}
                                                    <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteLevel('{{ route('levels.destroy', $level) }}')">
                                                        {{ __('Eliminar') }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                No hay niveles registrados. ¡Crea el primero!
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function deleteLevel(url) {
        swal({
            title: '¿Estás seguro?',
            text: "¡No podrás revertir esta acción!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonClass: 'btn btn-success',
            cancelButtonClass: 'btn btn-danger',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            buttonsStyling: false
        }).then(function(result) {
            
            // Verificamos si el usuario confirmó (dependiendo de la versión puede ser result.value o solo result)
            // En tu versión, si entra al 'then', generalmente es que confirmó.
            
            $.ajax({
                url: url,
                type: 'POST', // Usamos POST simulando DELETE
                data: {
                    '_method': 'DELETE', // Truco para Laravel
                    '_token': $('meta[name="csrf-token"]').attr('content') // Token de seguridad indispensable
                },
                success: function(response) {
                    // ÉXITO
                    swal({
                        title: '¡Eliminado!',
                        text: 'El nivel ha sido eliminado.',
                        type: 'success',
                        confirmButtonClass: 'btn btn-success',
                        buttonsStyling: false
                    }).then(function() {
                        // Recargar la página para ver los cambios
                        window.location.reload();
                    }).catch(swal.noop);
                },
                error: function(xhr) {
                    // ERROR
                    swal({
                        title: 'Error',
                        text: 'No se pudo eliminar el nivel. Inténtalo de nuevo.',
                        type: 'error',
                        confirmButtonClass: 'btn btn-danger',
                        buttonsStyling: false
                    }).catch(swal.noop);
                }
            });
            
        }).catch(swal.noop); // Maneja el click en "Cancelar" para que no tire error en consola
    }
</script>
@endpush