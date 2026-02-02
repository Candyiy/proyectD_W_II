<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use OwenIt\Auditing\Contracts\Auditable;

class Documento extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use Cachable;
    protected $table = 'documentos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'precio',
        'archivo',
        'estado',
        'cantidad_vista',
        'id_user',
    ];


    public function compras()
    {
        return $this->hasMany(Compra::class, 'documento_id');
    }

}
