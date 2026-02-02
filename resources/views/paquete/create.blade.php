@extends('app.bootstrap.template')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom-0 py-3">
                 <h4 class="mb-0 fw-bold text-primary"><i class="fas fa-plus-circle me-2"></i> Crear Nuevo Paquete</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('paquete.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                             <label for="titulo" class="form-label fw-bold small text-muted">TÍTULO DEL VIAJE</label>
                             <input class="form-control form-control-lg" minlength="3" maxlength="100" required id="titulo" name="titulo" placeholder="Ej. Aventura en los Alpes" value="{{ old('titulo') }}" type="text">
                        </div>
                        <div class="col-md-6 mb-3">
                             <label for="pais" class="form-label fw-bold small text-muted">PAÍS DE DESTINO</label>
                             <input class="form-control form-control-lg" minlength="2" maxlength="60" required id="pais" name="pais" placeholder="Ej. Suiza" value="{{ old('pais') }}" type="text">
                             @error('pais') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                             <label for="idtipo" class="form-label fw-bold small text-muted">TIPO DE VIAJE</label>
                             <select name="idtipo" id="idtipo" required class="form-select form-select-lg">
                                <option value="" @if(old('idtipo') == null) selected  @endif disabled>Selecciona el tipo</option>
                                @foreach($tipos as $indice => $tipo)
                                    <option value="{{ $indice }}" @if(old('idtipo') == $indice) selected @endif>{{ $tipo }}</option>
                                @endforeach
                            </select>
                             @error('idtipo') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                         <div class="col-md-6 mb-3">
                             <label for="precio" class="form-label fw-bold small text-muted">PRECIO (€)</label>
                             <div class="input-group input-group-lg">
                                 <span class="input-group-text bg-light">€</span>
                                 <input class="form-control" step="0.01" min="0" max="999999.99" required id="precio" name="precio" placeholder="0.00" value="{{ old('precio') }}" type="number">
                             </div>
                             @error('precio') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="descripcion" class="form-label fw-bold small text-muted">DESCRIPCIÓN DETALLADA</label>
                        <textarea class="form-control" minlength="20" required id="descripcion" name="descripcion" placeholder="Describe el itinerario, alojamiento, etc." cols="30" rows="6" >{{ old('descripcion') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="imagen_principal" class="form-label fw-bold small text-muted">IMAGEN DE PORTADA</label>
                        <input class="form-control" id="imagen_principal" name="imagen_principal" type="file" accept="image/*">
                         @error('imagen_principal') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="fotos" class="form-label fw-bold small text-muted">GALERÍA DE FOTOS (OPCIONAL)</label>
                        <input class="form-control" id="fotos" name="fotos[]" type="file" accept="image/*" multiple>
                         <div class="form-text text-muted">Puedes seleccionar varias imágenes a la vez.</div>
                         @error('fotos') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <input class="btn btn-primary btn-lg rounded-pill fw-bold" value="Guardar Paquete" type="submit">
                        <a href="{{ route('paquete.index') }}" class="btn btn-light rounded-pill">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection