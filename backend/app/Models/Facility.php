<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Facility extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function kosts(): BelongsToMany
    {
        return $this->belongsToMany(Kost::class, 'kost_facilities');
    }
}
