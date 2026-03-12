@extends('layouts.app', [
    'title' => __('Gestión de Platillos'),
    'class' => '',
    'folderActive' => 'menu',
    'elementActive' => 'items',
])

@section('content')
    <div class="content">
        <div class="container-fluid mt--6">
            <div class="row">
                <div class="col">
                    <div class="card shadow">
                        <div class="card-header border-0">
                            <div class="row align-items-center">
                                <div class="col-12 col-sm-8">
                                    <h3 class="mb-0">{{ __('Platillos del Menú') }}</h3>
                                    <p class="text-sm mb-0">
                                        {{ __('Administra los precios, disponibilidad y fotos de tus productos.') }}
                                    </p>
                                </div>
                                <div class="col-12 col-sm-4 text-sm-right mt-3 mt-sm-0">
                                    @php
                                        $restaurantId = session('active_restaurant_id');
                                        $canAddItem =
                                            auth()->user()->subscribed('premium') ||
                                            \App\Item::where('restaurant_id', $restaurantId)->count() < 15;
                                    @endphp

                                    @if ($canAddItem)
                                        <a href="{{ route('item.create') }}"
                                            class="btn btn-sm btn-primary btn-block d-sm-inline-block">{{ __('Agregar Platillo') }}</a>
                                        <a href=" {{ route('sort.index') }}"
                                            class="btn btn-sm btn-primary btn-block d-sm-inline-block">{{ __('Ordenar Platillos') }}</a>
                                    @else
                                        <a href="{{ route('checkout.premium') }}"
                                            class="btn btn-sm btn-warning btn-block d-sm-inline-block">
                                            <i class="ni ni-diamond"></i> {{ __('Premium para más Platillos') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            @include('alerts.success')
                            @include('alerts.warning')
                            @include('alerts.errors')
                        </div>

                        <div class="table-responsive py-4">
                            <table class="table align-items-center table-flush" id="datatable-items">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">{{ __('Imagen') }}</th>
                                        <th scope="col">{{ __('Nombre') }}</th>
                                        <th scope="col">{{ __('Categoría') }}</th>
                                        <th scope="col">{{ __('Precio') }}</th>
                                        <th scope="col">{{ __('Estado') }}</th>
                                        <th scope="col" class="text-center">{{ __('Destacado') }}</th>
                                        <th scope="col" class="text-right">{{ __('Acciones') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($items as $item)
                                        <tr>
                                            <td>
                                                <img src="{{ $item->picture ? asset('storage/' . $item->picture) : asset('img/no-image.png') }}"
                                                    alt="{{ $item->name }}" class="rounded shadow-sm"
                                                    style="width: 45px; height: 45px; object-fit: cover; border: 1px solid #e9ecef;">
                                            </td>
                                            <td>
                                                <span class="font-weight-bold mb-0">{{ $item->name }}</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-dot mr-4 badge-warning">
                                                    <i class="bg-info"></i>
                                                    {{ $item->category->name ?? 'Sin categoría' }}
                                                </span>
                                            </td>
                                            {{-- data-order para ordenar numéricamente --}}
                                            <td data-order="{{ $item->price }}" class="font-weight-bold text-dark">
                                                ${{ number_format($item->price, 2) }}
                                            </td>
                                            <td>
                                                @if ($item->is_available)
                                                    <span
                                                        class="badge badge-pill badge-success">{{ __('Disponible') }}</span>
                                                @else
                                                    <span class="badge badge-pill badge-danger">{{ __('Agotado') }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($item->is_featured)
                                                    <i class="fas fa-star text-warning" style="font-size: 1.1rem;"
                                                        data-toggle="tooltip" title="Platillo Destacado"></i>
                                                @else
                                                    <i class="far fa-star text-muted"
                                                        style="font-size: 1.1rem; opacity: 0.3;"></i>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <div class="dropdown">
                                                    <a class="btn btn-sm btn-icon-only text-light" href="#"
                                                        role="button" data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false">
                                                        <i class="nc-icon nc-bullet-list-67"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                        <a class="dropdown-item"
                                                            href="{{ route('item.edit', $item) }}">{{ __('Editar platillo') }}</a>
                                                        <div class="dropdown-divider"></div>
                                                        <form action="{{ route('item.destroy', $item) }}" method="post">
                                                            @csrf
                                                            @method('delete')
                                                            <button type="button" class="dropdown-item text-danger"
                                                                onclick="confirm('{{ __('¿Seguro que quieres eliminar este platillo?') }}') ? this.parentElement.submit() : ''">
                                                                {{ __('Eliminar') }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#datatable-items').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                    emptyTable: 'Aún no tienes categorías. ¡Crea la primera para empezar a armar tu menú!'
                },
                pageLength: 15,
                order: [
                    [1, 'asc']
                ], // Ordenar por nombre asc por defecto
                columnDefs: [{
                        orderable: false,
                        targets: [0, 5, 6]
                    }, // Imagen, Destacado, Acciones
                    {
                        searchable: false,
                        targets: [0, 5, 6]
                    },
                ],
                dom: '<"row mb-3"<"col-sm-6"l><"col-sm-6"f>>rt<"row mt-3"<"col-sm-6"i><"col-sm-6"p>>',
            });
        });
    </script>
@endpush
