<?php

namespace App\Http\Controllers;
use App\Models\Tareas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;//Este use es para manejar el sistema de ficheros, y poder borrarlos si es necesario

class TareasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //esto es lo mismo que hacer: SELECT * FROM tareas ORDER BY created_at DESC
        $tareas = Tareas::latest()->get();
        return view('tareas.index', compact('tareas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return view('tareas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación (evita guardar datos incorrectos)
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'hecho' => ['nullable', 'boolean'],
            'imagen' => ['nullable', 'image', 'max:2048']
        ]);

        // Checkbox: si no viene marcado, queda false
        $data['hecho'] = $request->boolean('hecho');

        //Si se ha cargado una imagen en el formulario, se debe cargar
        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('tareas', 'public');
            $data['imagen'] = $path;
        }
        // ORM: INSERT INTO tasks (...)
        Tareas::create($data);

        return redirect()->route('tareas.index')
            ->with('success', 'Tarea creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tareas $tarea)
    {
        // Route Model Binding: Laravel ya te trae la tarea por ID
        return view('tareas.edit', compact('tarea'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tareas $tarea)
    {
                $data = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'hecho' => ['nullable', 'boolean'],
            'imagen' =>['nullable', 'image', 'max:2048']
        ]);

        $data['hecho'] = $request->boolean('hecho');

            //Si se ha cargado una imagen en el formulario, se debe cargar
        if ($request->hasFile('imagen')) {
            if ($tarea->imagen) {
                //Borrar la imagen anterior
                Storage::disk('public')->delete($tarea->imagen);
            }
            $path = $request->file('imagen')->store('tareas', 'public');
            $data['imagen'] = $path;
        }

        // ORM: UPDATE tasks SET ... WHERE id=?
        $tarea->update($data);


        return redirect()->route('tareas.index')
            ->with('success', 'Tarea actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tareas $tarea)
    {   
        //Si la tarea tiene una imagen, se borra el fichero
        if ($tarea->imagen) {
            Storage::disk('public')->delete($tarea->imagen);
        }
        // ORM: DELETE FROM tasks WHERE id=?
        $tarea->delete();

        return redirect()->route('tareas.index')
            ->with('success', 'Tarea eliminada.');

    }

    /**
     * Show the tasks in cards.
     */
    public function cards()
    {   
        $tareas = Tareas::latest()->get();
        return view('tareas.cards', compact('tareas'));
    }
}
