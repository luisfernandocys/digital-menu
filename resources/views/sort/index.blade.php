@extends('layouts.app', [
    'title' => __('Ordenar Menú'),
    'class' => '',
    'folderActive' => 'menu',
    'elementActive' => 'sort',
])

@section('content')
    <div class="content">
        <div class="container-fluid mt--6">
            <div class="row">
                <div class="col">

                    {{-- HEADER DE LA CARD --}}
                    <div class="card shadow">
                        <div class="card-header border-0">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h3 class="mb-0">
                                        <i class="nc-icon nc-app mr-2"></i>
                                        {{ __('Ordenar Menú') }}
                                    </h3>
                                    <p class="text-sm text-muted mb-0">
                                        {{ __('Arrastra las categorías y platillos para cambiar el orden en tu menú digital. Se guarda automáticamente.') }}
                                    </p>
                                </div>
                                <div class="col-auto">
                                    {{-- Indicador de estado --}}
                                    <span id="save-status" class="badge badge-pill badge-success"
                                        style="display:none; font-size:.75rem; padding:.4em .8em;">
                                        <i class="ni ni-check-bold mr-1"></i> Guardado
                                    </span>
                                    <span id="save-error" class="badge badge-pill badge-danger"
                                        style="display:none; font-size:.75rem; padding:.4em .8em;">
                                        <i class="ni ni-fat-remove mr-1"></i> Error al guardar
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body pt-2 pb-4">

                            @if ($categories->isEmpty())
                                <div class="text-center text-muted py-5">
                                    <i class="nc-icon nc-paper" style="font-size:3rem;"></i>
                                    <p class="mt-3">{{ __('Aún no tienes categorías. Crea la primera para empezar.') }}
                                    </p>
                                    <a href="{{ route('category.create') }}" class="btn btn-primary btn-sm mt-2">
                                        {{ __('Crear categoría') }}
                                    </a>
                                </div>
                            @else
                                {{-- INSTRUCCIÓN VISUAL --}}
                                <div class="alert alert-light border mb-4" role="alert"
                                    style="border-left:4px solid #11cdef !important;">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="ni ni-curved-next text-info mr-2" style="font-size:1.2rem;"></i>
                                        <span class="text-sm text-dark">
                                            <strong>Cómo ordenar:</strong>
                                            Arrastra el ícono <span class="badge badge-secondary mx-1 text-dark">⠿</span>
                                            para mover.
                                            Las <strong>categorías</strong> definen el orden de las secciones.
                                            Los <strong>platillos</strong> se ordenan dentro de cada sección.
                                        </span>
                                    </div>
                                </div>

                                {{-- LISTA DE CATEGORÍAS (drag) --}}
                                <ul id="categories-sortable" class="list-unstyled mb-0" style="min-height:40px;">

                                    @foreach ($categories as $category)
                                        <li class="sort-category-item mb-3" data-id="{{ $category->id }}">

                                            {{-- CABECERA DE CATEGORÍA --}}
                                            <div class="card border shadow-sm mb-0"
                                                style="border-left:4px solid #11cdef !important;">
                                                <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between"
                                                    style="background:#f8f9fe; cursor:default;">
                                                    <div class="d-flex align-items-center">
                                                        {{-- Handle drag categoría --}}
                                                        <span class="drag-handle text-muted mr-3"
                                                            style="cursor:grab; font-size:1.3rem; line-height:1; user-select:none;"
                                                            title="Arrastra para reordenar">
                                                            ⠿
                                                        </span>
                                                        <div>
                                                            <span
                                                                class="font-weight-bold text-dark">{{ $category->name }}</span>
                                                            <span class="badge badge-pill badge-info ml-2"
                                                                style="font-size:.7rem;">
                                                                {{ $category->items->count() }} platillos
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        {{-- Toggle para ver/ocultar platillos --}}
                                                        {{-- <button class="btn btn-sm btn-link text-muted p-0 toggle-items"
                                                            data-category="{{ $category->id }}" title="Ver platillos">
                                                            <i class="ni ni-bold-down" style="font-size:.8rem;"></i>
                                                        </button> --}}
                                                        <button class="btn-pill-minimal toggle-items mr-3"
                                                            data-category="{{ $category->id }}">
                                                            <i class="ni ni-bold-down mr-1"></i>
                                                            <span>{{ __('Ver platillos') }}</span>
                                                        </button>
                                                        <a href="{{ route('category.edit', $category) }}"
                                                            class="btn btn-sm btn-link text-muted p-0 ml-2"
                                                            title="Editar categoría">
                                                            <i class="ni ni-settings" style="font-size:.8rem;"></i>
                                                        </a>
                                                    </div>
                                                </div>

                                                {{-- LISTA DE ITEMS (anidada, oculta por default) --}}
                                                <div class="items-wrapper" id="items-wrapper-{{ $category->id }}"
                                                    style="display:none;">
                                                    @if ($category->items->isEmpty())
                                                        <div class="px-4 py-3 text-muted text-sm text-center">
                                                            <i class="ni ni-fat-add mr-1"></i>
                                                            Esta categoría no tiene platillos aún.
                                                            <a href="{{ route('item.create') }}" class="ml-1">Agregar
                                                                uno</a>
                                                        </div>
                                                    @else
                                                        <ul class="items-sortable list-unstyled mb-0 px-3 py-2"
                                                            data-category="{{ $category->id }}" style="min-height:20px;">
                                                            @foreach ($category->items as $item)
                                                                <li class="sort-item-row d-flex align-items-center py-2 px-2 rounded mb-1"
                                                                    data-id="{{ $item->id }}"
                                                                    style="background:#fff; border:1px solid #e9ecef; cursor:default;">
                                                                    {{-- Handle drag item --}}
                                                                    <span class="drag-handle text-muted mr-3"
                                                                        style="cursor:grab; font-size:1.1rem; user-select:none; line-height:1;">
                                                                        ⠿
                                                                    </span>
                                                                    {{-- Foto miniatura --}}
                                                                    @if ($item->picture)
                                                                        <img src="{{ asset('storage/' . $item->picture) }}"
                                                                            alt="{{ $item->name }}" class="rounded mr-3"
                                                                            style="width:40px;height:40px;object-fit:cover;flex-shrink:0;"
                                                                            onerror="this.style.display='none'">
                                                                    @else
                                                                        <div class="mr-3 rounded d-flex align-items-center justify-content-center text-muted"
                                                                            style="width:40px;height:40px;background:#f0f0f0;flex-shrink:0;font-size:1.1rem;">
                                                                            🍽
                                                                        </div>
                                                                    @endif
                                                                    {{-- Nombre y precio --}}
                                                                    <div class="flex-grow-1 mr-2">
                                                                        <span class="font-weight-600 text-dark"
                                                                            style="font-size:.875rem;">
                                                                            {{ $item->name }}
                                                                        </span>
                                                                        @if (!$item->is_available)
                                                                            <span
                                                                                class="badge badge-pill badge-warning ml-1"
                                                                                style="font-size:.65rem;">Sin stock</span>
                                                                        @endif
                                                                        @if ($item->is_featured)
                                                                            <span
                                                                                class="badge badge-pill badge-success ml-1"
                                                                                style="font-size:.65rem;">⭐ Destacado</span>
                                                                        @endif
                                                                    </div>
                                                                    <span class="text-muted text-sm ml-auto"
                                                                        style="white-space:nowrap;">
                                                                        ${{ number_format($item->price, 2) }}
                                                                    </span>
                                                                    <a href="{{ route('item.edit', $item) }}"
                                                                        class="btn btn-sm btn-link text-muted p-0 ml-2"
                                                                        title="Editar">
                                                                        <i class="ni ni-settings"
                                                                            style="font-size:.75rem;"></i>
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </div>
                                            </div>

                                        </li>
                                    @endforeach

                                </ul>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- SortableJS — sin npm, sin compilar, CDN directo --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

    <script>
        const CSRF = '{{ csrf_token() }}'
        const URL_CATS = '{{ route('sort.categories') }}'
        const URL_ITEMS = '{{ route('sort.items') }}'

        // ─── FEEDBACK VISUAL ──────────────────────────────────────────
        let feedbackTimer = null

        function showStatus(type) {
            const ok = document.getElementById('save-status')
            const err = document.getElementById('save-error')
            ok.style.display = 'none'
            err.style.display = 'none'
            if (type === 'ok') ok.style.display = 'inline-block'
            if (type === 'err') err.style.display = 'inline-block'
            clearTimeout(feedbackTimer)
            feedbackTimer = setTimeout(() => {
                ok.style.display = 'none'
                err.style.display = 'none'
            }, 2500)
        }

        // ─── POST GENÉRICO ────────────────────────────────────────────
        async function postOrder(url, body) {
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(body),
                })
                showStatus(res.ok ? 'ok' : 'err')
            } catch (e) {
                showStatus('err')
            }
        }

        // ─── SORTABLE CATEGORÍAS ──────────────────────────────────────
        const catList = document.getElementById('categories-sortable')
        if (catList) {
            Sortable.create(catList, {
                handle: '.drag-handle', // solo arrastra desde el ícono ⠿
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd() {
                    const ids = [...catList.querySelectorAll('.sort-category-item')]
                        .map(el => parseInt(el.dataset.id))
                    postOrder(URL_CATS, {
                        ids
                    })
                }
            })
        }

        // ─── SORTABLE ITEMS (uno por cada categoría) ──────────────────
        document.querySelectorAll('.items-sortable').forEach(list => {
            const categoryId = parseInt(list.dataset.category)
            Sortable.create(list, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd() {
                    const ids = [...list.querySelectorAll('.sort-item-row')]
                        .map(el => parseInt(el.dataset.id))
                    postOrder(URL_ITEMS, {
                        ids,
                        category_id: categoryId
                    })
                }
            })
        })

        // ─── TOGGLE PARA VER/OCULTAR PLATILLOS ────────────────────────
        /* document.querySelectorAll('.toggle-items').forEach(btn => {
             btn.addEventListener('click', () => {
                 const catId = btn.dataset.category
                 const wrapper = document.getElementById('items-wrapper-' + catId)
                 const icon = btn.querySelector('i')
                 const open = wrapper.style.display === 'none'
                 wrapper.style.display = open ? 'block' : 'none'
                 icon.classList.toggle('ni-bold-down', !open)
                 icon.classList.toggle('ni-bold-up', open)
             })
         })*/
        document.querySelectorAll('.toggle-items').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const catId = this.dataset.category;
                const wrapper = document.getElementById('items-wrapper-' + catId);
                const icon = this.querySelector('i');
                const span = this.querySelector('span');

                const isOpening = wrapper.style.display === 'none';

                // Animación de despliegue
                wrapper.style.display = isOpening ? 'block' : 'none';

                // Cambiar texto e icono según el estado
                if (isOpening) {
                    icon.style.transform = 'rotate(180deg)';
                    span.innerText = '{{ __('Ocultar') }}';
                    this.style.color = '#11cdef';
                    this.style.borderColor = '#11cdef';
                } else {
                    icon.style.transform = 'rotate(0deg)';
                    span.innerText = '{{ __('Ver platillos') }}';
                }
            });
        });
    </script>

    <style>
        /* Estilo del elemento mientras se arrastra */
        .sortable-ghost {
            opacity: .4;
            background: #e8f4f8 !important;
            border: 2px dashed #11cdef !important;
        }

        /* Cursor mientras arrastra */
        .drag-handle:active {
            cursor: grabbing;
        }

        /* Hover sutil en items */
        .sort-item-row:hover {
            background: #f8f9fe !important;
        }

        /* Hover sutil en categorías */
        .sort-category-item>.card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, .1) !important;
        }

        /* Estado inicial del botón */
        .btn-pill-minimal {
            background: transparent;
            border: 1px solid #e9ecef;
            color: #8898aa;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            outline: none !important;
        }

        /* Cuando el mouse entra a la CABECERA de la categoría */
        .card-header:hover .btn-pill-minimal {
            border-color: #11cdef;
            color: #11cdef;
            background: rgba(17, 205, 239, 0.05);
        }

        /* Efecto cuando el botón está activo/clicado */
        .btn-pill-minimal:active {
            transform: scale(0.95);
        }

        /* Evita que el texto se mueva raro con el icono */
        .btn-pill-minimal i {
            transition: transform 0.3s ease;
        }
    </style>
@endpush
