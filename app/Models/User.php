<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    // Mengaktifkan fitur factory dan notifikasi.
    use HasFactory, Notifiable;

    // Menentukan data yang boleh disimpan ke database
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Menyembunyikan password dan remember token.
    protected $hidden = [
        'password',
        'remember_token',
    ];

        // Mengatur format data email dan password
        protected function casts(): array
        {
            return [
                'email_verified_at' => 'datetime',
                'password' => 'hashed',
            ];
        }
        // Menghubungkan User dengan banyak data Like.
        public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }
}
