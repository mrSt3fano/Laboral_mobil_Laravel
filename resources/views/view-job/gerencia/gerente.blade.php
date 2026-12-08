<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Gerencial - IBHunter</title>

    <script src="https://cdn.tailwindcss.com"></script>
    </head>

<body class="bg-[#f2f4f7] font-['Inter','Segoe_UI',sans-serif] text-[#1a1f26] pt-[85px]">

    <div class="h-16">
        @include('Navegacion')
    </div>

    <div class="max-w-4xl mx-auto px-4 pb-20">

        <div class="p-6 mb-6 bg-white border border-[#d1d5db] rounded-[12px] shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1)]">
            <div class="flex items-center gap-2 mb-3">
                <span class="px-2 py-0.5 border border-slate-300 text-slate-600 text-[10px] font-bold uppercase tracking-widest">
                    Acceso Restringido
                </span>
                <div class="flex items-center gap-2">
                    <span class="bg-[#f1f5f9] border border-[#e2e8f0] px-2.5 py-1 rounded-[4px] text-[10px] font-bold text-[#475569] uppercase flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                        Versión de sistema 3.0.1
                    </span>
                </div>
            </div>

            <h1 class="text-xl font-bold text-slate-900 border-b pb-2">Consolidado de Registros</h1>

            <div class="grid grid-cols-3 gap-4 mt-4">
                <div>
                    <p class="text-[10px] text-slate-500 uppercase font-black">Empresa</p>
                    <p class="text-sm font-bold text-slate-800">IBGROUP</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-500 uppercase font-black">Unidad de Negocio</p>
                    <p class="text-sm font-bold">IBHUNTER</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-500 uppercase font-black">Sede Operativa</p>
                    <p class="text-sm font-bold text-slate-800">CENTRAL - LIMA</p>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8 bg-white border border-[#d1d5db] rounded-[12px] shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1)]">

            <section>
                <div class="border-l-4 border-[#334155] pl-3 mb-5">
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Protocolo de Salida</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div class="flex flex-col">
                        <label class="text-[11px] font-bold text-slate-500 mb-1 uppercase">Formato Final</label>
                        <input type="text" value="Excel Document (.xls)" readonly
                            class="border border-slate-200 bg-slate-50 p-2.5 text-sm text-slate-700 focus:outline-none">
                    </div>
                    <div class="flex flex-col">
                        <label class="text-[11px] font-bold text-slate-500 mb-1 uppercase">Compresión de Datos</label>
                        <input type="text" value="Exportación de la base de datos en formato excel" readonly
                            class="border border-slate-200 bg-slate-50 p-2.5 text-sm text-slate-700 focus:outline-none">
                    </div>
                </div>

                <div class="p-3 bg-blue-50 border-l-2 border-blue-400">
                    <p class="text-[11px] text-blue-800 font-bold uppercase mb-1">Nota de Cumplimiento:</p>
                    <p class="text-[11px] text-blue-700 leading-normal">
                        La exportación incluirá:</p>
                    <ul class="text-[11px] text-blue-700 leading-normal">
                        <li>- Datos de Usuario</li>
                        <li>- Perfiles Académicos</li>
                        <li>- Historial Laboral Completo</li>
                        <li>- Postulaciones</li>
                    </ul>

                    <br>
                    <p class="text-[11px] text-blue-700 leading-normal">
                        Todo Bajo Cumplimiento de Protección de Datos Personales</p>
                </div>
            </section>

            <div class="pt-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="/exportar-registro"
                       class="bg-[#1e293b] hover:bg-[#0f172a] text-white p-3.5 rounded-lg font-bold text-center uppercase text-[13px] tracking-wider transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg">
                        Exportar Perfil Usuarios
                    </a>

                    <a href="/exportar-aplicacion"
                       class="bg-[#1e293b] hover:bg-[#0f172a] text-white p-3.5 rounded-lg font-bold text-center uppercase text-[13px] tracking-wider transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg">
                        Exportar Aplicación de Usuarios
                    </a>

                    <a href='/exportar-publicador'
                       class="bg-[#1e293b] hover:bg-[#0f172a] text-white p-3.5 rounded-lg font-bold text-center uppercase text-[13px] tracking-wider transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg">
                        Exportar Datos Publicador
                    </a>

                    <a href='/trabajos'
                       class="bg-[#2563eb] hover:bg-[#1d4ed8] text-white p-3.5 rounded-lg font-bold text-center uppercase text-[13px] tracking-wider transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg">
                        Panel Principal
                    </a>
                </div>
            </div>

        </div>
    </div>

    @include('Footer')

</body>
</html>
