<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Administración de Vacantes') }}
        </h2>
    </x-slot>

    <form method="POST" action="/publicar" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('POST')
        <div class="py-12 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 p-8">

                <div class="mb-10">
                    <h2 class="font-black text-2xl text-gray-900 tracking-tight uppercase">Configuración de Nueva Oferta
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Complete los campos informativos para previsualizar la
                        publicación en el portal.</p>
                </div>

                <div class="space-y-12">
                    <section class="space-y-6">
                        <div class="border-b border-gray-100 pb-3 flex items-center gap-3">
                            <div class="w-1.5 h-6 bg-blue-600 rounded-full"></div>
                            <h3 class="text-lg font-extrabold text-gray-800 uppercase tracking-wider">Información de la
                                Vacante</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="flex flex-col md:col-span-2">
                                <label class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Título
                                    del Empleo:</label>
                                <input type="text" placeholder="Ej: Desarrollador Backend Senior"
                                    class="rounded-xl border-gray-200 bg-gray-50 text-gray-700 py-3 shadow-sm"
                                    id="titulo" name="titulo" required>
                            </div>

                            <div class="flex flex-col md:col-span-2">
                                <label class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Nombre de
                                    la Empresa:</label>
                                <input type="text" placeholder="Ej: Alicorp"
                                    class="rounded-xl border-gray-200 bg-gray-50 text-gray-700 py-3 shadow-sm"
                                    id="empresa" name="empresa" required>
                            </div>

                            <div class="flex flex-col md:col-span-2">
                                <label
                                    class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Descripción
                                    del Puesto:</label>
                                <textarea rows="4" placeholder="Detalle las responsabilidades y requisitos..."
                                    class="rounded-xl border-gray-200 bg-gray-50 text-gray-700 shadow-sm" id="descripcion" name="descripcion" required></textarea>
                            </div>

                            <div class="flex flex-col md:col-span-2">
                                <label
                                    class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Requisitos
                                    del Puesto:</label>
                                <textarea rows="4" placeholder="Requisitos de la oferta..."
                                    class="rounded-xl border-gray-200 bg-gray-50 text-gray-700 shadow-sm" id="requisitos" name="requisitos" required></textarea>
                            </div>

                            <div class="flex flex-col">
                                <label
                                    class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Departamento:</label>
                                <select name="departamento" id="departamento"
                                    class="rounded-xl border-gray-200 bg-white text-gray-700 py-3 shadow-sm" required>
                                    <option value="">Seleccione un departamento</option>
                                    <option value="Amazonas">Amazonas</option>
                                    <option value="Ancash">Áncash</option>
                                    <option value="Apurimac">Apurímac</option>
                                    <option value="Arequipa">Arequipa</option>
                                    <option value="Ayacucho">Ayacucho</option>
                                    <option value="Cajamarca">Cajamarca</option>
                                    <option value="Callao">Callao</option>
                                    <option value="Cusco">Cusco</option>
                                    <option value="Huancavelica">Huancavelica</option>
                                    <option value="Huanuco">Huánuco</option>
                                    <option value="Ica">Ica</option>
                                    <option value="Junin">Junín</option>
                                    <option value="La Libertad">La Libertad</option>
                                    <option value="Lambayeque">Lambayeque</option>
                                    <option value="Lima">Lima</option>
                                    <option value="Loreto">Loreto</option>
                                    <option value="Madre de Dios">Madre de Dios</option>
                                    <option value="Moquegua">Moquegua</option>
                                    <option value="Pasco">Pasco</option>
                                    <option value="Piura">Piura</option>
                                    <option value="Puno">Puno</option>
                                    <option value="San Martin">San Martín</option>
                                    <option value="Tacna">Tacna</option>
                                    <option value="Tumbes">Tumbes</option>
                                    <option value="Ucayali">Ucayali</option>
                                </select>
                            </div>

                            <div class="flex flex-col">
                                <label class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Ciudad
                                    (Sede):</label>
                                <input type="text" placeholder="Lima, Perú"
                                    class="rounded-xl border-gray-200 bg-gray-50 text-gray-700 py-3 shadow-sm"
                                    id="ubicacion" name="ubicacion" required>
                            </div>

                            <div class="flex flex-col">
                                <label
                                    class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Salario:</label>
                                <input type="number" placeholder="S/.1500"
                                    class="rounded-xl border-gray-200 bg-gray-50 text-gray-700 py-3 shadow-sm"
                                    id="salario" name="salario" min="1" required>
                            </div>

                            <div class="flex flex-col">
                                <label class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Área /
                                    Categoría:</label>
                                <select name="area" id="area"
                                    class="rounded-xl border-gray-200 bg-white text-gray-700 py-3 shadow-sm" required>
                                    <option value="">Seleccione...</option>
                                    <option value="ventas">Ventas</option>
                                    <option value="callcenter">Callcenter</option>
                                    <option value="atencion">Atencion</option>
                                    <option value="almacen">Almacen</option>
                                    <option value="produccion">Produccion</option>
                                    <option value="administracion">Administracion</option>
                                </select>
                            </div>

                            <div class="flex flex-col">
                                <label class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Sitio
                                    Web Corporativo:</label>
                                <input type="url" placeholder="https://empresa.com"
                                    class="rounded-xl border-gray-200 bg-gray-50 text-gray-700 py-3 shadow-sm"
                                    id="web" name="web">
                            </div>

                            <div class="flex flex-col">
                                <label class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Número
                                    de Contacto: (9 dígitos)</label>
                                <input type="tel" placeholder="999123123"
                                    class="rounded-xl border-gray-200 bg-gray-50 text-gray-700 py-3 shadow-sm"
                                    id="numContacto" name="numContacto" pattern="[0-9]{9}" maxlength="9"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                            </div>
                        </div>
                    </section>

                    <section class="space-y-6">
                        <div class="border-b border-gray-100 pb-3 flex items-center gap-3">
                            <div class="w-1.5 h-6 bg-green-500 rounded-full"></div>
                            <h3 class="text-lg font-extrabold text-gray-800 uppercase tracking-wider">Configuración de
                                Jornada</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="flex flex-col">
                                <label for="modalidad"
                                    class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Modalidad:</label>
                                <select name="modalidad" id="modalidad"
                                    class="rounded-xl border-gray-200 bg-white text-gray-700 py-3 shadow-sm" required>
                                    <option value="">Seleccione...</option>
                                    <option value="presencial">Presencial</option>
                                    <option value="remoto">Remoto</option>
                                    <option value="hibrido">Hibrido</option>
                                </select>
                            </div>

                            <div class="flex flex-col">
                                <label for="jornada"
                                    class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Jornada
                                    Laboral:</label>
                                <select name="jornada" id="jornada"
                                    class="rounded-xl border-gray-200 bg-white text-gray-700 py-3 shadow-sm" required>
                                    <option value="">Seleccione...</option>
                                    <option value="tiempo_completo">Tiempo Completo</option>
                                    <option value="medio_tiempo">Medio Tiempo</option>
                                </select>
                            </div>

                            <div class="flex flex-col">
                                <label for="fechaPublicacion"
                                    class="text-xs font-black text-gray-500 mb-2 uppercase tracking-widest">Fecha de
                                    Publicación:</label>
                                <input type="date" name="fechaPublicacion" id="fechaPublicacion"
                                    class="rounded-xl border-gray-200 bg-white text-gray-700 py-3 shadow-sm" required>
                            </div>
                        </div>
                    </section>

                    <div class="flex justify-end pt-4">
                        <button type="submit"
                            class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition-all transform active:scale-95">
                            Publicar Oferta
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-app-layout>

@include('Footer')
