<?php

use App\Enums\RideStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rides', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('university_id')->constrained('universities')->restrictOnDelete();
            $table->char('series_id', 36)->nullable();
            $table->string('from_location', 150);
            $table->string('to_location', 150);
            $table->string('ride_type', 20);
            $table->date('ride_date');
            $table->time('ride_time');
            $table->unsignedTinyInteger('total_seats');
            $table->unsignedTinyInteger('available_seats');
            $table->unsignedInteger('price_per_seat');
            $table->boolean('women_only')->default(false);
            $table->string('notes', 500)->nullable();
            $table->string('status', 20)->default(RideStatus::Open->value);
            $table->timestamps();

            $table->index(['university_id', 'ride_date', 'status']);
            $table->index(['driver_id', 'ride_date']);
            $table->index('series_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};
