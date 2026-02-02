@extends('app.bootstrap.template')

@section('content')
<form method="post" action="{{ route('comentario.update', $comentario->id) }}">
    @csrf
    @method('put')
    <label for="texto">Comentario</label>
    <textarea class="form-control" minlength="10" id="texto" name="texto"
        placeholder="Edita tu comentario..." cols="60" rows="3" >{{ old('texto', $comentario->texto) }}</textarea>
    <div class="mt-3">
        <input class="btn btn-primary" value="Actualizar Comentario" type="submit">
    </div>
</form>
@endsection