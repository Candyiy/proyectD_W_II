<?php

use Livewire\Component;
use App\Models\Documento;
use App\Models\Compra;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
new class extends Component
{
    public $itemSeleccionado;
    public $puedeComprar = true;
    public $puedeVerPDF = false;
    public $mensaje = '';

    public function mount($item)
    {
        $this->itemSeleccionado = Cache::remember("documento_{$item}", 60, function() use ($item) {
            return Documento::findOrFail($item);
        });

        $this->actualizarEstadoCompra();
    }

    public function actualizarEstadoCompra()
    {
        $userId = Auth::id();
        $docId = $this->itemSeleccionado->id;

        $compra = Cache::remember("compra_user_{$userId}_doc_{$docId}", 10, function() use ($docId, $userId) {
            return Compra::where('documento_id', $docId)
                ->where('user_id', $userId)
                ->first();
        });

        if (!$compra) {
            $this->puedeComprar = true;
            $this->puedeVerPDF = false;
            $this->mensaje = '';
        } elseif ($compra->estado === 'pendiente') {
            $this->puedeComprar = false;
            $this->puedeVerPDF = false;
            $this->mensaje = 'Ya compraste este documento, está en proceso de aprobación.';
        } elseif ($compra->estado === 'aprobado') {
            $this->puedeComprar = false;
            $this->puedeVerPDF = true;
            $this->mensaje = '';
        }
    }

    public function comprar()
    {
        if (!$this->puedeComprar) return;

        Compra::create([
            'documento_id' => $this->itemSeleccionado->id,
            'user_id' => Auth::id(),
            'estado' => 'pendiente', 
        ]);

        Cache::forget("compra_user_" . Auth::id() . "_doc_" . $this->itemSeleccionado->id);

        $this->actualizarEstadoCompra();
    }

    public function volver()
    {
        return redirect()->route('documento');
    }
};
?>

<div >
    <div wire:poll.5s="actualizarEstadoCompra" class="p-6 bg-gray-900 min-h-screen flex justify-center">
    <div class="bg-gray-800 border border-gray-700 shadow-md rounded-lg p-6 w-full max-w-lg hover:shadow-lg transition-shadow">
        <h2 class="text-2xl font-bold mb-4 text-white">Detalle del Documento</h2>

        <p class="mb-2"><span class="font-semibold text-gray-300">ID:</span> <span class="text-white">{{$this->itemSeleccionado->id}}</span></p>
        <p class="mb-2"><span class="font-semibold text-gray-300">Nombre:</span> <span class="text-white">{{$this->itemSeleccionado->nombre}}</span></p>
        <p class="mb-2"><span class="font-semibold text-gray-300">Descripción:</span> <span class="text-white">{{$this->itemSeleccionado->descripcion}}</span></p>
        <p class="mb-2"><span class="font-semibold text-gray-300">Precio:</span> <span class="text-white">${{$this->itemSeleccionado->precio}}</span></p>
        <p class="mb-2"><span class="font-semibold text-gray-300">Vistas:</span> <span class="text-white">{{$this->itemSeleccionado->cantidad_vista}}</span></p>
        <p class="mb-2"><span class="font-semibold text-gray-300">Estado:</span> <span class="text-white">{{$this->itemSeleccionado->estado}}</span></p>
        <p class="mb-4"><span class="font-semibold text-gray-300">PDF Archivo:</span> <span class="text-white">{{$this->itemSeleccionado->archivo}}</span></p>

        <div class="flex flex-wrap gap-3 mb-4">
            @if ($this->puedeComprar)
                <button wire:click="comprar" 
                        class="bg-teal-600 hover:bg-teal-500 text-white px-4 py-2 rounded shadow transition-colors">
                    Comprar
                </button>
            @endif

            @if ($this->puedeVerPDF)
                <a href="{{ route('documentos.ver', $this->itemSeleccionado->id) }}" target="_blank"
                   class="bg-blue-700 hover:bg-blue-600 text-white px-4 py-2 rounded shadow transition-colors">
                    Ver PDF
                </a>
            @endif

            <button wire:click="volver" 
                    class="bg-purple-700 hover:bg-purple-600 text-white px-4 py-2 rounded shadow transition-colors">
                Volver
            </button>
        </div>

        @if ($this->mensaje)
            <p class="text-gray-400 font-bold mt-2">{{ $this->mensaje }}</p>
        @endif
    </div>
</div>

</div>
