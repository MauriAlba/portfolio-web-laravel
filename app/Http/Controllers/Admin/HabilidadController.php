<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Habilidad;
use Illuminate\Http\Request;

class HabilidadController extends Controller
{
    public function index()
    {
        $habilidades = Habilidad::orderBy(
            'porcentaje',
            'desc'
        )->get();

        return view(
            'admin.habilidades.index',
            compact('habilidades')
        );
    }


    public function create()
    {
        return view('admin.habilidades.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'porcentaje' => 'required|integer|min:0|max:100',
        ]);

        Habilidad::create([
            'nombre' => $request->nombre,
            'porcentaje' => $request->porcentaje,
            'persona_id' => 1,
        ]);

        return redirect()
            ->route('habilidades.index')
            ->with('success', 'Habilidad creada correctamente.');
    }

    public function edit(Habilidad $habilidade)
    {
        return view(
            'admin.habilidades.edit',
            ['habilidad' => $habilidade]
        );
    }

    public function update(Request $request, Habilidad $habilidade)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'porcentaje' => 'required|integer|min:0|max:100',
        ]);

        $habilidade->update([
            'nombre' => $request->nombre,
            'porcentaje' => $request->porcentaje,
        ]);

        return redirect()
            ->route('habilidades.index')
            ->with('success', 'Habilidad actualizada.');
    }

    public function destroy(Habilidad $habilidade)
    {
        $habilidade->delete();

        return redirect()
            ->route('habilidades.index')
            ->with('success', 'Habilidad eliminada.');
    }
}
