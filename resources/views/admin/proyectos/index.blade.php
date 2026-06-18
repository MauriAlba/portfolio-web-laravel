@extends('admin.layouts.app')

@section('title', 'Proyectos')
@section('header', 'Gestión de Proyectos')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Listado de Proyectos</h5>
        <a href="{{ route('proyectos.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Nuevo Proyecto
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>URL</th>
                        <th width="150">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proyectos as $proyecto)
                    <tr>
                        <td>
                            @if($proyecto->imagen)
                                <img src="{{ asset('storage/' . $proyecto->imagen) }}" 
                                     alt="{{ $proyecto->nombre }}"
                                     style="width: 50px; height: 50px; object-fit: cover;"
                                     class="rounded">
                            @else
                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                     style="width: 50px; height: 50px;">
                                    <i class="fas fa-image text-white"></i>
                                </div>
                            @endif
                        </td>
                        <td>{{ $proyecto->nombre }}</td>
                        <td>{{ Str::limit($proyecto->descripcion, 50) }}</td>
                        <td>
                            @if($proyecto->url)
                                <a href="{{ $proyecto->url }}" target="_blank" class="text-decoration-none">
                                    <i class="fas fa-external-link-alt"></i> Ver
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('proyectos.edit', $proyecto) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <form action="{{ route('proyectos.destroy', $proyecto) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('¿Eliminar este proyecto?')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No hay proyectos registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection