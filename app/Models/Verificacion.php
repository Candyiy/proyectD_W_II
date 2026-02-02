<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 
use GeneaLabs\LaravelModelCaching\Traits\Cachable;

class Verificacion extends Model
{
    
    use Cachable;
    protected $table = 'verificacions';
    protected $primaryKey = 'id';
    protected $fillable = [
        'compra_id',
        'user_id',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }
}
