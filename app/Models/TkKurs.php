<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TkKurs extends Model
{
    protected $table = "tk_kurse";
    protected $fillable = [
        'nummer',
        'notiz',
        'titel',
        "datum",
        'kursplätze',
        'restplätze',
        'leiter',
        'leiter2',
        "kommentar",
    ];

    public function getRouteKeyName(): string
    {
        return 'nummer';
    }

    public function buchungen(): HasMany
    {
        return $this->hasMany(TkBuchung::class, "kursnummer", "nummer");
    }
}

