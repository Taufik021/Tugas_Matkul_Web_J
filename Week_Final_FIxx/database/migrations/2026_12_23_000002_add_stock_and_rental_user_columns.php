<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone', 20)->nullable()->after('role');
            });
        }

        if (! Schema::hasColumn('tools', 'stock')) {
            Schema::table('tools', function (Blueprint $table) {
                $table->unsignedInteger('stock')->default(1)->after('price_per_day');
            });
        }

        if (! Schema::hasColumn('rental_requests', 'user_id')) {
            Schema::table('rental_requests', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('tool_id')
                    ->constrained()
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('rental_requests', 'user_id')) {
            Schema::table('rental_requests', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }

        if (Schema::hasColumn('tools', 'stock')) {
            Schema::table('tools', function (Blueprint $table) {
                $table->dropColumn('stock');
            });
        }

        if (Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('phone');
            });
        }
    }
};
