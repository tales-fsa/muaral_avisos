<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    const CREATED_AT = null;
    const UPDATED_AT = null;

    protected $fillable = [
        'nome',
        'email',
        'password',
    ];

    public function avisos() :HasMany
    {
        return $this->hasMany(Aviso::class);
    }
}
