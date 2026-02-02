<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use OwenIt\Auditing\Contracts\Auditable;
use GeneaLabs\LaravelModelCaching\Traits\Cachable;

class Compra extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    use Cachable;
    protected $table = 'compras';
    protected $primaryKey = 'id';
    protected $fillable = [
        'estado',
        'documento_id',
        'user_id',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class, 'documento_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
