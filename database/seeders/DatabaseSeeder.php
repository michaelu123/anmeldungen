<?php

namespace Database\Seeders;

use App\Models\TkBuchung;
use App\Models\TkKurs;
// use App\Models\User;
use Illuminate\Database\Seeder;
// use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory()->create([
        //     'name' => 'User',
        //     'email' => 'user@example.com',
        //     'email_verified_at' => now(),
        //     'password' => bcrypt('password'), // password
        //     'remember_token' => Str::random(10),
        // ]);

        TkKurs::create([
            'nummer' => "K001",
            'titel' => "Kurs1",
            "datum" => date("Y-n-d", mktime(0, 0, 0, 5, 10, 2026)),
            'kursplätze' => 8,
            'restplätze' => 8,
            'leiter' => "ich",
        ]);
        TkKurs::create([
            'nummer' => "K002",
            'titel' => "Kurs2",
            "datum" => date("Y-n-d", mktime(0, 0, 0, 6, 11, 2026)),
            'kursplätze' => 7,
            'restplätze' => 7,
            'leiter' => "du",
        ]);
        TkBuchung::create([
            "zeitstempel" => now(),
            "email" => "a@x.de",
            "mitgliedsnummer" => 12345,
            "kursnummer" => "K001",
            "anrede" => "Herr",
            "vorname" => "Vname1",
            "nachname" => "Nname1",
            "postleitzahl" => 12345,
            "ort" => "Ort1",
            "strasse_nr" => "Strasse1 11",
            "telefonnr" => "08912345",
            "kontoinhaber" => "Vname1 Nname1",
            "bank" => "Bank1",
            "iban" => "DE001",
            "lastschriftok" => 1,
        ]);
        TkBuchung::create([
            "zeitstempel" => now(),
            "email" => "b@x.de",
            "mitgliedsnummer" => 12346,
            "kursnummer" => "K001",
            "anrede" => "Herr",
            "vorname" => "Vname2",
            "nachname" => "Nname2",
            "postleitzahl" => 22345,
            "ort" => "Ort2",
            "strasse_nr" => "Strasse2 22",
            "telefonnr" => "08912346",
            "kontoinhaber" => "Vname2 Nname2",
            "bank" => "Bank2",
            "iban" => "DE002",
            "lastschriftok" => 1,
        ]);
        TkBuchung::create([
            "zeitstempel" => now(),
            "email" => "c1@x.de",
            "mitgliedsnummer" => 12347,
            "kursnummer" => "K002",
            "anrede" => "Herr",
            "vorname" => "Vname3",
            "nachname" => "Nname3",
            "postleitzahl" => 32345,
            "ort" => "Ort3",
            "strasse_nr" => "Strasse3 33",
            "telefonnr" => "08912347",
            "kontoinhaber" => "Vname3 Nname3",
            "bank" => "Bank3",
            "iban" => "DE003",
            "lastschriftok" => 1,
        ]);
    }
}
