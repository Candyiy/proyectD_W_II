<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OwenIt\Auditing\Models\Audit;
use Barryvdh\DomPDF\Facade\Pdf; // <- DomPDF

class AuditoriaPDFController extends Controller
{
    public function export()
    {
        // Obtener todos los registros de auditoría
        $audits = Audit::latest()->get();

        // Pasar los datos a una vista para PDF
        $pdf = Pdf::loadView('auditoria.pdf', compact('audits'));

        // Descargar el PDF
        return $pdf->download('auditoria.pdf');
    }
}
