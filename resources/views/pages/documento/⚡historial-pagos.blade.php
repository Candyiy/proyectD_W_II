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
    public function historialPagos()
    {
        $userId = Auth::id();

        $page = request()->get('page', 1);
        $cacheKey = "historial_pagos_user_{$userId}_page_{$page}";

        return Cache::remember($cacheKey, 10, function () use ($userId) {
            return Compra::with('documento')
                ->where('user_id', $userId)
                ->latest()
                ->paginate(10);
        });
    }
};
?>

<div>
    <div class="p-6 bg-gray-900 min-h-screen">
    <h1 class="text-2xl font-bold mb-6 text-white">Historial de Pagos</h1>

    @forelse ($this->historialPagos as $compra)
        <div class="bg-gray-800 border border-gray-700 rounded-lg shadow-md p-5 mb-4 hover:shadow-lg transition-shadow">
            <p class="mb-2"><span class="font-semibold text-gray-300">Estado compra:</span> <span class="text-white">{{ $compra->estado }}</span></p>
            <p class="mb-4"><span class="font-semibold text-gray-300">Fecha:</span> <span class="text-white">{{ $compra->created_at->format('d/m/Y H:i') }}</span></p>

            <hr class="border-gray-600 mb-4">

            <p class="mb-2"><span class="font-semibold text-gray-300">Documento:</span> <span class="text-white">{{ $compra->documento->nombre }}</span></p>
            <p class="mb-2"><span class="font-semibold text-gray-300">Categoría:</span> <span class="text-white">{{ $compra->documento->categoria }}</span></p>
            <p class="mb-2"><span class="font-semibold text-gray-300">Precio:</span> <span class="text-white">${{ $compra->documento->precio }}</span></p>
        </div>
    @empty
        <p class="text-gray-400">No tienes compras registradas</p>
    @endforelse

    <div class="mt-4">
        {{ $this->historialPagos->links() }}
    </div>
</div>


</div>