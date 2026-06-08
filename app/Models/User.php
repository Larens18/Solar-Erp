<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\DB;
use App\Models\Student;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'app_user_type'     => 'array',
        ];
    }
    /**
     * Accessor for full name.
     */
    public function getNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /**
     * Avatar URL — returns the uploaded profile if present, else null.
     * Mirrors the path used in layouts/header.blade.php.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if (empty($this->profile)) {
            return null;
        }
        return asset('uploads/user_profile/' . $this->id . '/' . $this->profile);
    }

    /**
     * Relationship: A User can have one associated Dealer.
     */
    public function dealer()
    {
        return $this->hasOne(Dealer::class, 'user_id', 'id');
    }
}

