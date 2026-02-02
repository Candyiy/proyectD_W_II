<?php

use Livewire\Component;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\Attributes\On;

new class extends Component
{
    use WithPagination;

    public $showModal = false;
    public $selectedUser;
    public $historialCompras = [];
    public $modal = false;
    public $seleccion = null;

    #[Computed]
    public function users()
    {
        $page = request()->get('page', 1); 
        $cacheKey = "users_page_{$page}";

        return Cache::remember($cacheKey, 300, function () {
            return User::paginate(10);
        });
    }

    public function activo($id)
    {
        User::where('id', $id)->update(['estado' => 'activo']);
        $this->clearUserCache();
    }

    public function inactivo($id)
    {
        User::where('id', $id)->update(['estado' => 'inactivo']);
        $this->clearUserCache();
    }

    public function OnModalOpen()
    {
        $this->modal = true;
    }

    #[On('OnModalClose')]
    public function OnModalClose()
    {
        $this->modal = false;
    }

    public function historial($id)
    {
        $this->seleccion = Cache::remember("user_{$id}_historial", 10, function () use ($id) {
            return User::find($id);
        });
        $this->modal = true;
    }

    private function clearUserCache()
    {
        $totalPages = ceil(User::count() / 10);
        for ($i = 1; $i <= $totalPages; $i++) {
            Cache::forget("users_page_{$i}");
        }
    }

};
?>

<div>
    <div class="p-6 bg-gray-900 min-h-screen">
    <h1 class="text-2xl font-bold mb-6 text-white">Usuarios</h1>


    @if ($this->modal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-lg relative">
                <span class="absolute top-3 right-4 cursor-pointer text-white text-2xl font-bold" wire:click="OnModalClose">&times;</span>
                @livewire('pages::documento.historial-user', ['item' => $this->seleccion])
            </div>
        </div>
    @endif


    <div class="space-y-4">
        @forelse ($this->users as $item)
            <div class="bg-gray-800 border border-gray-700 rounded-lg shadow-md p-5 hover:shadow-lg transition-shadow">
                <p class="text-white font-semibold mb-1">ID: <span class="font-normal text-gray-300">{{ $item->id }}</span></p>
                <p class="text-white font-semibold mb-1">Nombre: <span class="font-normal text-gray-300">{{ $item->name }}</span></p>
                <p class="text-white font-semibold mb-1">Email: <span class="font-normal text-gray-300">{{ $item->email }}</span></p>
                <p class="text-white font-semibold mb-3">Estado: <span class="font-normal text-gray-300">{{ $item->estado }}</span></p>

                <div class="flex flex-wrap gap-2">
                    <button wire:click="inactivo({{ $item->id }})" 
                            class="bg-brown-600 hover:bg-brown-500 text-white px-3 py-1 rounded shadow transition-colors">
                        Dar de baja
                    </button>
                    <button wire:click="activo({{ $item->id }})" 
                            class="bg-green-700 hover:bg-green-600 text-white px-3 py-1 rounded shadow transition-colors">
                        Reactivar
                    </button>
                    <button wire:click="historial({{ $item->id }})" 
                            class="bg-blue-700 hover:bg-blue-600 text-white px-3 py-1 rounded shadow transition-colors">
                        Ver historial
                    </button>
                </div>
            </div>
        @empty
            <p class="text-gray-400">No hay datos</p>
        @endforelse
    </div>


    <div class="mt-6">
        {{ $this->users->links() }}
    </div>
</div>

</div>