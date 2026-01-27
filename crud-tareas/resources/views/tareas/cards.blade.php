@extends('layout.app')

@section('content')
<h3>Tareas</h3>

<div class="task-grid">
    @forelse($tareas as $task)
        <div class="task-card">
            @if($task-> imagen)
                <img src="{{ asset('storage/' . $task->imagen) }}" alt="Imagen de la tarea" width="100">
            @else
                <div class="task-card-placeholder">N/A</div>
            @endif

            <div class="task-card-body">
                <h3 class="task-card-title">
                    {{ $task->titulo }}
                </h3>
                <p class="task-card-desc">
                    {{ $task->descripcion }}
                </p>
            </div>
        </div>
    @empty
        <p>No hay tareas todavía</p>
    @endforelse  
</div>
@endsection