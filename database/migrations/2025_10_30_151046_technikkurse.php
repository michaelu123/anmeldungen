<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tk_kurse', function (Blueprint $table) {
            $table->id();
            $table->string('nummer')->unique();
            $table->text('notiz');
            $table->text('titel');
            $table->date("datum");
            $table->unsignedTinyInteger('kursplätze');
            $table->unsignedTinyInteger('restplätze');
            $table->text('leiter');
            $table->text('leiter2')->nullable();
            $table->timestamps();
        });

        Schema::create('tk_buchungen', function (Blueprint $table) {
            $table->id();
            $table->timestamp("zeitstempel");
            $table->text('notiz');
            $table->string("email");
            $table->unsignedInteger("mitgliedsnummer")->nullable();
            $table->string("kursnummer")->index(); // TODO refer kurse.nummer
            $table->string("anrede");
            $table->string("vorname");
            $table->string("nachname");
            $table->integer("postleitzahl");
            $table->string("ort");
            $table->string("strasse_nr");
            $table->string("telefonnr");
            $table->string("kontoinhaber");
            $table->string("bank");
            $table->string("iban");
            $table->boolean("lastschriftok");
            $table->date("eingezogen")->nullable();
            $table->unsignedInteger("betrag")->nullable();
            $table->timestamps();
        });

        Schema::create('tk_emailverifikation', function (Blueprint $table) {
            $table->id();
            $table->timestamp("zeitstempel");
            $table->boolean("angemeldet");
            $table->string("email");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tk_kurse');
        Schema::dropIfExists('tk_buchungen');
        Schema::dropIfExists('tk_emailverifikation');
        //
    }
};
