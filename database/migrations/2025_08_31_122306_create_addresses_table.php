<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();

            // Relation utilisateur
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Champs du système d'adressage guinéen
            $table->string('house_number')->nullable();
            $table->string('street_name')->nullable();
            $table->string('quartier');
            $table->string('commune');
            $table->string('prefecture')->nullable();
            $table->string('landmark')->nullable();

            // Type et usage
            $table->string('address_type')->nullable();    // résidentielle, commerciale, institutionnelle, autre
            $table->string('building_type')->nullable();   // maison, immeuble, bureau...

            // Photo du bâtiment
            $table->string('photo')->nullable();

            // Coordonnées GPS
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
