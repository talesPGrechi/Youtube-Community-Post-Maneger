<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Channel extends Model
{
    //

    protected $table = "channels";

    protected $fillable = [
        'nome',
        'identificador',
    ];

    public function posts(): HasMany{
        return $this->hasMany(Post::class);
    }
}
