<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Foto extends Model
{
    use HasFactory;

    protected $fillable = [
        'idvacacion',
        'ruta',
    ];

    public function vacacion() : BelongsTo
    {
        return $this->belongsTo(Vacacion::class, 'idvacacion');
    }
}