<?php

use Livewire\Component;
use App\Models\Compra;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;
use App\Models\Documento;
use Livewire\WithPagination;
use App\Models\Verificacion;
use Illuminate\Support\Facades\Cache;

new class extends Component
{
    use WithPagination;

    public $pagosPendientes;
    #[computed]
    public function pagos(){
         $page = request('page', 1); 
        $key = "pagos_pendientes_page_{$page}";

        return Cache::remember($key, 10, function() {
            return Compra::with('documento')
                ->where('estado', 'pendiente')
                ->paginate(3);
        });
    }

    public function pagoAceptado($item){
    Compra::where('id', $item)->update(['estado' => 'aprobado']);
    Verificacion::create(['compra_id'=> $item, 'user_id'=>auth()->id()]);

    Cache::flush(); 
    }

    public function pagoDenegado($item){
        
    Compra::where('id', $item)->update(['estado' => 'denegado']);
    Verificacion::create(['compra_id'=> $item, 'user_id'=>auth()->id()]);

    Cache::flush(); 
    }

};
?>

<div>
    <div class="p-6 bg-gray-900 min-h-screen">
    <h2 class="text-2xl font-bold mb-6 text-white">Pagos pendientes</h2>

    <div>
        @forelse ($this->pagos as $item)
            <div class="bg-gray-800 border border-gray-700 shadow-md rounded-lg p-5 mb-4 hover:shadow-lg transition-shadow">
                <p class="mb-2"><span class="font-semibold text-gray-300">Documento:</span> <span class="text-white">{{ $item->documento->nombre }}</span></p>
                <p class="mb-2"><span class="font-semibold text-gray-300">Categoría:</span> <span class="text-white">{{ $item->documento->categoria }}</span></p>
                <p class="mb-2"><span class="font-semibold text-gray-300">Precio:</span> <span class="text-white">${{ $item->documento->precio }}</span></p>

                @if ($item->estado=="pendiente")
                    <p class="inline-block px-3 py-1 rounded text-white bg-indigo-700 mb-2"><strong>Estado compra:</strong> {{ $item->estado }}</p>
                @elseif ($item->estado=="aprobado")  
                    <p class="inline-block px-3 py-1 rounded text-white bg-green-600 mb-2"><strong>Estado compra:</strong> {{ $item->estado }}</p>
                @elseif ($item->estado=="denegado")   
                    <p class="inline-block px-3 py-1 rounded text-white bg-red-600 mb-2"><strong>Estado compra:</strong> {{ $item->estado }}</p>
                @endif

                <p class="mb-3"><span class="font-semibold text-gray-300">ID doc:</span> <span class="text-white">{{ $item->documento->id }}</span> <span class="font-semibold text-gray-300">ID compra:</span> <span class="text-white">{{ $item->id }}</span></p>

                <div class="flex gap-3 mt-3">
                    <button 
                        wire:click="pagoAceptado({{$item->id}})" 
                        class="bg-cadetblue-600 hover:bg-cadetblue-500 text-white px-4 py-2 rounded shadow transition-colors">
                        Pago aceptado
                    </button>
                    <button 
                        wire:click="pagoDenegado({{$item->id}})"  
                        class="bg-brown-600 hover:bg-brown-500 text-white px-4 py-2 rounded shadow transition-colors">
                        Pago denegado
                    </button>
                </div>
            </div>
        @empty
            <h3 class="text-gray-400">No hay pagos pendientes</h3>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $this->pagos->links() }}
    </div>
</div>


</div>