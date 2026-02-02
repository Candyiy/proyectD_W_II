<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;

class Roles extends Model
{
    use Cachable;
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
