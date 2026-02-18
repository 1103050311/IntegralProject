<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Persona extends Model
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = [
        'nombre',
        'apellidoPaterno',
        'apellidoMaterno',
        'fechaDeNacimiento',
        'curp',
        'genero'
    ];

    public function direcciones(): HasMany
    {
        return $this->hasMany(Direccion::class);
    }

    public function peliculas(): BelongsToMany
    {
        return $this->belongsToMany(Pelicula::class)->withTimestamps();
    }
}
