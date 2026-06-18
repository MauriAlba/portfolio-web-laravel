<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proyecto extends Model
{
    protected $table = 'proyectos';
    protected $fillable = [
        'nombre',
        'descripcion',
        'imagen',
        'url_demo',
        'url_github',
        'persona_id'
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    // Accesor para obtener URL completa de la imagen
    public function getImagenUrlAttribute()
    {
        if ($this->imagen) {
            return asset('storage/' . $this->imagen);
        }
        return asset('img/default-project.jpg');
    }
}
