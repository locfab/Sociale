<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['like', 'post_id', 'user_id'])]
class Like extends Model
{
    use HasFactory;

    /** Reactions disponibles : valeur stockee => classe emoji-css */
    public const REACTIONS = [
        1 => 'em---1',
        2 => 'em--1',
        3 => 'em-clap',
        4 => 'em-cop',
        5 => 'em-cry',
        6 => 'em-grin',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
