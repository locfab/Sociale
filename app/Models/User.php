<?php

namespace App\Models;

use App\Models\Concerns\Friendable;
use Cmgmyr\Messenger\Traits\Messagable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'profil', 'couverture'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use Friendable, HasFactory, Messagable, Notifiable;

    public const TYPE_USER = 0;

    public const TYPE_SUPER = 1;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'profil' => 'boolean',
            'couverture' => 'boolean',
        ];
    }

    public function isSuper(): bool
    {
        return (int) $this->type === self::TYPE_SUPER;
    }

    /** Libelle du statut de la relation avec un autre utilisateur ("" si aucune). */
    public function getNameFriendship(self $other): string
    {
        $friendship = $this->getFriendship($other);

        return match ($friendship?->status) {
            Friendship::PENDING => $friendship->sender_id === $this->id ? 'Demande envoyée' : 'Demande reçue',
            Friendship::ACCEPTED => 'Kamarade',
            Friendship::DENIED => 'Refusé',
            Friendship::BLOCKED => 'Bloqué',
            default => '',
        };
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }
}
