<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Coffee;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Filters\V1\AuthorFilter;
use App\Permissions\V1\Abilities;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    /**
 * The value stored inside the token to identify the user (the user id).
 */
    public function getJWTIdentifier()
    {
         return $this->getKey();
    }

/**
 * Extra data stored in the token payload. Empty for now;
 * Step 20 adds the user's abilities here.
 */
   public function getJWTCustomClaims()
{
    return [
        'abilities' => Abilities::getAbilities($this),
    ];
}

    /**
 * The coffees created by this user (one user has many coffees).
 */
   public function coffees(): HasMany
    {
         return $this->hasMany(Coffee::class);
    }

public function scopeFilter(
    Builder $builder,
    AuthorFilter $filters
): Builder {
    return $filters->apply($builder);
}


/**
 * Check whether the current JWT contains a specific ability.
 */

public function tokenCan(string $ability): bool
{
    try {
        $abilities = JWTAuth::parseToken()
            ->getPayload()
            ->get('abilities') ?? [];

        return in_array($ability, $abilities, true);

    } catch (\Throwable $e) {
        return false;
    }
}



}
