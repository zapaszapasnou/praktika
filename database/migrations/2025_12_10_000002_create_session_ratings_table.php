<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Session ratings (3NF).
 *
 * Bound to session_registrations (registration + session): an attendee can only rate a session
 * they signed up for; attendee and session are reachable via that row.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_ratings', function (Blueprint $table) {
            $table->id();
            $table->integer('session_registration_id');         // -> session_registrations.id
            $table->unsignedTinyInteger('rating');              // 1..5
            $table->timestamp('created_at')->useCurrent();

            $table->unique('session_registration_id');
            $table->foreign('session_registration_id')->references('id')->on('session_registrations')->cascadeOnDelete();
        });

        try {
            DB::statement('ALTER TABLE session_ratings ADD CONSTRAINT chk_session_ratings_rating CHECK (rating BETWEEN 1 AND 5)');
        } catch (\Throwable $e) {
            // see event_ratings
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('session_ratings');
    }
};
