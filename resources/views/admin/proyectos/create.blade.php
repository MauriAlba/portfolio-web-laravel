@extends('admin.layouts.app')

@section('title', 'Nuevo Proyecto')
@section('header', 'Agregar Proyecto')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('proyectos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Nombre del Proyecto *</label>
                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                       value="{{ old('nombre') }}" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" 
                          rows="4">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="form-label">URL del Proyecto</label>
                <input type="url" name="url" class="form-control @error('url') is-invalid @enderror" 
                       value="{{ old('url') }}" placeholder="https://ejemplo.com">
                <small class="text-muted">Enlace al proyecto en línea (opcional)</small>
                @error('url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="form-label">Imagen del Proyecto</label>
                <input type="file" name="imagen" class="form-control @error('imagen') is-invalid @enderror" 
                       accept="image/*">
                <small class="text-muted">Formatos: JPG, PNG, GIF. Máx. 2MB (opcional)</small>
                @error('imagen')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar
                </button>
                <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection