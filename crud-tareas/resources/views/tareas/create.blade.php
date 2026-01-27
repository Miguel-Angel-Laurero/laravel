@extends('layout.app')

@section('content')
<h3>Nueva tarea</h3>

@if($errors->any())
    <div class="error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('tareas.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Título *</label>
    <input type="text" name="titulo" value="{{ old('titulo') }}">

    <label>Descripción</label>
    <textarea name="descripcion" rows="4">{{ old('descriptcion') }}</textarea>

    <label>
        <input type="checkbox" name="hecho" value="1" {{ old('hecho') ? 'checked' : '' }}>
        Marcar como hecha
    </label>
    <label>Imagen</label>
    <input type="file" name="imagen" accept="image/*">

    <button class="btn btn-primary" type="submit">Guardar</button>
</form> 
@endsection
