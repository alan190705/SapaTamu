<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['package_id']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE payments MODIFY package_id BIGINT UNSIGNED NULL');
        } else {
            Schema::table('payments', function (Blueprint $table) {
                $table->unsignedBigInteger('package_id')->nullable()->change();
            });
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('package_id')
                ->references('id')
                ->on('packages')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['package_id']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE payments MODIFY package_id BIGINT UNSIGNED NOT NULL');
        } else {
            Schema::table('payments', function (Blueprint $table) {
                $table->unsignedBigInteger('package_id')->nullable(false)->change();
            });
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('package_id')
                ->references('id')
                ->on('packages')
                ->restrictOnDelete();
        });
    }
};
