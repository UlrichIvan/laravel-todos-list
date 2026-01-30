<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Mockery\Generator\StringManipulation\Pass\Pass;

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
        "photo",
        "google_id",
        "email_verified",
        "company",
        "actived",
        "code"
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        "google_id",
        "code"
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
        ];
    }
    public function password_forget(): HasOne
    {
        return $this->hasOne(PasswordForget::class);
    }

    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class);
    }

    public function todosCompleted(): HasMany
    {
        return $this->hasMany(Todo::class)->where("done", true);
    }
    public function todosNotCompleted(): HasMany
    {
        return $this->hasMany(Todo::class)->where("done", false);
    }
    public function avatar(string $path = "")
    {
        return $path ? sprintf("/%s/%s", "storage", $path) : null;
    }
}
