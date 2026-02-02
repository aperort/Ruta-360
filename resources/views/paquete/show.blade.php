@extends('app.bootstrap.template')

@section('title', 'Ruta 360 - ' . $paquete->titulo)

@section('content')

<!-- Hero Section -->
<div class="hero-header shadow-sm position-relative">
    <img src="{{ $paquete->getPath() }}" class="hero-image" alt="{{ $paquete->titulo }}">
    <div class="hero-overlay">
        <div class="container">
            <h1 class="display-4 fw-bold text-white">{{ $paquete->titulo }}</h1>
            <p class="lead text-white-50"><i class="fas fa-map-marker-alt me-2"></i> {{ $paquete->pais }}</p>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Sobre este destino</h4>
                    <p class="text-secondary" style="white-space: pre-line; line-height: 1.8;">
                        {{ $paquete->descripcion }}
                    </p>
                    
                    <div class="mt-4">
                         <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                            <i class="fas fa-suitcase me-2 text-primary"></i> {{ $paquete->tipo->nombre }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Gallery Section -->
            @if($paquete->fotos->count() > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-images me-2"></i> Galería de Fotos</h5>
                    <div class="row g-3">
                        @foreach($paquete->fotos as $foto)
                            <div class="col-md-6">
                                <div class="rounded overflow-hidden shadow-sm" style="height: 200px;">
                                    <img src="{{ url('storage/' . $foto->ruta) }}" class="w-100 h-100 object-fit-cover" alt="Foto del paquete">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Comments Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="far fa-comments me-2"></i> Reseñas de viajeros</h5>
                    
                    @if(Auth::check())
                        @if($reservado)
                        <form action="{{ route('comentario.store') }}" method="post" class="mb-5">
                            @csrf
                            <input type="hidden" name="idvacacion" value="{{ $paquete->id }}">
                            <div class="mb-3">
                                <label for="texto" class="form-label small fw-bold text-muted">DEJA TU COMENTARIO</label>
                                <textarea name="texto" id="texto" class="form-control" rows="3" placeholder="Comparte tu experiencia..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">Publicar Comentario</button>
                        </form>
                        @endif
                    @else
                        <div class="alert alert-light border mb-4 text-center">
                            <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Inicia sesión</a> para dejar un comentario.
                        </div>
                    @endif

                    @forelse($paquete->comentarios as $comentario)
                        <div class="d-flex mb-4 pb-3 border-bottom">
                            <div class="flex-shrink-0">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <span class="fw-bold text-secondary">{{ substr($comentario->user->name, 0, 1) }}</span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="fw-bold mb-1">{{ $comentario->user->name }}
                                    @if(Auth::id() == $comentario->iduser)
                                        <div class="d-inline-flex align-items-center ms-2">
                                            <a href="{{ route('comentario.edit', $comentario->id) }}" class="text-primary small me-2"><i class="fas fa-edit"></i></a>
                                            <form action="{{ route('comentario.destroy', $comentario->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0 text-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar tu comentario?')">
                                                    <i class="fas fa-trash-alt small"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </h6>
                                <p class="text-muted small mb-2">{{ $comentario->created_at->diffForHumans() }}</p>
                                <p class="mb-0 text-dark">{{ $comentario->texto }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted py-3">Aún no hay comentarios para este destino. ¡Sé el primero!</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <span class="text-muted">Precio por persona</span>
                        <h2 class="text-primary fw-bold mb-0">{{ $paquete->precio }} €</h2>
                    </div>
                    
                    <div class="d-grid gap-2">
                        @auth
                            @if($reservado)
                                <button class="btn btn-success btn-lg rounded-pill fw-bold" disabled>
                                    <i class="fas fa-check-circle me-2"></i> Paquete Reservado
                                </button>
                            @else
                                <form action="{{ route('reserva.store') }}" method="POST" class="d-grid">
                                    @csrf
                                    <input type="hidden" name="idvacacion" value="{{ $paquete->id }}">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">
                                        <i class="fas fa-calendar-check me-2"></i> Reservar Ahora
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg rounded-pill fw-bold">
                                <i class="fas fa-sign-in-alt me-2"></i> Inicia sesión para reservar
                            </a>
                        @endguest
                    </div>

                    <hr class="my-4">
                    
                    <ul class="list-unstyled text-secondary small">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Cancelación gratuita (48h)</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Seguro de viaje incluido</li>
                        <li><i class="fas fa-check text-success me-2"></i> Guía local experto</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
