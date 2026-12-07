<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'nik', 'phone', 'address', 'ktp_photo',
        'role', 'status', 'rejection_note', 'verified_at', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'verified_at'       => 'datetime',
            'password'          => 'hashed', // otomatis di-hash saat disimpan
        ];
    }

    // ---------- Relasi ----------
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    // ---------- Helper ----------
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /** Pinjaman yang masih berjalan / menunggu (anggota hanya boleh punya satu). */
    public function activeLoan(): ?Loan
    {
        return $this->loans()->whereIn('status', ['pending', 'approved'])->latest()->first();
    }
}
