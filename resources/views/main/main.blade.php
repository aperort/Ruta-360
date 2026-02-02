@extends('app.bootstrap.template')

@section('modalcontent')
<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header border-bottom-0">
        <h1 class="modal-title fs-5 fw-bold" id="filterModalLabel">Filtrar Destinos</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="filterForm" action="{{ route('main') }}" method="get">
            <input type="hidden" name="field" value="{{ request('field') }}">
            <input type="hidden" name="order" value="{{ request('order') }}">
            
            <div class="mb-3">
                <label for="idtipo" class="form-label text-muted small fw-bold">TIPO DE VIAJE</label>
                <select name="idtipo" id="idtipo" class="form-select form-select-lg">
                    <option value="" @if($idtipo == null) selected @endif>Todos los tipos</option>
                    @foreach($tipos as $i => $tipo)
                        <option value="{{ $i }}" @if($i == $idtipo) selected @endif>{{ $tipo }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label class="form-label text-muted small fw-bold">PRECIO MÍN (€)</label>
                    <input type="number" class="form-control" name="desde" value="{{ $desde }}" placeholder="0" min="0" step="1">
                </div>
                <div class="col-6">
                    <label class="form-label text-muted small fw-bold">PRECIO MÁX (€)</label>
                    <input type="number" class="form-control" name="hasta" value="{{ $hasta }}" placeholder="Max" min="0" step="1">
                </div>
            </div>

            <div class="d-grid">
                <input type="submit" class="btn btn-primary btn-lg" value="Aplicar Filtros">
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Order Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header border-bottom-0">
        <h1 class="modal-title fs-5 fw-bold" id="orderModalLabel">Ordenar Por</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="d-grid gap-2">
            <a class="btn btn-outline-secondary text-start" href="{{ route('main', array_merge(['field' => 1, 'order' => 2], request()->except('field', 'order', 'page'))) }}">
                <i class="fas fa-sort-amount-down me-2"></i> Más recientes primero
            </a>
            <a class="btn btn-outline-secondary text-start" href="{{ route('main', array_merge(['field' => 1, 'order' => 1], request()->except('field', 'order', 'page'))) }}">
                <i class="fas fa-sort-amount-up me-2"></i> Más antiguos primero
            </a>
            <a class="btn btn-outline-secondary text-start" href="{{ route('main', array_merge(['field' => 2, 'order' => 1], request()->except('field', 'order', 'page'))) }}">
                <i class="fas fa-tag me-2"></i> Precio: Menor a Mayor
            </a>
            <a class="btn btn-outline-secondary text-start" href="{{ route('main', array_merge(['field' => 2, 'order' => 2], request()->except('field', 'order', 'page'))) }}">
                <i class="fas fa-tag me-2"></i> Precio: Mayor a Menor
            </a>
            <a class="btn btn-outline-secondary text-start" href="{{ route('main', array_merge(['field' => 3, 'order' => 1], request()->except('field', 'order', 'page'))) }}">
                <i class="fas fa-font me-2"></i> Tipo (A-Z)
            </a>
             <a class="btn btn-outline-secondary text-start" href="{{ route('main', array_merge(['field' => 3, 'order' => 2], request()->except('field', 'order', 'page'))) }}">
                <i class="fas fa-font me-2"></i> Tipo (Z-A)
            </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container px-4 py-4">
    
    <!-- Filter Bar -->
    <div class="filter-bar d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0 fw-bold text-dark">
                @if(trim($__env->yieldContent('tipopelo')))
                   Viajes: @yield('tipopelo')
                @else
                   Explora el Mundo
                @endif
            </h4>
            <small class="text-muted">{{ $paquetes->total() }} destinos encontrados</small>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-dark btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="fas fa-filter me-1"></i> Filtrar
            </button>
            <button class="btn btn-outline-dark btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#orderModal">
                <i class="fas fa-sort me-1"></i> Ordenar
            </button>
        </div>
    </div>

    <!-- Package Grid -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach($paquetes as $paquete)
            <div class="col">
                <div class="card card-hoverable h-100 shadow-sm">
                    <div class="position-relative">
                         <div style="height: 250px; overflow: hidden;">
                            <img src="{{ $paquete->getPath() }}" class="card-img-top w-100 h-100 object-fit-cover" alt="{{ $paquete->titulo }}">
                         </div>
                         <div class="position-absolute top-0 end-0 p-3">
                             <span class="badge bg-white text-dark shadow-sm fw-bold px-3 py-2 rounded-pill">
                                {{ $paquete->precio }} €
                             </span>
                         </div>
                         <div class="position-absolute bottom-0 start-0 p-3 w-100 text-white" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                             <h5 class="card-title fw-bold mb-0 text-shadow">{{ $paquete->titulo }}</h5>
                             <small><i class="fas fa-map-marker-alt me-1"></i> {{ $paquete->pais }}</small>
                         </div>
                    </div>
                    
                    <div class="card-body">
                         <div class="d-flex justify-content-between align-items-center mb-2">
                             <span class="badge bg-light text-secondary border">
                                <i class="fas fa-suitcase me-1"></i> {{ $paquete->tipo->nombre }}
                             </span>
                         </div>
                         <p class="card-text text-muted small text-truncate-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                             {{ $paquete->descripcion }}
                         </p>
                    </div>
                    
                    <div class="card-footer bg-white border-top-0 pt-0 pb-3">
                         <a href="{{ route('paquete.show', $paquete->id) }}" class="btn btn-primary w-100 rounded-pill btn-sm fw-bold">
                             Ver Detalles <i class="fas fa-arrow-right ms-1"></i>
                         </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($hasPagination)
        <div class="d-flex justify-content-center mt-5">
            {{ $paquetes->onEachSide(2)->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection