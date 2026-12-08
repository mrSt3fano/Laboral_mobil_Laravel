<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PostulacionesController extends Controller
{
    public function exportarExcel()
{
    // Cambiamos join por leftJoin para incluir a todos los usuarios sin excepción
    $data = DB::table('users as u')
        ->leftJoin('aplicacion as app', 'u.id', '=', 'app.usuario_id')
        ->leftJoin('trabajo as t', 'app.trabajo_id', '=', 't.id')
        ->leftJoin('detalles_trabajo as dt', 't.id', '=', 'dt.trabajo_id')
        ->leftJoin('contacto as c', 'u.id', '=', 'c.usuario_id')
        ->leftJoin('ubicacion as ub', 'u.id_ubicacion', '=', 'ub.id')
        ->select(
            'u.codigo',
            'u.name as nombre_postulante',
            'c.celular',
            't.titulo as nombre_trabajo',
            't.empresa',
            't.departamento as sede_trabajo',
            't.numContacto as numero_empresa',
            'dt.modalidad',
            'dt.jornada'
        )
        ->orderBy('u.codigo', 'asc')
        ->orderBy('app.created_at', 'asc')
        ->get();

    $fileName = 'reporte_postulaciones_ibhunter_' . date('d-m-Y') . '.xls';

    $headers = [
        "Content-Type"        => "application/vnd.ms-excel; charset=utf-8",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $callback = function() use($data) {
        $file = fopen('php://output', 'w');

        echo "<table border='1'>";

        echo "<tr style='background-color: #cccccc;'>
                <th style='font-weight: bold;'>Codigo</th>
                <th style='font-weight: bold;'>Postulante</th>
                <th style='font-weight: bold;'>Celular</th>
                <th style='font-weight: bold;'>Trabajo</th>
                <th style='font-weight: bold;'>Empresa</th>
                <th style='font-weight: bold;'>Sede</th>
                <th style='font-weight: bold;'>Contacto Empresa</th>
                <th style='font-weight: bold;'>Modalidad</th>
                <th style='font-weight: bold;'>Jornada</th>
              </tr>";

        foreach ($data as $row) {
            echo "<tr>";
            echo "<td>" . ($row->codigo ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row->nombre_postulante ?? 'Sin Nombre') . "</td>";
            echo "<td>" . ($row->celular ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($row->nombre_trabajo ?? 'Sin Postulación') . "</td>";
            echo "<td>" . htmlspecialchars($row->empresa ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($row->sede_trabajo ?? '-') . "</td>";
            echo "<td>" . ($row->numero_empresa ?? '-') . "</td>";
            echo "<td>" . ucfirst($row->modalidad ?? '-') . "</td>";
            echo "<td>" . ucfirst(str_replace('_', ' ', $row->jornada ?? '-')) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
