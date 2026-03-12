@extends('layouts.app', [
    'title' => __('User Profile'),
    'navClass' => 'bg-default',
    'class' => '',
    'folderActive' => 'laravel-examples',
    'elementActive' => 'profile',
])

@section('content')
    <div class="content">
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif
        @if (session('password_status'))
            <div class="alert alert-success" role="alert">
                {{ session('password_status') }}
            </div>
        @endif
        <div class="row">
            <div class="col-md-4">
                <div class="card card-user">
                    <div class="image">
                        <img src="{{ asset('img/bg/damir-bosnjak.jpg') }}" alt="...">
                    </div>
                    <div class="card-body">
                        <div class="author">
                            <a href="#">
                                @if (isset(auth()->user()->picture))
                                    <img class="avatar border-gray" src="{{ asset('storage/' . auth()->user()->picture) }}"
                                        alt="...">
                                @else
                                    <img class="avatar border-gray" src="{{ asset('img/No Profile Picture.png') }}"
                                        alt="...">
                                @endif

                                <h5 class="title">{{ __(auth()->user()->name) }}</h5>
                            </a>
                            <p class="description">
                                @ {{ __(auth()->user()->name) }}
                            </p>
                        </div>
                        <p class="description text-center">
                            <br><small>{{ __('Miembro desde') }}</small>
                        <h5 class="description text-center">{{ auth()->user()->created_at->format('d M Y') }}


                            </p>
                    </div>
                    <div class="card-footer">
                        <hr>
                        <div class="button-container">
                            <div class="row">
                                {{-- @php
                                    $user = auth()->user();
                                    dd([
                                        'subscribed' => $user->subscribed('default'),
                                        'subscription' => $user->subscription('default'),
                                        'subscriptions' => $user->subscriptions,
                                    ]);
                                @endphp --}}
                                <div class="col-lg-6 col-md-6 col-6 ml-auto">
                                    <h5>{{ auth()->user()->subscribed('premium') ? 'Premium' : 'Free' }}
                                        <br><small>{{ __('Plan') }}</small>
                                    </h5>
                                </div>
                                <div class="col-lg-6 col-md-6 col-6 ml-auto mr-auto">
                                    <h5>{{ auth()->user()->restaurants()->count() }}
                                        <br><small>{{ __('Restaurantes') }}</small>
                                    </h5>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="col-md-8 text-center" id="profile-tour">
                @include('alerts.error_self_update', ['key' => 'not_allow_profile'])
                <form class="form-horizontal col-md-12 mx-auto" action="{{ route('profile.update') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header">
                            <h5 class="title">{{ __('Edita tu información') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <label class="col-md-3 col-form-label">{{ __('Name') }}</label>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" name="name" class="form-control" placeholder="Name"
                                            value="{{ auth()->user()->name }}" required>
                                    </div>
                                    @if ($errors->has('name'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-md-3 col-form-label">{{ __('Email') }}</label>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control" placeholder="Email"
                                            value="{{ auth()->user()->email }}" required>
                                    </div>
                                    @if ($errors->has('email'))
                                        <span class="invalid-feedback" style="display: block;" role="alert">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="fileinput fileinput-new text-center" data-provides="fileinput">
                                <div class="fileinput-new thumbnail img-circle img-raised">
                                    <img src="{{ auth()->user()->picture ? asset('storage/' . auth()->user()->picture) : asset('img/No Profile Picture.png') }}"
                                        alt="...">
                                </div>
                                <div class="fileinput-preview fileinput-exists thumbnail img-circle img-raised"></div>
                                <div>
                                    <span class="btn btn-raised btn-round btn-default btn-file">
                                        <span class="fileinput-new">{{ __('Agregar/Editar foto') }}</span>
                                        <span class="fileinput-exists">{{ __('Cambiar') }}</span>
                                        <input type="file" name="photo" /></span>
                                    <br />
                                    <a href="#pablo" class="btn btn-danger btn-round fileinput-exists"
                                        data-dismiss="fileinput"><i class="fa fa-times"></i>{{ __('Quitar') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer ">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <button type="submit" class="btn btn-info btn-round">{{ __('Guardar') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                @if (!auth()->user()->google_id)
                    <form class="form-horizontal col-md-12 mx-auto" action="{{ route('profile.password') }}"
                        method="POST">
                        @csrf
                        @method('PUT')
                        <form class="form-horizontal col-md-12 mx-auto" action="{{ route('profile.password') }}"
                            method="POST">
                            @csrf
                            @method('PUT')
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="title">{{ __('Cambiar Password') }}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <label class="col-md-3 col-form-label">{{ __('Old Password') }}</label>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <input type="password" name="old_password" class="form-control"
                                                    placeholder="Old password" required>
                                            </div>
                                            @if ($errors->has('old_password'))
                                                <span class="invalid-feedback" style="display: block;" role="alert">
                                                    <strong>{{ $errors->first('old_password') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-md-3 col-form-label">{{ __('New Password') }}</label>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <input type="password" name="password" class="form-control"
                                                    placeholder="Password" required>
                                            </div>
                                            @if ($errors->has('password'))
                                                <span class="invalid-feedback" style="display: block;" role="alert">
                                                    <strong>{{ $errors->first('password') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-md-3 col-form-label">{{ __('Password Confirmation') }}</label>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <input type="password" name="password_confirmation" class="form-control"
                                                    placeholder="Password Confirmation" required>
                                            </div>
                                            @if ($errors->has('password_confirmation'))
                                                <span class="invalid-feedback" style="display: block;" role="alert">
                                                    <strong>{{ $errors->first('password_confirmation') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer ">
                                    <div class="row">
                                        <div class="col-md-12 text-center">
                                            <button type="submit"
                                                class="btn btn-info btn-round">{{ __('Save Changes') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </form>
                @else
                    <div class="card">
                        <div class="card-header">
                            <h5 class="title">{{ __('Acceso con Google') }}</h5>
                        </div>
                        <div class="card-body text-center py-4">
                            <i class="fab fa-google fa-2x mb-3 text-red"></i>
                            <p class="mt-3">Tu cuenta está vinculada con Google.<br>
                                No es necesario gestionar una contraseña.</p>
                        </div>
                    </div>
                @endif



            </div>
        </div>
    </div>
@endsection
