@csrf

<div class="pl-lg-4">
    {{-- Campo Slug --}}
    @if (isset($restaurant))
        <div class="form-group">
            <label class="form-control-label" for="input-slug">{{ __('Enlace del Menú (Slug)') }}</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="nc-icon nc-link-72"></i></span>
                </div>
                <input type="text" id="input-slug" class="form-control" value="{{ $restaurant->slug }}" readonly
                    style="background-color: #f4f5f7; cursor: not-allowed;"
                    title="{{ __('El slug no puede ser modificado para proteger tus códigos QR') }}">
            </div>
            <small class="text-muted">
                {{ __('Este es tu identificador único. No se puede cambiar para que tus códigos QR impresos sigan funcionando siempre.') }}
            </small>
        </div>
    @endif

    {{-- Nombre --}}
    <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
        <label class="form-control-label" for="input-name">{{ __('Nombre del Restaurante') }}</label>
        <input type="text" name="name" id="input-name"
            class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}"
            placeholder="{{ __('Ej: La Parrilla de Fer') }}" value="{{ old('name', $restaurant->name ?? '') }}" required
            autofocus>
        @include('alerts.feedback', ['field' => 'name'])
    </div>

    {{-- Descripción --}}
    <div class="form-group{{ $errors->has('description') ? ' has-danger' : '' }}">
        <label class="form-control-label" for="input-description">{{ __('Descripción') }}</label>
        <textarea name="description" id="input-description" rows="3"
            class="form-control{{ $errors->has('description') ? ' is-invalid' : '' }}"
            placeholder="{{ __('Cuéntanos un poco sobre este concepto...') }}">{{ old('description', $restaurant->description ?? '') }}</textarea>
        @include('alerts.feedback', ['field' => 'description'])
    </div>

    {{-- Dirección y Teléfono --}}
    <div class="row">
        <div class="col-md-8">
            <div class="form-group{{ $errors->has('address') ? ' has-danger' : '' }}">
                <label class="form-control-label" for="input-address">{{ __('Dirección') }}</label>
                <input type="text" name="address" id="input-address"
                    class="form-control{{ $errors->has('address') ? ' is-invalid' : '' }}"
                    placeholder="{{ __('Calle, Colonia, Ciudad') }}"
                    value="{{ old('address', $restaurant->address ?? '') }}">
                @include('alerts.feedback', ['field' => 'address'])
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group{{ $errors->has('phone') ? ' has-danger' : '' }}">
                <label class="form-control-label" for="input-phone">{{ __('Teléfono / WhatsApp') }}</label>
                <input type="text" name="phone" id="input-phone"
                    class="form-control{{ $errors->has('phone') ? ' is-invalid' : '' }}" placeholder="55 1234 5678"
                    value="{{ old('phone', $restaurant->phone ?? '') }}">
                @include('alerts.feedback', ['field' => 'phone'])
            </div>
        </div>
    </div>

    {{-- Logo --}}
    <div class="form-group{{ $errors->has('logo') ? ' has-danger' : '' }}">
        <label class="form-control-label">{{ __('Logo del Restaurante') }}</label>

        {{-- Preview: logo actual o placeholder --}}
        <div class="mb-3 d-flex align-items-center" style="gap: 16px;">
            <img id="logo-preview"
                src="{{ isset($restaurant) && $restaurant->logo ? asset('storage/' . $restaurant->logo) : '' }}"
                alt="Preview logo"
                style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px; border: 2px solid #eee; background: #f4f5f7; display: {{ isset($restaurant) && $restaurant->logo ? 'block' : 'none' }};">

            {{-- Placeholder cuando no hay imagen --}}
            <div id="logo-placeholder"
                style="width: 100px; height: 100px; border-radius: 10px; border: 2px dashed #ccc; background: #f4f5f7; display: {{ isset($restaurant) && $restaurant->logo ? 'none' : 'flex' }}; align-items: center; justify-content: center; flex-direction: column; color: #aaa;">
                <i class="nc-icon nc-image" style="font-size: 28px;"></i>
                <small style="font-size: 10px; margin-top: 4px;">Sin logo</small>
            </div>

            <div>
                @if (isset($restaurant) && $restaurant->logo)
                    <small class="d-block text-muted mb-1">{{ __('Logo actual') }}</small>
                @endif
                <small class="d-block text-muted" id="logo-filename">{{ __('Ningún archivo seleccionado') }}</small>
            </div>
        </div>

        <div class="custom-file">
            <input type="file" name="logo"
                class="custom-file-input{{ $errors->has('logo') ? ' is-invalid' : '' }}" id="customFileLogo"
                accept="image/*">
            <label class="custom-file-label" for="customFileLogo">{{ __('Seleccionar archivo') }}</label>
        </div>
        @include('alerts.feedback', ['field' => 'logo'])
    </div>

    {{-- Redes Sociales --}}
    <hr class="my-3">
    <h6 class="heading-small text-muted mb-3">{{ __('Redes Sociales') }}</h6>
    <p class="text-sm text-muted mb-3">
        {{ __('Solo escribe tu usuario, sin @. El sistema genera el enlace automáticamente.') }}
    </p>

    <div class="row">
        {{-- Instagram --}}
        <div class="col-md-4">
            <div class="form-group{{ $errors->has('instagram') ? ' has-danger' : '' }}">
                <label class="form-control-label" for="input-instagram">Instagram</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" style="background:#E1306C; border-color:#E1306C;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white"
                                viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                        </span>
                    </div>
                    <input type="text" name="instagram" id="input-instagram"
                        class="form-control{{ $errors->has('instagram') ? ' is-invalid' : '' }}"
                        placeholder="mirestaurante" value="{{ old('instagram', $restaurant->instagram ?? '') }}">
                </div>
                @include('alerts.feedback', ['field' => 'instagram'])
            </div>
        </div>

        {{-- Facebook --}}
        <div class="col-md-4">
            <div class="form-group{{ $errors->has('facebook') ? ' has-danger' : '' }}">
                <label class="form-control-label" for="input-facebook">Facebook</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" style="background:#1877F2; border-color:#1877F2;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white"
                                viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </span>
                    </div>
                    <input type="text" name="facebook" id="input-facebook"
                        class="form-control{{ $errors->has('facebook') ? ' is-invalid' : '' }}"
                        placeholder="mirestaurante" value="{{ old('facebook', $restaurant->facebook ?? '') }}">
                </div>
                @include('alerts.feedback', ['field' => 'facebook'])
            </div>
        </div>

        {{-- TikTok --}}
        <div class="col-md-4">
            <div class="form-group{{ $errors->has('tiktok') ? ' has-danger' : '' }}">
                <label class="form-control-label" for="input-tiktok">TikTok</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" style="background:#010101; border-color:#010101;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white"
                                viewBox="0 0 24 24">
                                <path
                                    d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
                            </svg>
                        </span>
                    </div>
                    <input type="text" name="tiktok" id="input-tiktok"
                        class="form-control{{ $errors->has('tiktok') ? ' is-invalid' : '' }}"
                        placeholder="mirestaurante" value="{{ old('tiktok', $restaurant->tiktok ?? '') }}">
                </div>
                @include('alerts.feedback', ['field' => 'tiktok'])
            </div>
        </div>
    </div>

