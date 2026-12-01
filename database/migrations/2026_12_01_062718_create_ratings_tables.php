<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_ratings', function (Blueprint $t) {
            $t->integer('id', true);
            $t->integer('attendee_id');
            $t->integer('event_id');
            $t->unsignedTinyInteger('rating');
            $t->text('comment')->nullable();
            $t->dateTime('rated_at')->useCurrent();
            $t->unique(['attendee_id', 'event_id']);
            $t->foreign('attendee_id')->references('id')->on('attendees');
            $t->foreign('event_id')->references('id')->on('events');
        });

        Schema::create('session_ratings', function (Blueprint $t) {
            $t->integer('id', true);
            $t->integer('attendee_id');
            $t->integer('session_id');
            $t->unsignedTinyInteger('rating');
            $t->dateTime('rated_at')->useCurrent();
            $t->unique(['attendee_id', 'session_id']);
            $t->foreign('attendee_id')->references('id')->on('attendees');
            $t->foreign('session_id')->references('id')->on('sessions');
        });

        DB::statement('ALTER TABLE event_ratings ADD CONSTRAINT chk_er CHECK (rating BETWEEN 1 AND 5)');
        DB::statement('ALTER TABLE session_ratings ADD CONSTRAINT chk_sr CHECK (rating BETWEEN 1 AND 5)');
    }

    public function down(): void
    {
        Schema::dropIfExists('session_ratings');
        Schema::dropIfExists('event_ratings');
    }
};