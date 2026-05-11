<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
  // Adiciona 'role' nos campos permitidos
protected $fillable = [
    'name',
    'username',  // ← precisa estar aqui
    're',
    'email',
    'password',
    'role',
];


// Métodos auxiliares de verificação
public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function isUser(): bool
{
    return $this->role === 'user';
}

    public function movimentacoes()
    {
        return $this->hasMany(Movimentacao::class);
    }
}
