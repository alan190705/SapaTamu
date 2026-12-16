<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // Akad, Resepsi, dll
            $table->dateTime('event_at')->nullable();
            $table->string('location_name')->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('maps_url')->nullable();
            $table->timestamps();

            $table->index(['invitation_id', 'event_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_events');
    }
};