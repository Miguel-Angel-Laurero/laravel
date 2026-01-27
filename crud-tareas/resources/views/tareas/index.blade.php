
@extends('layout.app')

@section('content')
<table>
    <thead>
        <tr>
            <th>Imagen</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Hecha</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @forelse($tareas as $task)
        <tr>
            <td>
                @if($task-> imagen)
                    <img src="{{ asset('storage/' . $task->imagen) }}" alt="Imagen de la tarea" width="100">
                @else
                    N/A
                @endif
            </td>
            <td>{{ $task->titulo }}</td>
            <td>{{ $task->descripcion }}</td>
            <td>{{ $task->hecho ? 'Sí' : 'No' }}</td>
            <td class="row">
                <a class="btn" href="{{ route('tareas.edit', $task) }}">Editar</a>
            </td>
            <td><form action="{{ route('tareas.destroy', $task) }}" method="POST"
                      onsubmit="return confirm('¿Seguro que quieres eliminar esta tarea?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Eliminar</button>
                </form>
            </td>

        </tr>
    @empty
        <tr><td colspan="4">No hay tareas todavía.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
