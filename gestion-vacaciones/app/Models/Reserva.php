<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'iduser',
        'idvacacion',
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'iduser');
    }

    public function vacacion() : BelongsTo
    {
        return $this->belongsTo(Vacacion::class, 'idvacacion');
    }
}
