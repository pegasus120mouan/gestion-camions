<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commis', function (Blueprint $table) {
            if (! Schema::hasColumn('commis', 'login')) {
                $table->string('login', 100)->nullable()->unique()->after('contact');
            }
            if (! Schema::hasColumn('commis', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('login')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('commis', function (Blueprint $table) {
            if (Schema::hasColumn('commis', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('commis', 'login')) {
                $table->dropUnique(['login']);
                $table->dropColumn('login');
            }
        });
    }
};
