<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PublicadorController extends Controller
{
    public function exportarExcel()
{

    $data = DB::table('users as u')
        ->join('trabajo as t', 'u.id', '=', 't.usuario_id')
        ->leftJoin('detalles_trabajo as dt', 't.id', '=', 'dt.trabajo_id')
        ->leftJoin('contacto as c', 'u.id', '=', 'c.usuario_id')
        ->leftJoin('ubicacion as ub', 'u.id_ubicacion', '=', 'ub.id')
        ->select(
            'u.codigo',
            'u.rol',
            'u.name as nombre_publicador',
            'c.celular as celular_publicador',
            't.titulo as nombre_trabajo',
            't.empresa',
            't.departamento as sede_trabajo',
            't.numContacto as numero_empresa',
            'dt.modalidad',
            'dt.jornada',
            't.created_at as fecha_publicacion'
        )
        ->orderBy('u.codigo', 'asc')
        ->orderBy('t.created_at', 'asc')
        ->get();

    $fileName = 'reporte_publicaciones_gerencial_' . date('d-m-Y') . '.xls';

    $headers = [
        "Content-Type"        => "application/vnd.ms-excel; charset=utf-8",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $callback = function() use($data) {
        $file = fopen('php://output', 'w');

        // Generamos la tabla HTML que Excel interpreta como celdas individuales
        echo "<table border='1'>";

        // 1. ENCABEZADOS (Basados en tu consulta de publicaciones)
        echo "<tr style='background-color: #cccccc;'>
                <th style='font-weight: bold;'>Codigo</th>
                <th style='font-weight: bold;'>Rol</th>
                <th style='font-weight: bold;'>Publicador</th>
                <th style='font-weight: bold;'>Celular Publicador</th>
                <th style='font-weight: bold;'>Trabajo</th>
                <th style='font-weight: bold;'>Empresa</th>
                <th style='font-weight: bold;'>Sede</th>
                <th style='font-weight: bold;'>Contacto Empresa</th>
                <th style='font-weight: bold;'>Modalidad</th>
                <th style='font-weight: bold;'>Jornada</th>
                <th style='font-weight: bold;'>Fecha Publicacion</th>
              </tr>";

        // 2. FILAS DE DATOS
        foreach ($data as $row) {
            echo "<tr>";
            echo "<td>" . $row->codigo . "</td>";
            echo "<td>" . $row->rol . "</td>";
            echo "<td>" . htmlspecialchars($row->nombre_publicador) . "</td>";
            echo "<td>" . $row->celular_publicador . "</td>";
            echo "<td>" . htmlspecialchars($row->nombre_trabajo) . "</td>";
            echo "<td>" . htmlspecialchars($row->empresa) . "</td>";
            echo "<td>" . htmlspecialchars($row->sede_trabajo) . "</td>";
            echo "<td>" . $row->numero_empresa . "</td>";
            echo "<td>" . ucfirst($row->modalidad ?? 'N/A') . "</td>";
            echo "<td>" . ucfirst(str_replace('_', ' ', $row->jornada ?? 'N/A')) . "</td>";
            echo "<td>" . date('d/m/Y H:i', strtotime($row->fecha_publicacion)) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
