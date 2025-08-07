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
        'email',
        'password',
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
    ];

    // add function to update the update a metadata field
    public function addMeta($key, $value): void
    {
        $metadata = $this->metadata;
        $metadata[$key] = $value;
        $this->metadata = $metadata;
        $this->save();
    }

    // add function to get the value of a metadata field
    public function getMeta($key)
    {
        $metadata = $this->metadata;
        return $metadata[$key];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isExporter(): bool
    {
        return $this->role === 'exporter';
    }

    public function isDca(): bool
    {
        return $this->role === 'dca';
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }

}
