<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_couples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('groom_name');
            $table->string('groom_nickname')->nullable();
            $table->string('groom_photo')->nullable();
            $table->text('groom_parents')->nullable();
            $table->text('groom_bio')->nullable();
            $table->string('bride_name');
            $table->string('bride_nickname')->nullable();
            $table->string('bride_photo')->nullable();
            $table->text('bride_parents')->nullable();
            $table->text('bride_bio')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_couples');
    }
};