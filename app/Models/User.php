<?php

namespace App\Models;

// Menggunakan Authenticatable dari library MongoDB Laravel
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Arahkan Laravel ke koneksi MongoDB
    protected $connection = 'mongodb';

    // Nama collection di MongoDB
    protected $collection = 'users';

    // Data yang boleh diisi
    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'role', 
    ];

    // Data yang disembunyikan
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Otomatis nge-hash password
    protected $casts = [
        'password' => 'hashed',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}