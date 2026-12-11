<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    protected $fillable = ['paslon_id'];

    public function paslon(): BelongsTo
    {
        return $this->belongsTo(Paslon::class);
    }
}
