<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proyectos = Proyecto::latest()->get();

        return view(
            'admin.proyectos.index',
            compact('proyectos')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.proyectos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:150',
            'descripcion' => 'nullable',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'url_demo' => 'nullable|url',
            'url_github' => 'nullable|url',
        ]);

        $imagenPath = null;

        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('proyectos', 'public');
        }

        Proyecto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'imagen' => $imagenPath,
            'url_demo' => $request->url_demo,
            'url_github' => $request->url_github,
            'persona_id' => 1,
        ]);

        return redirect()
            ->route('proyectos.index')
            ->with('success', 'Proyecto creado correctamente');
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
    public function edit(Proyecto $proyecto)
    {
        return view('admin.proyectos.edit', compact('proyecto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proyecto $proyecto)
    {
        $request->validate([
            'nombre' => 'required|max:150',
            'descripcion' => 'nullable',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'url_demo' => 'nullable|url',
            'url_github' => 'nullable|url',
        ]);

        $imagenPath = $proyecto->imagen;

        if ($request->hasFile('imagen')) {

            // eliminar imagen anterior
            if ($proyecto->imagen) {
                Storage::disk('public')->delete($proyecto->imagen);
            }

            $imagenPath = $request->file('imagen')->store('proyectos', 'public');
        }

        $proyecto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'imagen' => $imagenPath,
            'url_demo' => $request->url_demo,
            'url_github' => $request->url_github,
        ]);

        return redirect()
            ->route('proyectos.index')
            ->with('success', 'Proyecto actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if ($proyecto->imagen) {
            Storage::disk('public')->delete($proyecto->imagen);
        }

        $proyecto->delete();

        return redirect()
            ->route('proyectos.index')
            ->with('success', 'Proyecto eliminado');
    }
}
