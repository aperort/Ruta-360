<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/x-icon" href="{{ url('assets/img/favicon.ico') }}">
        <title>@yield('title', 'Ruta 360')</title>
        
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

        <!-- Custom Styles -->
        <link rel="stylesheet" href="{{ url('assets/css/styles.css') }}">
        @yield('styles')
    </head>
    <body class="d-flex flex-column min-vh-100">
        
        <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-globe-americas me-2"></i> @yield('navbar', 'Ruta 360')
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Nosotros</a>
                        </li>
                        @auth
                            @if(Auth::user()->rol == 'admin' || Auth::user()->rol == 'advanced')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('paquete.create') ? 'active' : '' }}" href="{{ route('paquete.create') }}">Nuevo Paquete</a>
                            </li>
                            @endif
                            
                            @if(Auth::user()->rol == 'admin')
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Gestión
                                </a>
                                <ul class="dropdown-menu border-0 shadow" aria-labelledby="adminDropdown">
                                    <li><a class="dropdown-item" href="{{ route('user.index') }}">Usuarios</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('user.create') }}">Crear usuario</a></li>
                                </ul>
                            </li>
                            @endif
                        @endauth
                        
                        @auth
                            @if(Auth::user()->rol == 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('paquete.index') ? 'active' : '' }}" href="{{ route('paquete.index') }}">Explorar</a>
                            </li>
                            @endif
                        @endauth
                    </ul>
                    
                    <form class="d-flex me-3" role="search" method="get" action="{{ route('main') }}">
                        @foreach(request()->except(['page', 'q']) as $item => $value)
                            <input type="hidden" name="{{ $item }}" value="{{ $value }}" >
                        @endforeach
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input name="q" value="{{ $q ?? '' }}" class="form-control border-start-0 ps-0" type="search" placeholder="Buscar destino..." aria-label="Search">
                        </div>
                    </form>

                    <ul class="navbar-nav">
                        @guest
                            <li class="nav-item">
                                <a class="btn btn-sm btn-outline-primary px-3 ms-2" href="{{ route('login') }}">Inicia Sesión</a>
                            </li>
                        @else
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow" aria-labelledby="userDropdown">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('home') }}">Mi Perfil</a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            Cerrar Sesión
                                        </a>
                                    </li>
                                </ul>
                                <form id="logout-form" action="{{ route('logout') }}" method="post" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container my-5 flex-grow-1">

            <!-- Mensajes de éxito -->
            @if(session('mensajeTexto'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('mensajeTexto') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Mensajes de error -->
            @error('mensajeTexto')
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @enderror

            @yield('modalcontent')

            @yield('content')

        </div>

        <footer class="bg-dark text-white text-center py-4 mt-auto">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 mb-3">
                        <h5 class="text-uppercase mb-4 font-weight-bold text-white">Ruta 360</h5>
                        <p>Tu compañero de viajes ideal. Descubre el mundo con nosotros.</p>
                    </div>
                    <div class="col-lg-4 mb-3">
                        <h5 class="text-uppercase mb-4 font-weight-bold text-white">Enlaces</h5>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">Sobre Nosotros</a></li>
                            <li><a href="{{ route('paquete.index') }}" class="text-white-50 text-decoration-none">Destinos</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 mb-3">
                        <h5 class="text-uppercase mb-4 font-weight-bold text-white">Redes</h5>
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <hr class="mb-4 text-white-50">
                <small class="text-white-50">&copy; 2026 Ruta 360. Todos los derechos reservados.</small>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
        <script src="{{ url('assets/js/main.js') }}"></script>
        @yield('scritps')
    </body>
</html>