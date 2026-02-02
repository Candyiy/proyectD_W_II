<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Documento;
use Illuminate\Support\Facades\Auth;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Cache;

new class extends Component
{
    use WithFileUploads;

    public $nombre;
    public $categoria;
    public $descripcion;
    public $vista_cantidad;
    public $precio;
    public $archivo;


    public function save()
    {
        $validate = $this->validate([
            'nombre' => 'required',
            'categoria' => 'required',
            'descripcion' => 'required',
            'vista_cantidad' => '',
            'precio' => 'required',
            'archivo' => '',
        ]);

        $validate['id_user'] = Auth::user()->id;

        if ($this->archivo) {
            $path = $this->archivo->store('documentos', 'public');
            $validate['archivo'] = $path;

            $pdfContent = Cache::remember(
                'pdf_' . md5($this->archivo->getClientOriginalName() . filemtime($this->archivo->getRealPath())),
                10, 
                function () use ($path) {
                    $parser = new Parser();
                    $pdf = $parser->parseFile(storage_path('app/public/' . $path));
                    return $pdf->getText(); 
                }
            );

            $validate['contenido_pdf'] = $pdfContent;
        }

        Documento::create($validate);

        $this->dispatch('OnModalClose');
    }
};
?>

<div style="color: black">
    
    <div class="p-6 bg-gray-900 min-h-screen flex justify-center">
    <div class="bg-gray-800 border border-gray-700 rounded-lg shadow-md p-6 w-full max-w-lg hover:shadow-lg transition-shadow">
        <h2 class="text-2xl font-bold mb-6 text-white">Formulario de Documento</h2>

        <form wire:submit.prevent="save" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label for="nombre" class="block text-gray-300 font-semibold mb-1">Nombre:</label>
                <input type="text" id="nombre" wire:model="nombre" 
                       class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label for="categoria" class="block text-gray-300 font-semibold mb-1">Categoría:</label>
                <input type="text" id="categoria" wire:model="categoria" 
                       class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label for="descripcion" class="block text-gray-300 font-semibold mb-1">Descripción:</label>
                <textarea id="descripcion" wire:model="descripcion" 
                          class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500" rows="4"></textarea>
            </div>

            <div>
                <label for="precio" class="block text-gray-300 font-semibold mb-1">Precio:</label>
                <input type="number" id="precio" wire:model="precio" 
                       class="w-full px-3 py-2 rounded bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label for="archivo" class="block text-gray-300 font-semibold mb-1">Archivo PDF:</label>
                <input type="file" id="archivo" wire:model="archivo" 
                       class="w-full text-gray-200">
                @error('archivo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                @if ($archivo)
                    <p class="text-gray-300 text-sm mt-1">Archivo listo para subir: {{ $archivo->getClientOriginalName() }}</p>
                @endif
            </div>

            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-2 rounded shadow transition-colors mt-2">
                Guardar
            </button>
        </form>
    </div>
</div>


</div>