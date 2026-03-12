{{-- @include('layouts.navbars.navs.guest') --}}

<div class="wrapper wrapper-full-page ">
    <div class="full-page section-image"
        style="background-image: url('{{ asset('img/back.webp') }}'); 
            background-size: cover; 
            background-position: center center; 
            min-height: 100vh; 
            width: 100%; 
            display: flex; 
            flex-direction: column;"
        filter-color="black">
        @yield('content')

    </div>
</div>
