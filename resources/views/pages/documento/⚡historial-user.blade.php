<?php

use Livewire\Component;
use App\Models\Compra; // Modelo de compras
use App\Models\Documento; // Modelo de documentos
use Illuminate\Support\Facades\Cache;

new class extends Component
{
    public $item; 
    public $compras = [];
    public $documentos = [];

    public function mount($item)
    {
        $this->item = $item;
        $userId = $item->id;

        $this->documentos = Cache::remember("user_{$userId}_documentos", 10, function () use ($item) {
            return $item->documentos()->get(); 
        });

        $this->compras = Cache::remember("user_{$userId}_compras", 10, function () use ($item) {
            return $item->compras()->with('documento')->get(); 
        });
    }

    

};
?>

<div style="color: black">
    <div class="p-6 bg-gray-900 min-h-screen">
    
    <h2 class="text-2xl font-bold mb-4 text-white">Documentos del usuario: {{ $item->name }}</h2>
    <ul class="space-y-3 mb-8">
        @foreach($documentos as $doc)
            <li class="bg-gray-800 border border-gray-700 rounded-lg p-4 shadow-md hover:shadow-lg transition-shadow">
                <p class="text-white font-semibold">{{ $doc->nombre }}</p>
                <p class="text-gray-300">Categoría: {{ $doc->categoria }}</p>
                <p class="text-gray-300">Estado: {{ $doc->estado }}</p>
            </li>
        @endforeach
    </ul>

    <h2 class="text-2xl font-bold mb-4 text-white">Compras del usuario</h2>
    <ul class="space-y-3">
        @foreach($compras as $compra)
            <li class="bg-gray-800 border border-gray-700 rounded-lg p-4 shadow-md hover:shadow-lg transition-shadow">
                <p class="text-white font-semibold">Documento: {{ $compra->documento->nombre ?? 'N/A' }}</p>
                <p class="text-gray-300">Estado: {{ $compra->estado }}</p>
            </li>
        @endforeach
    </ul>
</div>

</div>
