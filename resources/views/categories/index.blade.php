@extends('layouts.app', [
    'title' => __('Gestión de Categorías'),
    'class' => '',
    'folderActive' => 'menu',
    'elementActive' => 'categories',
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
                                    <h3 class="mb-0">{{ __('Categorías del Menú') }}</h3>
                                    <p class="text-sm mb-0">
                                        {{ __('Organiza tu carta en secciones como "Entradas", "Platos Fuertes" o "Bebidas".') }}
                                    </p>
                                </div>
                                <div class="col-12 col-sm-4 text-sm-right mt-3 mt-sm-0">
                                    @php
                                        $restaurantId = session('active_restaurant_id');
                                        $canAddCategory =
                                            auth()->user()->subscribed('premium') ||
                                            \App\Category::where('restaurant_id', $restaurantId)->count() < 3;
                                    @endphp

                                    @if ($canAddCategory)
                                        <a href="{{ route('category.create') }}"
                                            class="btn btn-sm btn-primary btn-block d-sm-inline-block">{{ __('Agregar Categoría') }}</a>
                                        <a href=" {{ route('sort.index') }}"
                                            class="btn btn-sm btn-primary btn-block d-sm-inline-block">{{ __('Ordenar Categorías') }}</a>
                                    @else
                                        <a href="{{ route('checkout.premium') }}"
                                            class="btn btn-sm btn-warning btn-block d-sm-inline-block">
                                            <i class="ni ni-diamond"></i> {{ __('Premium para más Categorías') }}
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
                        <div id="toggle-feedback" class="col-12 mt-2" style="display:none;">
                            <div id="toggle-msg" class="alert mb-0"></div>
                        </div>

                        <div class="table-responsive py-4">
                            <table class="table align-items-center table-flush" id="datatable-categories">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">{{ __('Nombre') }}</th>
                                        <th scope="col">{{ __('Descripción') }}</th>
                                        <th scope="col">{{ __('Productos') }}</th>
                                        <th scope="col">{{ __('Fecha') }}</th>
                                        <th scope="col" class="text-center">{{ __('Activa') }}</th>
                                        <th scope="col" class="text-right nosort">{{ __('Acciones') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($categories as $category)
                                        <tr>
                                            <td>
                                                <span class="font-weight-bold">{{ $category->name }}</span>
                                            </td>
                                            <td>{{ $category->description ?? '—' }}</td>
                                            <td>
                                                <span class="badge badge-pill badge-info">
                                                    {{ $category->items_count }} {{ __('platillos') }}
                                                </span>
                                            </td>
                                            <td data-order="{{ $category->created_at->format('Y-m-d') }}">
                                                {{ $category->created_at->format('d/m/Y') }}
                                            </td>
                                            <td class="text-center">
                                                <input type="checkbox" class="category-toggle"
                                                    data-id="{{ $category->id }}"
                                                    {{ $category->is_active ? 'checked' : '' }}
                                                    style="width:18px; height:18px; cursor:pointer; accent-color:#2dce89;">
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
                                                            href="{{ route('category.edit', $category) }}">{{ __('Editar') }}</a>
                                                        <form action="{{ route('category.destroy', $category) }}"
                                                            method="post" style="display:inline;">
                                                            @csrf
                                                            @method('delete')
                                                            <button type="button" class="dropdown-item"
                                                                onclick="confirm('{{ __('¿Seguro que quieres borrar esta categoría? Los platillos asociados quedarán sin sección.') }}') ? this.parentElement.submit() : ''">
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
    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

    {{-- DataTables JS --}}
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#datatable-categories').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
                    emptyTable: 'Aún no tienes categorías. ¡Crea la primera para empezar a armar tu menú!'
                },
                pageLength: 10,
                order: [
                    [3, 'desc']
                ], // Ordenar por fecha desc por defecto
                columnDefs: [{
                        orderable: false,
                        targets: [4, 5]
                    } // Activa y Acciones no ordenables
                ],
                dom: '<"row mb-3"<"col-sm-6"l><"col-sm-6"f>>rt<"row mt-3"<"col-sm-6"i><"col-sm-6"p>>',
            });
        });

        // Toggle activa/inactiva
        document.querySelectorAll('.category-toggle').forEach(function(toggle) {
            toggle.addEventListener('change', function() {
                const id = this.dataset.id;
                const checked = this.checked;

                fetch(`/category/${id}/toggle`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(() => {
                        showToast(checked ? 'Categoría activada ✓' : 'Categoría desactivada ✓');
                    })
                    .catch(() => {
                        showToast('Error al actualizar', 'danger');
                    });
            });
        });

        function showToast(msg, type = 'success') {
            const feedback = document.getElementById('toggle-feedback');
            const msgEl = document.getElementById('toggle-msg');
            msgEl.className = `alert alert-${type} mb-0`;
            msgEl.textContent = msg;
            feedback.style.display = 'block';
            setTimeout(() => feedback.style.display = 'none', 2000);
        }
    </script>
@endpush
