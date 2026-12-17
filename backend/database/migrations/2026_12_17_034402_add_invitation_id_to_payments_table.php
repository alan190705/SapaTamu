<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('invitation_id')
                ->nullable()
                ->after('user_id')
                ->constrained('invitations')
                ->nullOnDelete();

            $table->index(['invitation_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['invitation_id', 'status']);
            $table->dropConstrainedForeignId('invitation_id');
        });
    }
};
