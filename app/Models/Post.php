<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'photo_id', 'video_id', 'event_id', 'type', 'voir'])]
class Post extends Model
{
    use HasFactory;

    public const TYPE_PHOTO = 0;

    public const TYPE_VIDEO = 1;

    public const TYPE_EVENT = 2;

    /** Visibilite : 0 = moi uniquement, 1 = mes amis, 2 = tout le monde */
    public const VOIR = [0 => 'Moi uniquement', 1 => 'Mes amis', 2 => 'Tout le monde'];

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Photo::class);
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
