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

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'birth_date',
        'job_type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'birth_date' => 'date',
    ];

    // Role constants
    const ROLE_ADMIN = 'admin';
    const ROLE_SISWA_MAGANG = 'siswa_magang';
    const ROLE_MAHASISWA_MAGANG = 'mahasiswa_magang';

    // Role management methods
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function isAdmin()
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    public function isSiswaMagang()
    {
        return $this->hasRole(self::ROLE_SISWA_MAGANG);
    }

    public function isMahasiswaMagang()
    {
        return $this->hasRole(self::ROLE_MAHASISWA_MAGANG);
    }

    public function assignRole($role)
    {
        $validRoles = [self::ROLE_ADMIN, self::ROLE_SISWA_MAGANG, self::ROLE_MAHASISWA_MAGANG];
        if (in_array($role, $validRoles)) {
            $this->role = $role;
            $this->save();
        }
    }
}
