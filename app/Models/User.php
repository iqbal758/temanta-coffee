<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

   // app/Models/User.php

protected $fillable = [
    'name',
    'email',
    'password',
    'role', // Tambahkan ini
];

public function isAdmin(): bool { 
    return $this->role === 'admin'; 
}
public function isUser(): bool { 
    return $this->role === 'user'; 
}
public function isKasir(): bool { 
    return $this->role === 'kasir'; 
}

}