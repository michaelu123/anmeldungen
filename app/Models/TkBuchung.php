<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TkBuchung extends Model
{
    protected $table = "tk_buchungen";

    protected $fillable = [
        "zeitstempel",
        "email",
        "mitgliedsnummer",
        "kursnummer",
        "anrede",
        "vorname",
        "nachname",
        "postleitzahl",
        "ort",
        "strasse_nr",
        "telefonnr",
        "kontoinhaber",
        "bank",
        "iban",
        "lastschriftok",
        "eingezogen",
        "betrag",
    ];

    public function kurs(): BelongsTo
    {
        return $this->belongsTo(TkKurs::class, "kursnummer", "nummer");
    }
}