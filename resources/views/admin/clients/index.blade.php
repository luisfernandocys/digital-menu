@extends('layouts.app', [
    'title' => 'Clientes',
    'class' => '',
    'folderActive' => 'admin',
    'elementActive' => 'clients'
])

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
@endpush

@section('content')
<div class="content">
    <div class="container-fluid mt--6">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">Clientes</h3>
                                <p class="text-sm mb-0">Todos los clientes registrados en la plataforma.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-2">
                        @include('alerts.success')
                        @include('alerts.errors')
                    </div>

                    <div class="table-responsive py-4">
                        <table id="clients-table" class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Activo</th>
                                    <th scope="col">Restaurantes</th>
                                    <th scope="col">Platillos</th>
                                    <th scope="col">Categorías</th>
                                    <th scope="col">Plan</th>
                                    <th scope="col">Suscripción</th>
                                    <th scope="col">Fin de Trial</th>
                                    <th scope="col">Fin de Suscripción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($clients as $client)
                                    <tr>
                                        <td>{{ $client->name }}</td>
                                        <td>
                                            <a href="mailto:{{ $client->email }}">{{ $client->email }}</a>
                                        </td>
                                        <td data-order="{{ $client->is_active ? 1 : 0 }}">
                                            @if ($client->is_active)
                                                <span class="badge badge-success">Activo</span>
                                            @else
                                                <span class="badge badge-danger">Inactivo</span>
                                            @endif
                                        </td>
                                        <td>{{ $client->total_restaurants }}</td>
                                        <td>{{ $client->total_items }}</td>
                                        <td>{{ $client->total_categories }}</td>
                                        <td>
                                            @if (in_array($client->subscription_status, ['active', 'trialing']))
                                                <span class="badge badge-primary">Premium</span>
                                            @else
                                                <span class="badge badge-default">Free</span>
                                            @endif
                                        </td>
                                        <td data-order="{{ $client->subscription_status ?? 'z' }}">
                                            @if ($client->subscription_status === 'active')
                                                <span class="badge badge-success">Activo</span>
                                            @elseif ($client->subscription_status === 'trialing')
                                                <span class="badge badge-info">Trial</span>
                                            @else
                                                <span class="badge badge-secondary">Sin suscripción</span>
                                            @endif
                                        </td>
                                        <td data-order="{{ $client->premium_subscription?->trial_ends_at?->format('Y-m-d') ?? '0000-00-00' }}">
                                            {{ $client->premium_subscription?->trial_ends_at?->format('d/m/Y') ?? '—' }}
                                        </td>
                                        <td data-order="{{ $client->premium_subscription?->ends_at?->format('Y-m-d') ?? '0000-00-00' }}">
                                            {{ $client->premium_subscription?->ends_at?->format('d/m/Y') ?? '—' }}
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

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function () {
    $('#clients-table').DataTable({
        pageLength: 25,
        order: [[0, 'asc']],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
        },
        columnDefs: [
            { orderable: false, targets: [] }
        ],
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
    });
});
</script>
@endpush
