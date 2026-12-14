<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commis', function (Blueprint $table) {
            if (! Schema::hasColumn('commis', 'statut')) {
                $table->string('statut', 20)->default('actif')->after('avatar');
                $table->index('statut');
            }
        });
    }

    public function down(): void
    {
        Schema::table('commis', function (Blueprint $table) {
            if (Schema::hasColumn('commis', 'statut')) {
                $table->dropIndex(['statut']);
                $table->dropColumn('statut');
            }
        });
    }
};
