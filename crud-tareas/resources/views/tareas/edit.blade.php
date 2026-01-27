@extends('layout.app')

@section('content')
<h3>Editar tarea</h3>

@if($errors->any())
    <div class="error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('tareas.update', $tarea) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Título *</label>
    <input type="text" name="titulo" value="{{ old('titulo', $tarea->titulo) }}">

    <label>Descripción</label>
    <textarea name="descripcion" rows="4">{{ old('descripcion', $tarea->descripcion) }}</textarea>

    <label>
        <input type="checkbox" name="hecho" value="1" {{ old('hecho', $tarea->hecho) ? 'checked' : '' }}>
        Marcar como hecha
    </label>
    @if ($tarea->imagen)
        <div>
            <p>Imagen actual:</p>
            <img src="{{ asset('storage/' . $tarea->imagen) }}" alt="Imagen de la tarea" width="150">
        </div>
    @endif
    <input type="file" name="imagen" accept="image/*">

    <button class="btn btn-primary" type="submit">Actualizar</button>
</form>
@endsection
