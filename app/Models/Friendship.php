<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Relation d'amitie (sender -> recipient), table "friendships".
 * Port local du paquet hootlex/laravel-friendships (abandonne, incompatible Laravel >= 9
 * car il appelle Event::fire()). Groupes d'amis non repris (jamais utilises).
 */
class Friendship extends Model
{
    public const PENDING = 0;

    public const ACCEPTED = 1;

    public const DENIED = 2;

    public const BLOCKED = 3;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function fillRecipient(Model $recipient): static
    {
        return $this->fill([
            'recipient_id' => $recipient->getKey(),
            'recipient_type' => $recipient->getMorphClass(),
        ]);
    }

    public function scopeWhereRecipient(Builder $query, Model $model): Builder
    {
        return $query->where('recipient_id', $model->getKey())
            ->where('recipient_type', $model->getMorphClass());
    }

    public function scopeWhereSender(Builder $query, Model $model): Builder
    {
        return $query->where('sender_id', $model->getKey())
            ->where('sender_type', $model->getMorphClass());
    }

    public function scopeBetweenModels(Builder $query, Model $a, Model $b): Builder
    {
        return $query->where(function ($in) use ($a, $b) {
            $in->where(fn ($q) => $q->whereSender($a)->whereRecipient($b))
                ->orWhere(fn ($q) => $q->whereSender($b)->whereRecipient($a));
        });
    }
}
