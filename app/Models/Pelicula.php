<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelicula extends Model
{
    use HasFactory;


    protected $table = 'peliculas';
    protected $fillable = [
        'titulo',
        'director',
        'añoDeEstreno',
        'genero_id',
    ];

    public function personas(): BelongsToMany
    {
        return $this->belongsToMany(Persona::class);
    }

    public function genero(): BelongsTo
    {
        return $this->belongsTo(Genero::class);
    }
}
