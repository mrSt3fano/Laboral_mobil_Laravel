<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PerfilController extends Controller
{
    public function exportarExcel()
{
    // Cambiamos el punto de inicio a 'users' y aplicamos leftJoin a todo lo demás
    $data = DB::table('users as u')
        ->leftJoin('perfil as p', 'u.id', '=', 'p.usuario_id')
        ->leftJoin('historial as h', 'p.id', '=', 'h.perfil_id')
        ->leftJoin('ubicacion as ub', 'u.id_ubicacion', '=', 'ub.id')
        ->leftJoin('contacto as c', 'u.id', '=', 'c.usuario_id')
        ->select(
            'u.codigo',
            'u.name as nombre',
            'u.rol',
            'ub.distrito',
            'ub.departamento',
            'p.carrera',
            'p.grado',
            'p.añosExperienciaGeneral',
            'c.correo',
            'c.celular',
            'h.empresa',
            'h.cargo',
            'h.sector',
            'h.fecha_inicio',
            'h.fecha_fin',
            'h.añosExperienciaEspecifica as Experiencia'
        )
        ->orderBy('u.codigo', 'asc')
        ->orderBy('h.fecha_inicio', 'desc')
        ->get();

    $fileName = 'reporte_usuarios_completo_' . date('d-m-Y') . '.xls';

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

        // 1. ENCABEZADOS
        echo "<tr style='background-color: #cccccc;'>
                <th>Codigo</th><th>Nombre</th><th>Rol</th><th>Distrito</th><th>Departamento</th>
                <th>Carrera</th><th>Grado</th><th>Exp. General</th><th>Correo</th><th>Celular</th>
                <th>Empresa</th><th>Cargo</th><th>Sector</th><th>Inicio</th><th>Fin</th><th>Experiencia</th>
              </tr>";

        // 2. DATOS (con validación de nulos)
        foreach ($data as $row) {
            echo "<tr>";
            echo "<td>" . ($row->codigo ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($row->nombre ?? 'Sin nombre') . "</td>";
            echo "<td>" . ($row->rol ?? '-') . "</td>";
            echo "<td>" . ($row->distrito ?? '-') . "</td>";
            echo "<td>" . ($row->departamento ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($row->carrera ?? 'No asignado') . "</td>";
            echo "<td>" . ($row->grado ?? '-') . "</td>";
            echo "<td>" . ($row->añosExperienciaGeneral ?? '0') . "</td>";
            echo "<td>" . ($row->correo ?? '-') . "</td>";
            echo "<td>" . ($row->celular ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($row->empresa ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row->cargo ?? 'N/A') . "</td>";
            echo "<td>" . ($row->sector ?? '-') . "</td>";
            echo "<td>" . ($row->fecha_inicio ?? '-') . "</td>";
            echo "<td>" . ($row->fecha_fin ?? '-') . "</td>";
            echo "<td>" . ($row->Experiencia ?? '-') . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
