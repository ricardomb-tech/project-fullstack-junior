<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function usuariosCompletosPdf()
    {
        try {
            $usuarios = User::with('roles')->get();
            $pdf = Pdf::loadView('reports.usuarios_completos', compact('usuarios'));
            return response($pdf->download('usuarios_completos.pdf'))->header('Content-Type', 'application/pdf');
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al generar el PDF',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function facturasMesPdf()
    {
        $mes = Carbon::now()->month;
        $facturas = Invoice::whereMonth('created_at', $mes)->get();
        $pdf = Pdf::loadView('reports.facturas_mes', compact('facturas'));
        return response($pdf->download('facturas_mes.pdf'))->header('Content-Type', 'application/pdf');
    }

    public function todasFacturasPdf()
    {
        $facturas = Invoice::all();
        $pdf = Pdf::loadView('reports.todas_facturas', compact('facturas'));
        return response($pdf->download('todas_facturas.pdf'))->header('Content-Type', 'application/pdf');
    }

    public function ingresosMensualesPdf()
    {
        try {
            $mes = Carbon::now()->month;
            $ingresos = Invoice::whereMonth('created_at', $mes)->sum('total_amount');
            $totalFacturas = Invoice::whereMonth('created_at', $mes)->count();
            $pdf = Pdf::loadView('reports.ingresos_mensuales', compact('ingresos', 'totalFacturas'));
            return response($pdf->download('ingresos_mensuales.pdf'))->header('Content-Type', 'application/pdf');
        } catch (\Exception $e) {
            \Log::error('Error al generar el PDF de ingresos mensuales', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Error al generar el PDF',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function reporteAnualPdf()
    {
        try {
            $anio = Carbon::now()->year;
            $ingresos = Invoice::whereYear('created_at', $anio)->sum('total_amount');
            $totalFacturas = Invoice::whereYear('created_at', $anio)->count();
            $pdf = Pdf::loadView('reports.reporte_anual', compact('ingresos', 'totalFacturas'));
            return response($pdf->download('reporte_anual.pdf'))->header('Content-Type', 'application/pdf');
        } catch (\Exception $e) {
            \Log::error('Error al generar el PDF de reporte anual', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'error' => 'Error al generar el PDF',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}
