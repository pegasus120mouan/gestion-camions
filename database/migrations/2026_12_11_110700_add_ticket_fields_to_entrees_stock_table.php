<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entrees_stock', function (Blueprint $table) {
            if (! Schema::hasColumn('entrees_stock', 'numero_ticket')) {
                $table->string('numero_ticket', 100)->nullable()->after('commentaire');
            }
            if (! Schema::hasColumn('entrees_stock', 'nom')) {
                $table->string('nom', 150)->nullable()->after('numero_ticket');
            }
            if (! Schema::hasColumn('entrees_stock', 'prenom')) {
                $table->string('prenom', 150)->nullable()->after('nom');
            }
            if (! Schema::hasColumn('entrees_stock', 'contact')) {
                $table->string('contact', 50)->nullable()->after('prenom');
            }
        });
    }

    public function down(): void
    {
        Schema::table('entrees_stock', function (Blueprint $table) {
            $cols = array_filter(
                ['numero_ticket', 'nom', 'prenom', 'contact'],
                fn ($col) => Schema::hasColumn('entrees_stock', $col)
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
