<div class="max-w-4xl mx-auto py-10 px-4 space-y-10">

    <div class="bg-white p-8 shadow-sm border border-gray-100 rounded-3xl">
        <form method="POST" action="/reenvia" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1 border-b border-gray-100 pb-4 mb-8">
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-8 bg-blue-600 rounded-full"></div>
                    <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Identificación y Ubicación</h3>
                </div>
                <p class="text-sm text-gray-500">Completa tus datos básicos para generar tu perfil.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="flex flex-col">
                    <label for="apellidos" class="text-sm font-bold text-gray-600 mb-2">Apellidos:</label>
                    <input value="{{ old('apellidos', $user->apellidos ?? '') }}" type="text"
                        class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                        id="apellidos" name="apellidos" required>
                </div>

                <div class="flex flex-col">
                    <label for="distrito" class="text-sm font-bold text-gray-600 mb-2">Distrito:</label>
                    <input value="{{ old('distrito', $ubi->distrito ?? '') }}" type="text"
                        class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                        id="distrito" name="distrito" required>
                </div>

                <div class="flex flex-col md:col-span-2">
                    <label for="departamento" class="text-sm font-bold text-gray-600 mb-2">Departamento / Provincia:</label>
                    <input value="{{ old('departamento', $ubi->departamento ?? '') }}" type="text"
                        class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                        id="departamento" name="departamento" required>
                </div>

                <div class="flex flex-col">
                    <label for="celular" class="text-sm font-bold text-gray-600 mb-2">Número de Celular:</label>
                    <input value="{{ old('celular', $contacto->celular ?? '') }}"
                        type="tel"
                        class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                        id="celular" name="celular" placeholder="+51 999 999 999" pattern="[0-9]{9}" maxlength="9"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                </div>

                <div class="flex flex-col">
                    <label for="linkedin" class="text-sm font-bold text-gray-600 mb-2">Enlace de LinkedIn (URL):</label>
                    <input value="{{ old('linkedin', $contacto->linkedin ?? '') }}" type="url"
                        class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                        id="linkedin" name="linkedin" placeholder="https://linkedin.com/in/tuperfil" required>
                </div>
            </div>

            <div class="mt-10 flex justify-end">
                <button type="submit"
                    class="w-full md:w-auto px-10 py-3.5 bg-gray-800 text-white font-bold rounded-2xl hover:bg-black shadow-lg transition-all transform active:scale-95">
                    Guardar Cambios Principales
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white p-8 shadow-sm border border-gray-100 rounded-3xl">
        <form method="POST" action="/reenvia2" enctype="multipart/form-data" class="space-y-12">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1 border-b border-gray-100 pb-4 mb-8">
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-8 bg-blue-600 rounded-full"></div>
                    <h3 class="text-2xl font-extrabold text-gray-800 tracking-tight">Historial Laboral y Académico</h3>
                </div>
                <p class="text-sm text-blue-600 font-medium italic">Añade tu experiencia para completar tu trayectoria profesional.</p>
            </div>

            <section class="space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col md:col-span-2">
                        <label for="carrera_profesional" class="text-sm font-bold text-gray-600 mb-2">Carrera Profesional:</label>
                        <input value="{{ old('carrera_profesional', $perfil->carrera ?? '') }}" type="text"
                            class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                            id="carrera_profesional" name="carrera_profesional" placeholder="Aquí irá su profesión" required>
                    </div>

                    <div class="flex flex-col">
                        <label for="grado_academico" class="text-sm font-bold text-gray-600 mb-2">Grado Académico:</label>
                        <input value="{{ old('grado_academico', $perfil->grado ?? '') }}" type="text"
                            class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                            id="grado_academico" name="grado_academico" placeholder="Ej: Bachiller" required>
                    </div>

                    <div class="flex flex-col">
                        <label for="maestria_postgrado" class="text-sm font-bold text-gray-600 mb-2">Maestría o Postgrados:</label>
                        <input value="{{ old('maestria_postgrado', $perfil->posgrado ?? '') }}" type="text"
                            class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                            id="maestria_postgrado" name="maestria_postgrado" required>
                    </div>

                    <div class="flex flex-col">
                        <label for="fecha_maestria" class="text-sm font-bold text-gray-600 mb-2">Fecha de Maestría/Postgrado:</label>
                        <input
                            value="{{ old('fecha_maestria', $perfil && $perfil->fechaPosgrado ? \Carbon\Carbon::parse($perfil->fechaPosgrado)->format('Y-m') : '') }}"
                            type="month"
                            class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                            id="fecha_maestria"
                            name="fecha_maestria"
                            required>
                    </div>

                    <div class="flex flex-col">
                        <label for="lugar_obtenido" class="text-sm font-bold text-gray-600 mb-2">Lugar donde lo obtuvo:</label>
                        <input value="{{ old('lugar_obtenido', $perfil->universidad ?? '') }}" type="text"
                            class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                            id="lugar_obtenido" name="lugar_obtenido" placeholder="Nombre de la Universidad" required>
                    </div>

                    <div class="flex flex-col">
                        <label for="trabajando" class="text-sm font-bold text-gray-600 mb-2">¿Está trabajando actualmente?</label>
                        <select class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all" id="trabajando" name="trabajando" required>
                            <option value="">Seleccione...</option>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>

                    <div class="flex flex-col">
                        <label for="años_experiencia_general" class="text-sm font-bold text-gray-600 mb-2">Años de Experiencia General:</label>
                        <input value="{{ old('años_experiencia_general', $perfil->añosExperienciaGeneral ?? '') }}"
                            type="number" class="rounded-xl border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all"
                            id="años_experiencia_general" name="años_experiencia_general" min="0" required>
                    </div>
                </div>
            </section>

            <section class="bg-gray-50 p-8 rounded-3xl border border-gray-100 space-y-8">
                <div class="flex items-center gap-2 border-b border-gray-200 pb-4">
                    <div class="w-1.5 h-6 bg-blue-600 rounded-full"></div>
                    <h3 class="text-xl font-bold ">Experiencia Laboral Detallada</h3>
                </div>
                <p class="text-sm text-blue-600 font-medium italic">Cada envio crea un nuevo registro. Añade tu experiencia laboral.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col">
                        <label for="cargo" class="text-sm font-bold text-gray-600 mb-2">Cargo desempeñado:</label>
                        <input type="text" class="rounded-xl border-white bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all" id="cargo" name="cargo" >
                    </div>

                    <div class="flex flex-col">
                        <label for="empresa" class="text-sm font-bold text-gray-600 mb-2">Nombre de la Empresa:</label>
                        <input type="text" class="rounded-xl border-white bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all" id="empresa" name="empresa" >
                    </div>

                    <div class="flex flex-col">
                        <label for="sector" class="text-sm font-bold text-gray-600 mb-2">Sector de la empresa:</label>
                        <input type="text" class="rounded-xl border-white bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all" id="sector" name="sector" placeholder="Ej: Minería, Banca, IT" >
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col">
                            <label for="fecha_inicio" class="text-sm font-bold text-gray-600 mb-2">Fecha Inicio:</label>
                            <input type="month" class="rounded-xl border-white bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all" id="fecha_inicio" name="fecha_inicio" >
                        </div>
                        <div class="flex flex-col">
                            <label for="fecha_fin" class="text-sm font-bold text-gray-600 mb-2">Fecha Fin:</label>
                            <input type="month" class="rounded-xl border-white bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-50  p-3 shadow-sm transition-all" id="fecha_fin" name="fecha_fin" >
                        </div>
                    </div>
                </div>
            </section>

            <div class="flex justify-center md:justify-end pt-8">
                <button type="submit" class="w-full md:w-auto px-12 py-4 bg-blue-600 text-white font-extrabold rounded-2xl shadow-xl hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all transform active:scale-95">
                    ENVIAR Y GUARDAR TRAYECTORIA
                </button>
            </div>
        </form>
    </div>
</div>
