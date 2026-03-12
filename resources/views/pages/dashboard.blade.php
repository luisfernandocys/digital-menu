@extends('layouts.app', [
    'class' => '',
    'folderActive' => '',
    'elementActive' => 'dashboard',
])

@section('content')
    <div class="content">
        @include('alerts.warning')
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                @if (!auth()->user()->subscribed('premium'))
                    <div class="alert alert-info alert-dismissible fade show mt-4" role="alert">
                        <span class="alert-icon"><i class="ni ni-spaceship"></i></span>
                        <span class="alert-text">
                            <strong>¡Estás en el Plan Free!</strong> Tienes un límite de 1 restaurante y menús reducidos.
                        </span>
                        <a href="{{ route('checkout.premium') }}" class="btn btn-white btn-sm ml-3 text-info">
                            Mejorar a Premium
                        </a>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>

        {{-- CARD PRINCIPAL: Info + QR --}}

        {{-- CARD PRINCIPAL: Info + QR --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body py-4">

                        {{-- MÓVIL: todo apilado y centrado --}}
                        <div class="d-flex d-md-none flex-column align-items-center text-center">
                            {{-- Logo --}}
                            @if ($restaurant->logo)
                                <img src="{{ asset('storage/' . $restaurant->logo) }}" class="rounded shadow-sm mb-3"
                                    style="width:80px;height:80px;object-fit:cover;border:2px solid #eee;">
                            @else
                                <div class="rounded shadow-sm bg-light d-flex align-items-center justify-content-center mb-3"
                                    style="width:80px;height:80px;border:2px solid #eee;">
                                    <i class="nc-icon nc-image text-muted" style="font-size:28px;"></i>
                                </div>
                            @endif

                            {{-- Nombre --}}
                            <h4 class="mb-2" style="font-weight:700;font-size:1.3rem;">{{ $restaurant->name }}</h4>

                            {{-- Redes --}}
                            <div class="d-flex flex-wrap justify-content-center mb-2" style="gap:6px;">
                                @php
                                    $redes = [
                                        'instagram' => [
                                            'color' => '#E1306C',
                                            'url' => 'https://instagram.com/',
                                            'svg' =>
                                                'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z',
                                        ],
                                        'facebook' => [
                                            'color' => '#1877F2',
                                            'url' => 'https://facebook.com/',
                                            'svg' =>
                                                'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
                                        ],
                                        'tiktok' => [
                                            'color' => '#010101',
                                            'url' => 'https://tiktok.com/@',
                                            'svg' =>
                                                'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z',
                                        ],
                                    ];
                                @endphp
                                @foreach ($redes as $key => $red)
                                    @if ($restaurant->$key)
                                        <a href="{{ $red['url'] }}{{ $restaurant->$key }}" target="_blank"
                                            class="btn-outline-secondary px-2 py-1"
                                            style="border-radius:50px;font-size:11px;line-height:1;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                fill="{{ $red['color'] }}" viewBox="0 0 24 24"
                                                style="vertical-align:middle;">
                                                <path d="{{ $red['svg'] }}" />
                                            </svg>
                                            <span class="ml-1">{{ $restaurant->$key }}</span>
                                        </a>
                                    @else
                                        <span style="opacity:.3;line-height:1;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                fill="#999" viewBox="0 0 24 24">
                                                <path d="{{ $red['svg'] }}" />
                                            </svg>
                                        </span>
                                    @endif
                                @endforeach
                            </div>

                            {{-- Badges --}}
                            <div class="d-flex justify-content-center mb-3" style="gap:6px;">
                                @if (auth()->user()->subscribed('premium'))
                                    <span class="badge badge-pill"
                                        style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;font-size:10px;">⭐
                                        Premium</span>
                                @else
                                    <span class="badge badge-pill badge-secondary" style="font-size:10px;">Free</span>
                                @endif
                                @php $template = $restaurant->settings['template'] ?? 'minimalista'; @endphp
                                <span class="badge badge-pill badge-light border text-red" style="font-size:10px;">🎨
                                    {{ ucfirst($template) }}</span>
                            </div>

                            {{-- QR --}}
                            <div class="p-2 border rounded" style="background:#fafafa;">
                                <img src="{{ url('/qr/' . $restaurant->slug) }}" alt="QR Menú"
                                    style="width:140px;height:140px;display:block;margin:0 auto;">
                                <p class="text-muted mb-2 mt-1" style="font-size:10px;">Escanea para ver el menú</p>
                                <a href="{{ env('FRONT_URL') }}menu/{{ $restaurant->slug }}" target="_blank"
                                    class="btn btn-sm btn-primary btn-round btn-block" style="font-size:11px;">
                                    <i class="nc-icon nc-tap-01 mr-1"></i> Ver menú
                                </a>
                                <a href="{{ url('/qr/' . $restaurant->slug) }}" target="_blank"
                                    class="btn btn-sm btn-outline-secondary btn-round btn-block" style="font-size:11px;">
                                    <i class="nc-icon nc-cloud-download-93 mr-1"></i> Descargar QR
                                </a>
                            </div>
                        </div>

                        {{-- DESKTOP: fila horizontal --}}
                        <div class="d-none d-md-flex align-items-center">
                            {{-- Logo --}}
                            <div class="mr-3">
                                @if ($restaurant->logo)
                                    <img src="{{ asset('storage/' . $restaurant->logo) }}" class="rounded shadow-sm"
                                        style="width:80px;height:80px;object-fit:cover;border:2px solid #eee;">
                                @else
                                    <div class="rounded shadow-sm bg-light d-flex align-items-center justify-content-center"
                                        style="width:80px;height:80px;border:2px solid #eee;">
                                        <i class="nc-icon nc-image text-muted" style="font-size:28px;"></i>
                                    </div>
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-1" style="gap:8px;">
                                    <h4 class="mb-0" style="font-weight:700;font-size:1.3rem;">{{ $restaurant->name }}
                                    </h4>
                                    @if (auth()->user()->subscribed('premium'))
                                        <span class="badge badge-pill"
                                            style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;font-size:10px;">⭐
                                            Premium</span>
                                    @else
                                        <span class="badge badge-pill badge-secondary" style="font-size:10px;">Free</span>
                                    @endif
                                    <span class="badge badge-pill badge-light border text-red" style="font-size:10px;">🎨
                                        {{ ucfirst($template) }}</span>
                                </div>

                                <p class="text-muted mb-1">
                                    <i class="nc-icon nc-link-72 mr-1"></i>
                                    <small>URL: <a href="{{ env('FRONT_URL') }}menu/{{ $restaurant->slug }}"
                                            target="_blank">digitalmenu.mx/menu/{{ $restaurant->slug }}</a></small>
                                </p>

                                @if ($restaurant->address || $restaurant->phone)
                                    <p class="text-muted mb-1">
                                        @if ($restaurant->address)
                                            <small><i class="nc-icon nc-pin-3 mr-1"></i>{{ $restaurant->address }}</small>
                                        @endif
                                        @if ($restaurant->address && $restaurant->phone)
                                            <span class="mx-1">·</span>
                                        @endif
                                        @if ($restaurant->phone)
                                            <small><i class="nc-icon nc-mobile mr-1"></i>{{ $restaurant->phone }}</small>
                                        @endif
                                    </p>
                                @endif

                                <div class="mt-2 d-flex flex-wrap align-items-center" style="gap:6px;">
                                    @foreach ($redes as $key => $red)
                                        @if ($restaurant->$key)
                                            <a href="{{ $red['url'] }}{{ $restaurant->$key }}" target="_blank"
                                                class="btn-outline-secondary px-2 py-1"
                                                style="border-radius:50px;font-size:11px;line-height:1;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                    fill="{{ $red['color'] }}" viewBox="0 0 24 24"
                                                    style="vertical-align:middle;">
                                                    <path d="{{ $red['svg'] }}" />
                                                </svg>
                                                <span class="ml-1">{{ $restaurant->$key }}</span>
                                            </a>
                                        @else
                                            <span style="opacity:.3;line-height:1;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#999" viewBox="0 0 24 24">
                                                    <path d="{{ $red['svg'] }}" />
                                                </svg>
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            {{-- QR --}}
                            <div class="ml-3 text-center">
                                <div class="p-2 border rounded" style="background:#fafafa;">
                                    <img src="{{ url('/qr/' . $restaurant->slug) }}" alt="QR Menú"
                                        style="width:110px;height:110px;display:block;margin:0 auto;">
                                    <p class="text-muted mb-2 mt-1" style="font-size:10px;">Escanea para ver el menú</p>
                                    <a href="{{ env('FRONT_URL') }}menu/{{ $restaurant->slug }}" target="_blank"
                                        class="btn btn-sm btn-primary btn-round btn-block" style="font-size:11px;">
                                        <i class="nc-icon nc-tap-01 mr-1"></i> Ver menú
                                    </a>
                                    <a href="{{ url('/qr/' . $restaurant->slug) }}" target="_blank"
                                        class="btn btn-sm btn-outline-secondary btn-round btn-block"
                                        style="font-size:11px;">
                                        <i class="nc-icon nc-cloud-download-93 mr-1"></i> Descargar QR
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        {{-- 3 ACCIONES RÁPIDAS --}}
        <div class="row">
            {{-- Card 1: Configurar Restaurante --}}
            <div class="col-md-4">
                <a href="{{ route('restaurant.edit', $restaurant) }}" class="text-decoration-none">
                    <div class="card text-center py-4"
                        style="cursor:pointer; transition: transform .15s, box-shadow .15s; border-radius: 12px;"
                        onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.12)'"
                        onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <div class="card-body">
                            <div class="mb-3"
                                style="width:64px;height:64px;border-radius:16px;background:linear-gradient(135deg,#667eea,#764ba2);display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                <i class="nc-icon nc-settings-gear-65 text-white" style="font-size:28px;"></i>
                            </div>
                            <h5 class="font-weight-bold mb-1">Configura tu Restaurante</h5>
                            <p class="text-muted mb-0" style="font-size:13px;">Nombre, logo, redes sociales y más</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Card 2: Categorías --}}
            <div class="col-md-4">
                <a href="{{ route('category.index') }}" class="text-decoration-none">
                    <div class="card text-center py-4"
                        style="cursor:pointer; transition: transform .15s, box-shadow .15s; border-radius: 12px;"
                        onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.12)'"
                        onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <div class="card-body">
                            <div class="mb-3"
                                style="width:64px;height:64px;border-radius:16px;background:linear-gradient(135deg,#11998e,#38ef7d);display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                <i class="nc-icon nc-bullet-list-67 text-white" style="font-size:28px;"></i>
                            </div>
                            <h5 class="font-weight-bold mb-1">Categorías</h5>
                            <p class="text-muted mb-0" style="font-size:13px;">Organiza tu menú por secciones</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Card 3: Platillos --}}
            <div class="col-md-4">
                <a href="{{ route('item.index') }}" class="text-decoration-none">
                    <div class="card text-center py-4"
                        style="cursor:pointer; transition: transform .15s, box-shadow .15s; border-radius: 12px;"
                        onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.12)'"
                        onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <div class="card-body">
                            <div class="mb-3"
                                style="width:64px;height:64px;border-radius:16px;background:linear-gradient(135deg,#f7971e,#ffd200);display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                <i class="nc-icon nc-tag-content text-white" style="font-size:28px;"></i>
                            </div>
                            <h5 class="font-weight-bold mb-1">Platillos</h5>
                            <p class="text-muted mb-0" style="font-size:13px;">Fotos, precios y descripciones</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        {{-- MÉTRICAS --}}
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5 col-md-4">
                                <div class="icon-big text-center icon-warning">
                                    <i class="nc-icon nc-bullet-list-67 text-warning"></i>
                                </div>
                            </div>
                            <div class="col-7 col-md-8">
                                <div class="numbers">
                                    <p class="card-category">{{ __('Categorías') }}</p>
                                    <p class="card-title">{{ $categoriesCount }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-refresh"></i> {{ __('Secciones activas') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5 col-md-4">
                                <div class="icon-big text-center icon-warning">
                                    <i class="nc-icon nc-tile-56 text-success"></i>
                                </div>
                            </div>
                            <div class="col-7 col-md-8">
                                <div class="numbers">
                                    <p class="card-category">{{ __('Platillos') }}</p>
                                    <p class="card-title">{{ $itemsCount }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-cutlery"></i> {{ __('En el menú digital') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5 col-md-4">
                                <div class="icon-big text-center icon-warning">
                                    <i class="nc-icon nc-watch-time text-red"></i>
                                </div>
                            </div>
                            <div class="col-7 col-md-8">
                                <div class="numbers">
                                    <p class="card-category">{{ __('Vistas QR') }}</p>
                                    <p class="card-title">{{ $restaurant->qr_scans }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-eye"></i> {{ __('Escaneos totales') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5 col-md-4">
                                <div class="icon-big text-center icon-warning">
                                    <i class="nc-icon nc-shop text-primary"></i>
                                </div>
                            </div>
                            <div class="col-7 col-md-8">
                                <div class="numbers">
                                    <p class="card-category">{{ __('Restaurantes') }}</p>
                                    <p class="card-title">{{ auth()->user()->restaurants->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <hr>
                        <div class="stats">
                            <i class="fa fa-check text-success"></i> {{ __('Restaurantes administrados') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
