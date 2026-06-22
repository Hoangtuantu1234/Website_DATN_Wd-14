<?php

namespace App\Models;

<<<<<<< Updated upstream
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
=======
>>>>>>> Stashed changes
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

<<<<<<< Updated upstream
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
=======
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'avatar', 'bio', 'phone',
        'google_id', 'facebook_id', 'two_factor_enabled', 'two_factor_secret', 'is_active',
        'points', 'unlocked_badge_ids',
    ];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret'];
>>>>>>> Stashed changes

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
<<<<<<< Updated upstream
=======
            'two_factor_enabled' => 'boolean',
            'is_active' => 'boolean',
            'unlocked_badge_ids' => 'array',
>>>>>>> Stashed changes
        ];
    }
}
