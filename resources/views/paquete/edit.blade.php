@extends('app.bootstrap.template')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 py-3">
                 <h4 class="mb-0 fw-bold text-primary"><i class="fas fa-edit me-2"></i> Editar Paquete</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('paquete.update', $paquete->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                             <label for="titulo" class="form-label fw-bold small text-muted">TÍTULO DEL VIAJE</label>
                             <input class="form-control form-control-lg" minlength="3" maxlength="100" required id="titulo" name="titulo" value="{{ old('titulo', $paquete->titulo) }}" type="text">
                        </div>
                        <div class="col-md-6 mb-3">
                             <label for="pais" class="form-label fw-bold small text-muted">PAÍS DE DESTINO</label>
                             <input class="form-control form-control-lg" minlength="2" maxlength="60" required id="pais" name="pais" value="{{ old('pais', $paquete->pais) }}" type="text">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                             <label for="idtipo" class="form-label fw-bold small text-muted">TIPO DE VIAJE</label>
                             <select name="idtipo" id="idtipo" required class="form-select form-select-lg">
                                <option value="" @if(old('idtipo', $paquete->idtipo) == null) selected  @endif disabled>Selecciona el tipo</option>
                                @foreach($tipos as $indice => $tipo)
                                    <option value="{{ $indice }}" @if(old('idtipo', $paquete->idtipo) == $indice) selected @endif>{{ $tipo }}</option>
                                @endforeach
                            </select>
                        </div>
                         <div class="col-md-6 mb-3">
                             <label for="precio" class="form-label fw-bold small text-muted">PRECIO (€)</label>
                             <div class="input-group input-group-lg">
                                 <span class="input-group-text bg-light">€</span>
                                 <input class="form-control" step="0.01" min="0" max="999999.99" required id="precio" name="precio" value="{{ old('precio', $paquete->precio) }}" type="number">
                             </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="form-label fw-bold small text-muted">DESCRIPCIÓN DETALLADA</label>
                        <textarea class="form-control" minlength="20" required id="descripcion" name="descripcion" cols="30" rows="6" >{{ old('descripcion', $paquete->descripcion) }}</textarea>
                    </div>

                    @if($paquete->imagen_principal != null)
                    <div class="mb-4 border p-3 rounded">
                        <div class="d-flex align-items-center">
                            <img src="{{ $paquete->getPath() }}" width="100" class="rounded me-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="true" name="deleteImage" id="deleteImage">
                                <label class="form-check-label text-danger" for="deleteImage">
                                    Eliminar imagen actual
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label for="imagen_principal" class="form-label fw-bold small text-muted">ACTUALIZAR PORTADA (Opcional)</label>
                        <input class="form-control" id="imagen_principal" name="imagen_principal" type="file" accept="image/*">
                    </div>

                    <div class="d-grid gap-2">
                        <input class="btn btn-primary btn-lg rounded-pill fw-bold" value="Actualizar Paquete" type="submit">
                        <a href="{{ route('paquete.show', $paquete->id) }}" class="btn btn-light rounded-pill">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection