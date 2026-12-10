<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Scope ride chat messages to an individual passenger booking thread.
     */
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table): void {
            $table->foreignId('booking_id')
                ->nullable()
                ->after('ride_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->index(['ride_id', 'booking_id', 'id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table): void {
            $table->dropIndex(['ride_id', 'booking_id', 'id']);
            $table->dropConstrainedForeignId('booking_id');
        });
    }
};
