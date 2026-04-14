<?php

namespace App\Http\Controllers;

use App\Models\Positions;
use App\Models\Departament;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    // LISTAR PUESTOS
    public function index()
    {
        $positions = Positions::with('departament')
            ->orderBy('name')
            ->paginate(10);

        // Para el formulario de alta
        $departaments = Departament::where('active', true)
            ->orderBy('name')
            ->get();
        
        return view('positions.index', compact('positions', 'departaments'));
    }

    // GUARDAR NUEVO PUESTO
    public function store(Request $request)
    {
        $validated = $request->validate([
            'departament_id' => 'required|exists:departaments,id',
            'name'          => 'required|string|max:255',
            'code'          => 'nullable|string|max:50',
            'base_salary'   => 'nullable|numeric',
            'description'   => 'nullable|string',
            'active'        => 'nullable|boolean',
        ]);

        $validated['active'] = $request->boolean('active');

        Positions::create($validated);

        return redirect()
            ->route('positions.index')
            ->with('success', 'Puesto creado correctamente.');
    }

    // FORMULARIO DE EDICIÓN
    public function edit(Positions $position)
    {
        $departaments = Departament::where('active', true)
            ->orderBy('name')
            ->get();

        return view('positions.edit', compact('position', 'departaments'));
    }

    // ACTUALIZAR
    public function update(Request $request, Positions $position)
    {
        $validated = $request->validate([
            'departament_id' => 'required|exists:departaments,id',
            'name'          => 'required|string|max:255',
            'code'          => 'nullable|string|max:50',
            'base_salary'   => 'nullable|numeric',
            'description'   => 'nullable|string',
            'active'        => 'nullable|boolean',
        ]);

        $validated['active'] = $request->boolean('active');

        $position->update($validated);

        return redirect()
            ->route('positions.index')
            ->with('success', 'Puesto actualizado correctamente.');
    }

    // ELIMINAR
    public function destroy(Positions $position)
    {
        $position->delete();

        return redirect()
            ->route('positions.index')
            ->with('success', 'Puesto eliminado correctamente.');
    }
}
