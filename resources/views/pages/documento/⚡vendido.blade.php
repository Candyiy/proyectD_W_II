<?php

use Livewire\Component;
use App\Models\Compra;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Cache;


new class extends Component
{
    #[Computed]
    public function vendido()
    {
        $cacheKey = "compras_vendidas_aprobadas";

        return Cache::remember($cacheKey, 10, function () {
            return Compra::with(['documento', 'user'])
                ->where('estado', 'aprobado')
                ->get();
        });
    }
};
?>

<div>
    <div class="p-6 bg-gray-900 min-h-screen">
    <h1 class="text-2xl font-bold mb-6 text-white">Holiwis</h1>

    @forelse ($this->vendido as $compra)
        <div class="bg-gray-800 border border-gray-700 rounded-lg shadow-md p-5 mb-4 hover:shadow-lg transition-shadow">
            <p class="mb-2">
                <span class="font-semibold text-gray-300">Usuario:</span> 
                <span class="text-white">{{ $compra->user->name }}</span>
            </p>
            <p class="mb-2">
                <span class="font-semibold text-gray-300">Documento:</span> 
                <span class="text-white">{{ $compra->documento->nombre }}</span>
            </p>
            <p class="mb-2">
                <span class="font-semibold text-gray-300">Precio:</span> 
                <span class="text-white">${{ $compra->documento->precio }}</span>
            </p>
        </div>
    @empty
        <h4 class="text-gray-400 font-medium">Nadie compro</h4>
    @endforelse
</div>


</div>