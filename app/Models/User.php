<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function hasRole(string $roleName): bool
    {
        // Handle role aliases for backward compatibility
        $roleAliases = [
            'keuangan' => 'bagian_keuangan',
            'siswa' => 'pendaftar'
        ];
        
        $actualRole = $roleAliases[$roleName] ?? $roleName;
        
        return $this->role === $actualRole || $this->role === $roleName;
    }

    public function getDashboardRoute(): string
    {
        switch($this->role) {
            case 'admin':
            case 'admin_panitia':
                return '/admin/dashboard';
            case 'verifikator':
                return '/verifikator/dashboard';
            case 'keuangan':
            case 'bagian_keuangan':
                return '/keuangan/dashboard';
            case 'kepala_sekolah':
                return '/kepala/dashboard';
            case 'siswa':
            case 'calon_siswa':
                // Redirect siswa ke halaman bukti pendaftaran
                $registration = \App\Models\Registration::where('user_id', $this->id)->first();
                return $registration ? '/registrations/' . $registration->id : '/pendaftaran';
            case 'pendaftar':
                return '/dashboard';
            default:
                return '/dashboard';
        }
    }
}
