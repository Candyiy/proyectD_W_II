<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use Illuminate\Http\Request;
use App\Models\Compra;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentoController extends Controller
{

    public function ver(Documento $documento)
    {
        // validar que el usuario lo haya comprado
        $comprado = Compra::where('user_id', Auth::id())
            ->where('documento_id', $documento->id)
            ->where('estado', 'aprobado')
            ->exists();

        if (!$comprado) {
            abort(403, 'No tienes acceso a este documento');
        }

        $path = $documento->archivo;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        // mostrar PDF en el navegador
        return response()->file(
            storage_path('app/public/' . $path)
        );
    }

    public function descargar(Documento $documento)
    {
        $comprado = Compra::where('user_id', Auth::id())
            ->where('documento_id', $documento->id)
            ->where('estado', 'aprobado')
            ->exists();

        if (!$comprado) {
            abort(403);
        }

        /*return Storage::disk('public')->download(
            $documento->archivo,
            $documento->nombre . '.pdf'
        );*/
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Documento $documento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Documento $documento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Documento $documento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Documento $documento)
    {
        //
    }
}
