<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Event ratings (3NF).
 *
 * The rating belongs to a registration (attendee + ticket => event). Attendee and event are therefore
 * NOT duplicated here (that would break 3NF); they are reachable via registrations.
 * Types of FK columns match the dump (INT(11) signed).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_ratings', function (Blueprint $table) {
            $table->id();
            $table->integer('registration_id');                 // -> registrations.id
            $table->unsignedTinyInteger('rating');              // 1..5
            $table->text('comment')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique('registration_id');                  // one rating per attended event
            $table->foreign('registration_id')->references('id')->on('registrations')->cascadeOnDelete();
        });

        try {
            DB::statement('ALTER TABLE event_ratings ADD CONSTRAINT chk_event_ratings_rating CHECK (rating BETWEEN 1 AND 5)');
        } catch (\Throwable $e) {
            // very old MySQL without CHECK support: the range is validated in the application
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('event_ratings');
    }
};
