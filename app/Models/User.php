<?php

namespace App\Models;

// 1. TAMBAHKAN 'use' INI
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
// ... use lainnya

// 2. TAMBAHKAN 'implements JWTSubject'
class User extends Authenticatable implements JWTSubject
{
    // ... isi model Anda (use HasApiTokens, HasFactory, Notifiable;)

    // 3. TAMBAHKAN DUA FUNGSI DI BAWAH INI (di dalam class User)

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}