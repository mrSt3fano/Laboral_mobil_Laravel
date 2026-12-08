<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Generar Perfil con IA') }}
    </h2>
</x-slot>

<div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8 space-y-10" x-data="{ fileName: '', loading: false }">

    <div class="max-w-2xl mx-auto bg-white p-8 shadow-sm border border-gray-100 rounded-xl">
        <form action="{{ route('cv.enviar') }}" method="POST" enctype="multipart/form-data" @submit="loading = true">
            @csrf

            <div class="text-center mb-8">
                <div class="inline-block px-3 py-1 bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wider rounded-full mb-3">
                    Tecnología de Procesamiento Natural
                </div>
                <h3 class="text-gray-800 font-bold text-xl">Sube tu CV a nuestro sistema</h3>
                <p class="text-gray-500 text-sm mt-2 leading-relaxed max-w-sm mx-auto">
                    Nuestra IA analizará tu experiencia y completará tu perfil profesional automáticamente.
                </p>
                <p class="mt-4 max-w-sm mx-auto bg-amber-50 border-l-4 border-amber-400 p-3 text-amber-800 text-sm leading-relaxed shadow-sm">

                    Recuerde que tiene 5 intentos por día
                </p>
            </div>

            <div class="border border-gray-200 rounded-2xl p-6 bg-gray-50/30">

                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center transition-colors duration-300"
                        :class="fileName ? 'bg-emerald-500 text-white' : 'bg-emerald-100 text-emerald-500'">
                        <template x-if="!fileName">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </template>
                        <template x-if="fileName">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </template>
                    </div>
                </div>

                <div class="relative border-2 border-dashed rounded-xl p-8 transition-all group"
                    :class="fileName ? 'border-emerald-500 bg-emerald-50/50' : 'border-emerald-200 bg-white hover:bg-emerald-50'">

                    <label for="cv" class="flex flex-col items-center cursor-pointer">
                        <span class="text-emerald-600 font-semibold underline group-hover:text-emerald-700 text-center"
                            x-text="fileName ? 'Archivo seleccionado' : 'Haz clic aquí para subir tu CV'"></span>

                        <span class="text-emerald-800 font-bold text-sm mt-3 bg-white px-4 py-1 rounded-full shadow-sm border border-emerald-100"
                            x-show="fileName" x-text="fileName"></span>

                        <span class="text-gray-400 text-xs mt-2 italic" x-show="!fileName">Documento PDF (Máx. 5MB)</span>

                        <input type="file"
                            id="cv"
                            name="cv"
                            accept=".pdf"
                            required
                            @change="fileName = $event.target.files[0].name"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </label>
                </div>

                <div class="mt-8">
                    <div class="flex items-center gap-3 p-3 bg-amber-50 border border-amber-100 rounded-lg mb-4" x-show="fileName">
                        <svg class="w-5 h-5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-[11px] text-amber-700 font-medium">
                            <strong>Nota:</strong> La recopilación de datos puede tardar unos momentos mientras la IA procesa tu información. Por favor, no cierres la ventana.
                        </p>
                    </div>

                    <button type="submit"
                        :disabled="loading"
                        class="w-full flex justify-center items-center gap-3 px-8 py-4 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all duration-300 disabled:opacity-70 disabled:cursor-not-allowed">

                        <svg x-show="loading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>

                        <span x-text="loading ? 'Procesando perfil...' : 'Quiero que la IA lo lea'"></span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="max-w-2xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="p-5 bg-white rounded-xl border border-gray-100">
            <h4 class="text-sm font-bold text-gray-800 flex items-center gap-2 mb-2">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2" />
                </svg>
                Privacidad Garantizada
            </h4>
            <p class="text-xs text-gray-500 leading-relaxed">
                Tus datos son procesados de forma segura bajo estándares de encriptación. Solo se utilizarán para la creación de tu perfil profesional en IBHunter.
            </p>
        </div>
        <div class="p-5 bg-white rounded-xl border border-gray-100">
            <h4 class="text-sm font-bold text-gray-800 flex items-center gap-2 mb-2">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-width="2" />
                </svg>
                Optimización de Perfil
            </h4>
            <p class="text-xs text-gray-500 leading-relaxed">
                El sistema detectará automáticamente tus habilidades clave, años de experiencia y nivel académico, ahorrándote hasta 15 minutos de llenado manual.
            </p>
        </div>
    </div>

</div>
