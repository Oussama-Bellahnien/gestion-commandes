<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ajoute la photo de profil (avatar) a la table users.
 *
 * La colonne stocke un chemin relatif sur le disque public, par exemple
 * "avatars/3kf9...jpg". Elle reste nullable : lorsqu'aucune photo n'a ete
 * televersee, l'application genere automatiquement un avatar aux initiales
 * de l'utilisateur (voir App\Support\AvatarImage).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('avatar');
        });
    }
};
