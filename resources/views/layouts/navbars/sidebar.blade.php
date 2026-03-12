<div class="sidebar" data-color="brown" data-active-color="danger">
    <div class="logo">
        <a href="{{ route('home') }}" class="simple-text logo-mini">
            <div class="logo-image-small">
                <img src="{{ asset('img/logo-small.png') }}">
            </div>
        </a>
        <a href="{{ route('home') }}" class="simple-text logo-normal">
            {{ __('Menu Digital Pro') }}
        </a>
    </div>

    <div class="sidebar-wrapper">
        {{-- SECCIÓN DE USUARIO (TU CÓDIGO ORIGINAL) --}}
        <div class="user">
            <div class="photo">
                @if (isset(auth()->user()->picture))
                    <img src="{{ asset('storage/' . auth()->user()->picture) }}">
                @else
                    <img class="avatar border-gray" src="{{ asset('img/No Profile Picture.png') }}" alt="...">
                @endif
            </div>
            <div class="info">
                <a data-toggle="collapse" href="#collapseExample" class="collapsed">
                    <span>
                        {{ auth()->user()->name }}
                        <b class="caret"></b>
                    </span>
                </a>
                <div class="clearfix"></div>
                <div class="collapse {{ ($folderActive ?? '') == 'profile' ? 'show' : '' }}" id="collapseExample">
                    <ul class="nav">
                        <li class="{{ ($elementActive ?? '') == 'edit-profile' ? 'active' : '' }}">
                            <a href="{{ route('profile.edit') }}">
                                <span class="sidebar-mini-icon text-primary"><i class="nc-icon nc-single-02"></i></span>
                                <span class="sidebar-normal">{{ __('Mi Perfil') }}</span>
                            </a>
                        </li>
                        <li>
                            <form class="dropdown-item" action="{{ route('logout') }}" id="formLogOutSidebar"
                                method="POST" style="display: none;">
                                @csrf
                            </form>
                            <a onclick="document.getElementById('formLogOutSidebar').submit();"
                                style="cursor: pointer;">
                                <span class="sidebar-mini-icon text-danger"><i
                                        class="nc-icon nc-button-power"></i></span>
                                <span class="sidebar-normal text-danger">{{ __('Cerrar Sesión') }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- NUEVA SECCIÓN: SELECTOR DE CONTEXTO (MULTI-TENANT) --}}
        <div class="user-info px-4 mb-2 border-bottom pb-3">
            <p class="text-muted mb-1 uppercase font-weight-bold"
                style="font-size: 10px; opacity: 0.8; letter-spacing: 1px;">
                {{ __('NEGOCIO ACTIVO') }}
            </p>
            <div class="dropdown">
                <a class="btn btn-sm btn-outline-default dropdown-toggle w-100 text-left d-flex justify-content-between align-items-center"
                    href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                    style="border: 1px solid rgba(255,255,255,0.1); color: white; background: rgba(255,255,255,0.05); padding: 8px 12px;">
                    <span class="text-truncate" style="max-width: 140px;">
                        <i class="nc-icon nc-shop mr-1"></i>
                        {{ auth()->user()->restaurants->where('id', session('active_restaurant_id'))->first()->name ?? 'Seleccionar...' }}
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right w-100 shadow border-0">
                    <div class="dropdown-header">{{ __('Cambiar de Restaurante') }}</div>
                    @foreach (auth()->user()->restaurants as $res)
                        <a href="{{ route('restaurant.switch', $res->id) }}"
                            class="dropdown-item {{ session('active_restaurant_id') == $res->id ? 'active' : '' }}">
                            <span class="sidebar-mini-icon"><i class="nc-icon nc-shop"></i></span>
                            <span class="sidebar-normal">{{ $res->name }}</span>
                        </a>
                    @endforeach
                    <div class="dropdown-divider"></div>
                    @php
                        // Verificamos si tiene la suscripción o si aún no llega al límite de 1
                        $canAddRestaurant =
                            auth()->user()->subscribed('premium') || auth()->user()->restaurants()->count() < 1;
                    @endphp

                    {{-- Este va justo debajo de donde iteras tus restaurantes actuales en el sidebar --}}
                    @if ($canAddRestaurant)
                        <a href="{{ route('restaurant.create') }}" class="dropdown-item">
                            <span class="text-info">+ Agregar Nuevo</span>
                        </a>
                    @else
                        <a href="{{ route('checkout.premium') }}" class="dropdown-item">
                            <span class="text-warning"><i class="ni ni-diamond"></i> Mejorar a Premium</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <ul class="nav">
            {{-- DASHBOARD --}}
            <li class="{{ ($elementActive ?? '') == 'dashboard' ? 'active' : '' }}">
                <a href="{{ route('home') }}">
                    <i class="nc-icon nc-chart-bar-32"></i>
                    <p>{{ __('Dashboard') }}</p>
                </a>
            </li>

            {{-- GESTIÓN DEL MENÚ (REORGANIZADO) --}}
            <li class="{{ ($folderActive ?? '') == 'menu' ? 'active' : '' }}">
                <a data-toggle="collapse" href="#digitalMenu"
                    aria-expanded="{{ ($folderActive ?? '') == 'menu' ? 'true' : 'false' }}">
                    <i class="nc-icon nc-paper"></i>
                    <p>
                        {{ __('Menú Digital') }}
                        <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse {{ ($folderActive ?? '') == 'menu' ? 'show' : '' }}" id="digitalMenu">
                    <ul class="nav">
                        <li class="{{ ($elementActive ?? '') == 'categories' ? 'active' : '' }}">
                            <a href="{{ route('category.index') }}">
                                <span class="sidebar-mini-icon"><i class="nc-icon nc-bullet-list-67"></i></span>
                                <span class="sidebar-normal">{{ __('Categorías') }}</span>
                            </a>
                        </li>
                        <li class="{{ ($elementActive ?? '') == 'items' ? 'active' : '' }}">
                            <a href="{{ route('item.index') }}">
                                <span class="sidebar-mini-icon"><i class="nc-icon nc-single-copy-04"></i></span>
                                <span class="sidebar-normal">{{ __('Platillos / Productos') }}</span>
                            </a>
                        </li>
                        <li class="{{ ($elementActive ?? '') == 'sort' ? 'active' : '' }}">
                            <a href="{{ route('sort.index') }}">
                                <span class="sidebar-mini-icon"><i class="nc-icon nc-app"></i></span>
                                <span class="sidebar-normal">{{ __('Ordenar Menú') }}</span>
                            </a>
                        </li>
                        {{-- <li class="{{ ($elementActive ?? '') == 'tags' ? 'active' : '' }}">
                            <a href="{{ route('tag.index') }}">
                                <span class="sidebar-mini-icon"><i class="nc-icon nc-tag-content"></i></span>
                                <span class="sidebar-normal">{{ __('Etiquetas / Alérgenos') }}</span>
                            </a>
                        </li> --}}
                    </ul>
                </div>
            </li>
            @if (auth()->user()->subscribed('premium'))
                <hr class="my-3">
                <h6 class="navbar-heading text-muted">Suscripción</h6>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('billing.portal') }}">
                            {{-- Aquí está el cambio: nc-icon nc-credit-card --}}
                            <i class="nc-icon nc-credit-card text-primary"></i>
                            <span class="nav-link-text">Gestionar Facturación</span>
                        </a>
                    </li>
                </ul>
            @endif
            <hr class="my-3" style="border-top: 1px solid rgba(255,255,255,0.1);">

            {{-- ADMINISTRACIÓN --}}
            @if (Auth::user()->role_id == 1)
                <li class="{{ ($folderActive ?? '') == 'admin' ? 'active' : '' }}">
                    <a data-toggle="collapse" href="#adminPanel"
                        aria-expanded="{{ ($folderActive ?? '') == 'admin' ? 'true' : 'false' }}">
                        <i class="nc-icon nc-badge"></i>
                        <p>
                            {{ __('Admin') }}
                            <b class="caret"></b>
                        </p>
                    </a>
                    <div class="collapse {{ ($folderActive ?? '') == 'admin' ? 'show' : '' }}" id="adminPanel">
                        <ul class="nav">
                            <li class="{{ ($elementActive ?? '') == 'clients' ? 'active' : '' }}">
                                <a href="{{ route('admin.clients.index') }}">
                                    <span class="sidebar-mini-icon"><i class="nc-icon nc-single-02"></i></span>
                                    <span class="sidebar-normal">{{ __('Clientes') }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif
        </ul>
    </div>
</div>
