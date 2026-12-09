<?php

namespace App\Models\Concerns;

use App\Models\Friendship;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * API d'amitie utilisee par l'application (port de hootlex/laravel-friendships).
 */
trait Friendable
{
    public function friends(): MorphMany
    {
        return $this->morphMany(Friendship::class, 'sender');
    }

    /** Envoie une demande d'ami (false si une relation existe deja). */
    public function befriend(Model $recipient): Friendship|false
    {
        if (! $this->canBefriend($recipient)) {
            return false;
        }

        $friendship = (new Friendship)->fillRecipient($recipient)->fill(['status' => Friendship::PENDING]);
        $this->friends()->save($friendship);

        return $friendship;
    }

    public function unfriend(Model $recipient): ?bool
    {
        return $this->findFriendship($recipient)->delete() > 0;
    }

    public function hasFriendRequestFrom(Model $sender): bool
    {
        return $this->findFriendship($sender)->whereSender($sender)->where('status', Friendship::PENDING)->exists();
    }

    public function hasSentFriendRequestTo(Model $recipient): bool
    {
        return Friendship::whereSender($this)->whereRecipient($recipient)->where('status', Friendship::PENDING)->exists();
    }

    public function isFriendWith(Model $other): bool
    {
        return $this->findFriendship($other)->where('status', Friendship::ACCEPTED)->exists();
    }

    public function acceptFriendRequest(Model $sender): int
    {
        return $this->findFriendship($sender)->whereRecipient($this)->update(['status' => Friendship::ACCEPTED]);
    }

    public function denyFriendRequest(Model $sender): int
    {
        return $this->findFriendship($sender)->whereRecipient($this)->update(['status' => Friendship::DENIED]);
    }

    public function blockFriend(Model $recipient): Friendship
    {
        if (! $this->isBlockedBy($recipient)) {
            $this->findFriendship($recipient)->delete();
        }

        $friendship = (new Friendship)->fillRecipient($recipient)->fill(['status' => Friendship::BLOCKED]);
        $this->friends()->save($friendship);

        return $friendship;
    }

    public function unblockFriend(Model $recipient): int
    {
        return $this->findFriendship($recipient)->whereSender($this)->delete();
    }

    public function getFriendship(Model $other): ?Friendship
    {
        return $this->findFriendship($other)->first();
    }

    /** Toutes mes relations (tous statuts). */
    public function getAllFriendships(): Collection
    {
        return $this->findFriendships()->get();
    }

    /** Mes amis (utilisateurs avec une relation acceptee). */
    public function getFriends(): Collection
    {
        $friendships = $this->findFriendships(Friendship::ACCEPTED)->get(['sender_id', 'recipient_id']);
        $ids = array_merge($friendships->pluck('sender_id')->all(), $friendships->pluck('recipient_id')->all());

        return static::query()->where('id', '!=', $this->getKey())->whereIn('id', $ids)->get();
    }

    public function hasBlocked(Model $recipient): bool
    {
        return $this->friends()->whereRecipient($recipient)->where('status', Friendship::BLOCKED)->exists();
    }

    public function isBlockedBy(Model $other): bool
    {
        return $other->hasBlocked($this);
    }

    public function canBefriend(Model $recipient): bool
    {
        // J'avais bloque ce user puis je change d'avis : je debloque et je peux redemander.
        if ($this->hasBlocked($recipient)) {
            $this->unblockFriend($recipient);

            return true;
        }

        $friendship = $this->getFriendship($recipient);

        // Une demande refusee peut etre renvoyee ; toute autre relation existante empeche une nouvelle demande.
        return ! $friendship || $friendship->status == Friendship::DENIED;
    }

    private function findFriendship(Model $other): Builder
    {
        return Friendship::betweenModels($this, $other);
    }

    private function findFriendships(?int $status = null): Builder
    {
        $query = Friendship::where(fn ($q) => $q->whereSender($this)->orWhere(fn ($q2) => $q2->whereRecipient($this)));

        return $status === null ? $query : $query->where('status', $status);
    }
}
