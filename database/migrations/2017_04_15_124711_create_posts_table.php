<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // 0 = pas de media de ce type (pas de cle etrangere, comme a l'origine)
            $table->unsignedBigInteger('photo_id')->default(0);
            $table->unsignedBigInteger('video_id')->default(0);
            $table->unsignedBigInteger('event_id')->default(0);
            // 0 = photo, 1 = video, 2 = evenement
            $table->integer('type');
            // 0 = moi uniquement, 1 = mes amis, 2 = tout le monde
            $table->integer('voir');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
