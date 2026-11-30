<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->unsignedBigInteger('id_agent')->nullable()->after('user_id');
            $table->string('numero_agent', 50)->nullable()->after('id_agent');
            $table->string('nom_agent')->nullable()->after('numero_agent');
            $table->string('statut', 20)->default('valide')->after('nom_agent');
            $table->timestamp('valide_at')->nullable()->after('statut');
            $table->unsignedBigInteger('caisse_mouvement_id')->nullable()->after('valide_at');
        });
    }

    public function down(): void
    {
        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->dropColumn([
                'id_agent',
                'numero_agent',
                'nom_agent',
                'statut',
                'valide_at',
                'caisse_mouvement_id',
            ]);
        });
    }
};
