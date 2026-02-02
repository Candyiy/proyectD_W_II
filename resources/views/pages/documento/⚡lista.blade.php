<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use App\Models\Documento;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Cache;

new class extends Component
{
    use WithPagination;

    public $modal = false;
    public $seleccion = null;

    public $search = '';         
    public $searchTerm = '';     

    #[Computed]
    public function documentos()
    {
        $page = request('page', 1); 
    $search = $this->searchTerm;

    return Cache::remember("documentos_page_{$page}_search_" . md5($search), 60, function() use ($search) {
        $query = Documento::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        return $query->paginate(10);
        });
    }

    public function buscar()
    {
        $this->searchTerm = $this->search; 
        $this->resetPage(); 
    }

    public function OnModalOpen(){
        $this->modal = true;
    }
    
    public function OnModalClose(){
        $this->modal = false;
    }

    public function elegido($id)
    {
        $documento = Documento::findOrFail($id);
        $documento->increment('cantidad_vista');
        return redirect()->route('elegido', $id);
    }
};
?>

<div>
    <div class="p-6 bg-gray-900 min-h-screen">
    
    @if(auth()->check() && auth()->user()->hasRoles('admin'))
        <button wire:click="OnModalOpen" 
                class="bg-brown-600 hover:bg-brown-500 text-white px-4 py-2 rounded shadow mb-4 transition-colors">
            Agregar
        </button>
    @endif


    <div class="mb-6 flex gap-2">
        <input type="text" 
               wire:model="search" 
               placeholder="Buscar documento..." 
               class="flex-1 px-3 py-2 rounded bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <button wire:click="buscar" 
                class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded shadow transition-colors">
            Buscar
        </button>
    </div>


    @if ($this->modal)
        <div id="myModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-lg relative">
                <span class="absolute top-3 right-4 cursor-pointer text-white text-2xl font-bold" wire:click="OnModalClose">&times;</span>
                @livewire('pages::documento.form', ['item' => $this->seleccion])
            </div>
        </div>
    @endif


    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($this->documentos as $item)
            <a wire:click="elegido({{ $item->id }})" class="cursor-pointer">
                <div class="bg-gray-800 rounded-2xl shadow-md p-6 hover:shadow-lg transition-shadow">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-white">nombre - {{ $item->nombre }}</h3>
                        <p class="text-sm text-gray-300">Categoría: {{ $item->categoria }}</p>
                    </div>
                    <div class="space-y-2 text-sm text-gray-300">
                        <p><span class="font-medium text-gray-400">ID:</span> {{ $item->id }}</p>
                        <p><span class="font-medium text-gray-400">Precio:</span> ${{ $item->precio }}</p>
                        <p><span class="font-medium text-gray-400">Estado:</span> {{ $item->estado }}</p>
                        <p class="text-gray-400">descripcion - {{ $item->descripcion }}</p>
                        <p class="text-gray-400">vistas - {{ $item->cantidad_vista }}</p>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center text-gray-500">No hay datos</div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $this->documentos->links() }}
    </div>
</div>

</div>
