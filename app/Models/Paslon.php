<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paslon extends Model
{
    protected $fillable = ['nomor', 'nama', 'foto'];

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    // Path relatif supaya foto tetap muncul walau APP_URL tidak cocok
    protected function fotoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->foto ? '/storage/' . $this->foto : null);
    }
}
