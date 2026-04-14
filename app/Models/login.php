<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Login extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'logins';

    protected $fillable = [
        'gmail',
        'sandi',
    ];

    public function getAuthPassword()
    {
        return $this->sandi;
    }

    public function getAuthIdentifierName()
    {
        return 'gmail';
    }
}
