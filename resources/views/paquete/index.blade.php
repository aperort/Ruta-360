@extends('app.bootstrap.template')

@section('content')
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="destroyModal" tabindex="-1" aria-labelledby="destroyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom-0">
        <h5 class="modal-title fw-bold text-danger" id="destroyModalLabel">
            <i class="fas fa-exclamation-triangle me-2"></i> Confirmar Eliminación
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center py-4">
        <p class="mb-0 text-muted">¿Estás seguro de que quieres eliminar el paquete <strong id="destroyModalContent" class="text-dark"></strong>?</p>
        <p class="small text-muted mt-2">Esta acción no se puede deshacer.</p>
      </div>
      <div class="modal-footer border-top-0 justify-content-center pb-4">
        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
        <button form="form-delete" type="submit" class="btn btn-danger rounded-pill px-4">Sí, Eliminar</button>
      </div>
    </div>
  </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold text-primary">Gestión de Paquetes</h4>
                @if(Auth::user()?->rol == 'admin')
                <a href="{{ route('paquete.create') }}" class="btn btn-primary rounded-pill btn-sm fw-bold">
                    <i class="fas fa-plus me-1"></i> Nuevo Paquete
                </a>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-uppercase small text-muted fw-bold"># ID</th>
                                <th class="py-3 text-uppercase small text-muted fw-bold">País</th>
                                <th class="py-3 text-uppercase small text-muted fw-bold">Título del Viaje</th>
                                <th class="pe-4 py-3 text-end text-uppercase small text-muted fw-bold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($paquetes as $paquete)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $paquete->id }}</td>
                                    <td><span class="badge bg-light text-dark border"><i class="fas fa-flag me-1"></i> {{ $paquete->pais }}</span></td>
                                    <td class="fw-bold text-dark">{{ $paquete->titulo }}</td>
                                    <td class="pe-4 text-end">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('paquete.show', $paquete->id) }}" class="btn btn-outline-primary btn-sm" title="Ver Detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if(Auth::user()?->rol == 'admin')
                                            <a href="{{ route('paquete.edit', $paquete->id) }}" class="btn btn-outline-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                data-bs-target="#destroyModal"
                                                data-bs-toggle="modal"
                                                data-href="{{ route('paquete.destroy', $paquete->id) }}"
                                                data-peinado="{{ $paquete->titulo }}"
                                                title="Eliminar">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3">
                 <small class="text-muted">Total de paquetes: <strong>{{ count($paquetes) }}</strong></small>
            </div>
        </div>
    </div>
</div>

<form action="" method="post" id="form-delete">
    @csrf
    @method('delete')
</form>
@endsection

@section('script')
<script>
    const destroyModal = document.getElementById('destroyModal');
    if (destroyModal) {
        destroyModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const url = button.getAttribute('data-href');
            const title = button.getAttribute('data-peinado');
            
            const modalTitle = destroyModal.querySelector('#destroyModalContent');
            const deleteForm = document.getElementById('form-delete');
            
            modalTitle.textContent = title;
            deleteForm.action = url;
        });
    }
</script>
@endsection