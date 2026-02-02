<?php

use Livewire\Component;
use OwenIt\Auditing\Models\Audit;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Cache;

new class extends Component
{

    use WithPagination;

    #[computed]
    public function audits()
    {
        return Cache::remember('audits_page_' . request('page', 1), 10, function() {
            return Audit::latest()->paginate(10);
        });
    }
};
?>

<div>

    <div class="p-6 bg-gray-900 min-h-screen">
    <div class="mb-6">
        <button 
            onclick="window.location='{{ route('auditoria.pdf') }}'" 
            class="bg-brown-600 hover:bg-brown-500 text-white px-6 py-2 rounded shadow transition-colors">
            Descargar auditoría PDF
        </button>
    </div>

    <h2 class="text-2xl font-bold mb-6 text-white">Auditoría del sistema</h2>

    @foreach ($this->audits as $item)
        <div class="bg-gray-800 border border-gray-700 shadow-md rounded-lg p-5 mb-4 hover:shadow-lg transition-shadow">
            <p class="mb-2"><span class="font-semibold text-gray-300">Evento:</span> <span class="text-white">{{ $item->event }}</span></p>
            <p class="mb-2"><span class="font-semibold text-gray-300">Modelo:</span> <span class="text-white">{{ class_basename($item->auditable_type) }}</span></p>
            <p class="mb-2"><span class="font-semibold text-gray-300">ID:</span> <span class="text-white">{{ $item->auditable_id }}</span></p>
            <p class="mb-2"><span class="font-semibold text-gray-300">Usuario:</span> <span class="text-white">{{ $item->user?->name ?? 'N/A' }}</span></p>

            <div class="mb-2">
                <span class="font-semibold text-gray-300">Antes:</span>
                <pre class="bg-gray-900 text-green-300 p-3 rounded overflow-x-auto">{{ json_encode($item->old_values, JSON_PRETTY_PRINT) }}</pre>
            </div>

            <div class="mb-2">
                <span class="font-semibold text-gray-300">Después:</span>
                <pre class="bg-gray-900 text-blue-300 p-3 rounded overflow-x-auto">{{ json_encode($item->new_values, JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
    @endforeach

    <div class="mt-4">
        {{ $this->audits->links() }}
    </div>
</div>


</div>