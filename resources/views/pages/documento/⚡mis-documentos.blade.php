<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use App\Models\Compra;
use Illuminate\Support\Facades\Cache;
new class extends Component
{
    use WithPagination;
    #[Computed]
    public function misDocumentos()
    {
        $userId = auth()->id();
        $page = request()->get('page', 1); 
        $cacheKey = "mis_documentos_user_{$userId}_page_{$page}";

        return Cache::remember($cacheKey, 10, function () use ($userId) {
            return Compra::with('documento')
                ->where('user_id', $userId)
                ->where('estado', 'aprobado')
                ->paginate(3);
        });
    }
};
?>

    
<div class="p-6 bg-gray-900 min-h-screen rounded-lg p-5 mb-4 border border-gray-700 hover:shadow-lg transition-shadow ">
        <h1 class="text-2xl font-bold mb-6 text-white">Hola desde mis documentos</h1>

        @forelse ($this->misDocumentos as $item)
            <div class="bg-gray-800 shadow-md rounded-lg p-5 mb-4 border border-gray-700 hover:shadow-lg transition-shadow">
                <p class="mb-2"><span class="font-semibold text-gray-300">ID:</span> <span class="text-white">{{$item->documento->id}}</span></p>
                <p class="mb-2"><span class="font-semibold text-gray-300">Nombre:</span> <span class="text-white">{{$item->documento->nombre}}</span></p>
                <p class="mb-2"><span class="font-semibold text-gray-300">Categoría:</span> <span class="text-white">{{$item->documento->categoria}}</span></p>
                <p class="mb-2"><span class="font-semibold text-gray-300">Precio:</span> <span class="text-white">${{$item->documento->precio}}</span></p>
                <p class="mt-3">
                    <a href="{{ route('documentos.ver', $item->documento->id) }}" 
                    target="_blank" 
                    class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-500 transition-colors">
                    Ver
                    </a>
                </p>
            </div>
        @empty
            <p class="text-gray-400">No hay datos</p>
        @endforelse
    </div>
