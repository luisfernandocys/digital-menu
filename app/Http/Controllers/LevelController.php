<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;
use App\Http\Requests\LevelRequest;

class LevelController extends Controller
{

    public function __construct()
    {
        // Esto activa la Policy que acabamos de registrar.
        // Verificará permisos antes de dejar pasar a index, store, edit, etc.
        $this->authorizeResource(Level::class, 'level');
    }

    // 1. LISTAR NIVELES
    public function index()
    {
        // Traemos los niveles ordenados por su secuencia (1, 2, 3...)
        $levels = Level::orderBy('sequence_order', 'asc')->get();
        return view('levels.index', compact('levels'));
    }

    // 2. MOSTRAR FORMULARIO DE CREAR
    public function create()
    {
        return view('levels.create');
    }

    // 3. GUARDAR EN BASE DE DATOS
    public function store(LevelRequest $request)
    {
        $level = Level::create($request->validated());

        return redirect()->route('levels.index')
            ->withStatus('¡Nivel creado con éxito!');
    }

    // 4. MOSTRAR FORMULARIO DE EDITAR
    public function edit(Level $level)
    {
        return view('levels.edit', compact('level'));
    }

    // 5. ACTUALIZAR CAMBIOS
    public function update(LevelRequest $request, Level $level)
    {
        $level->update($request->validated());

        return redirect()->route('levels.index')
            ->withStatus('¡Nivel actualizado correctamente!');
    }

    // 6. ELIMINAR
    public function destroy(Level $level)
    {
        $level->delete();
        return redirect()->route('levels.index')
            ->withStatus('Nivel eliminado.');
    }
}