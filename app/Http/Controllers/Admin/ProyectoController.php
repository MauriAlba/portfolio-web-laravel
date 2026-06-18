<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProyectoController extends Controller
{
    public function index()
    {
        $proyectos = Proyecto::orderBy('id', 'desc')->get();
        return view('admin.proyectos.index', compact('proyectos'));
    }
    
    public function create()
    {
        return view('admin.proyectos.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:150',
            'descripcion' => 'nullable',
            'url' => 'nullable|url',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $datos = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'url' => $request->url,
            'persona_id' => 1, // Asumiendo persona ID 1
        ];
        
        // Subir imagen si existe
        if ($request->hasFile('imagen')) {
            $rutaImagen = $request->file('imagen')->store('proyectos', 'public');
            $datos['imagen'] = $rutaImagen;
        }
        
        Proyecto::create($datos);
        
        return redirect()
            ->route('proyectos.index')
            ->with('success', 'Proyecto creado correctamente');
    }
    
    public function edit(Proyecto $proyecto)
    {
        $proyecto = Proyecto::findOrFail($proyecto->id);

        return view('admin.proyectos.edit', compact('proyecto'));
    }
    
    public function update(Request $request, Proyecto $proyecto)
    {
        $request->validate([
            'nombre' => 'required|max:150',
            'descripcion' => 'nullable',
            'url' => 'nullable|url',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $datos = [
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'url' => $request->url,
        ];
        
        // Subir nueva imagen y eliminar la anterior
        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($proyecto->imagen && Storage::disk('public')->exists($proyecto->imagen)) {
                Storage::disk('public')->delete($proyecto->imagen);
            }
            
            $rutaImagen = $request->file('imagen')->store('proyectos', 'public');
            $datos['imagen'] = $rutaImagen;
        }
        
        $proyecto = Proyecto::findOrFail($proyecto->id);
        $proyecto->update($datos);
        
        return redirect()
            ->route('proyectos.index')
            ->with('success', 'Proyecto actualizado correctamente');
    }
    
    public function destroy(Proyecto $proyecto)
    {
        // Eliminar la imagen si existe
        if ($proyecto->imagen && Storage::disk('public')->exists($proyecto->imagen)) {
            Storage::disk('public')->delete($proyecto->imagen);
        }
        
        $proyecto->delete();
        
        return redirect()
            ->route('proyectos.index')
            ->with('success', 'Proyecto eliminado correctamente');
    }
}