</div>

{{-- Apariencia del Menú --}}
<hr class="my-3">
<h6 class="heading-small text-muted mb-4">{{ __('Apariencia del Menú') }}</h6>

<div class="row">
    <div class="col-md-4">
        <label class="form-control-label mb-3">{{ __('Elige tu template') }}</label>
        <div style="max-height: 650px; overflow-y: auto; padding-right: 8px;">
            @foreach (['elegante', 'minimalista', 'bistro', 'fastfood', 'streetfood', 'japones', 'pub', 'pub_claro', 'tropical', 'mexicano', 'noche', 'noche_azul', 'noche_dorado', 'noche_verde', 'terraza', 'fogon', 'toro', 'vinyl', 'garage', 'brasserie', 'mercado', 'latte', 'grano'] as $template)
                <div class="custom-control custom-radio mb-2">
                    <input type="radio" id="template_{{ $template }}" name="settings[template]"
                        value="{{ $template }}" class="custom-control-input"
                        {{ ($restaurant->settings['template'] ?? 'minimalista') === $template ? 'checked' : '' }}
                        onchange="updatePreview('{{ $template }}')">
                    <label class="custom-control-label" for="template_{{ $template }}">
                        {{ ucfirst(str_replace('_', ' ', $template)) }}
                    </label>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            <label class="form-control-label mb-2">{{ __('Tamaño de preview') }}</label>
            <div class="d-flex flex-column">
                <button type="button" class="btn btn-sm btn-outline-default mb-1"
                    onclick="setPreviewSize(375, 667)">📱 iPhone SE</button>
                <button type="button" class="btn btn-sm btn-outline-default mb-1"
                    onclick="setPreviewSize(390, 844)">📱 iPhone 14</button>
                <button type="button" class="btn btn-sm btn-outline-default" onclick="setPreviewSize(360, 780)">📱
                    Galaxy S25</button>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <label class="form-control-label mb-3">{{ __('Vista previa') }}</label>
        <div
            style="background: #f4f5f7; border-radius: 12px; padding: 16px; display: flex; justify-content: center; min-height: 700px;">
            <iframe id="template-preview"
                src="{{ env('FRONT_URL') }}menu/preview/{{ $restaurant->settings['template'] ?? 'minimalista' }}"
                style="width: 375px; height: 667px; border: none; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.15); transition: all 0.3s ease;"
                loading="lazy">
            </iframe>
        </div>
        <small class="text-muted">{{ __('Se actualiza al seleccionar un template.') }}</small>
    </div>
</div>

@push('scripts')
    <script>
        const frontUrl = "{{ env('FRONT_URL') }}";

        function updatePreview(template) {
            document.getElementById('template-preview').src = `${frontUrl}menu/preview/${template}`;
        }

        function setPreviewSize(width, height) {
            const iframe = document.getElementById('template-preview');
            iframe.style.width = width + 'px';
            iframe.style.height = height + 'px';
        }

        // Preview de logo al seleccionar archivo
        document.getElementById('customFileLogo').addEventListener('change', function() {
            const file = this.files[0];
            const preview = document.getElementById('logo-preview');
            const placeholder = document.getElementById('logo-placeholder');
            const filename = document.getElementById('logo-filename');
            const label = this.nextElementSibling;

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
                label.textContent = file.name;
                filename.textContent = file.name;
            }
        });
    </script>
@endpush
