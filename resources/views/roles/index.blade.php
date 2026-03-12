@extends('layouts.app', [
    'title' => __('Role Management'),
    'class' => '',
    'folderActive' => 'laravel-examples',
    'elementActive' => 'role'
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
                                    <h3 class="mb-0">{{ __('Roles') }}</h3>
                                    <p class="text-sm mb-0">
                                        {{ __('Administra los roles y permisos del sistema.') }}
                                    </p>
                                </div>
                                <div class="col-4 text-right">
                                    <a href="{{ route('role.create') }}" class="btn btn-sm btn-primary">
                                        {{ __('Add Role') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 mt-2">
                            @include('alerts.success')
                            @include('alerts.errors')
                        </div>

                        <div class="table-responsive py-4" id="roles-table">
                            <table class="table table-flush" id="datatable-basic">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">{{ __('Name') }}</th>
                                        <th scope="col">{{ __('Description') }}</th>
                                        <th scope="col">{{ __('Creation date') }}</th>
                                        <th scope="col" class="text-right">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($roles as $role)
                                        <tr>
                                            <td>{{ $role->name }}</td>
                                            <td>{{ $role->description }}</td>
                                            <td>{{ $role->created_at->format('d/m/Y H:i') }}</td>
                                            <td class="text-right">
                                                <a href="{{ route('role.edit', $role) }}" class="btn btn-primary btn-sm btn-icon-only rounded-circle" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                @if($role->id > 3)
                                                    <form action="{{ route('role.destroy', $role) }}" method="post" class="d-inline">
                                                        @csrf
                                                        @method('delete')
                                                        
                                                        <button type="button" class="btn btn-danger btn-sm btn-icon-only rounded-circle" 
                                                                title="Eliminar"
                                                                onclick="confirm('¿Estás seguro de que quieres eliminar este rol?') ? this.parentElement.submit() : ''">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection