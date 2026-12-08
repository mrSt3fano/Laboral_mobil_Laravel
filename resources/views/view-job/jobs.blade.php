<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal de Empleo - Encuentra tu trabajo ideal</title>

    <script>
        window.isAuthenticated = {{auth()->check() ? 'true' : 'false'}};
    </script>

    @vite([
        'resources/css/app.css',
        'resources/css/css_job/main.css',
        'resources/css/css_job/filters.css',
        'resources/css/css_job/profile.css',

        'resources/js/app.js',
        'resources/js/bootstrap.js',
        'resources/js/js-job/app.js',
        'resources/js/js-job/iniciador.js',
        'resources/js/js-job/filters.js',
        'resources/js/js-job/jobs.js',
        'resources/js/js-job/jobs-info.js',
        'resources/js/js-job/profile.js'
    ])
</head>

<body>

    <div class="h-16">
        @include('Navegacion')
    </div>

    <main class="main-content">

<div class="block sm:hidden p-4 bg-white">

            <h2 class="text-xl font-bold text-slate-900 mb-2 text-center">Explora Nuestras Ofertas Laborales</h2>

            <div class="mb-8">
                @auth
                <a href="{{ route('SubirArchivo') }}"
                    class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-3 rounded-lg font-semibold transition-colors">
                    Leer CV con IA
                </a>
                @else
                <a href="{{ route('login') }}"
                    class="block w-full bg-slate-400 text-white text-center py-3 rounded-lg font-semibold cursor-not-allowed opacity-75">
                    Inicia sesión para subir CV
                </a>
                @endauth
            </div>

            <div x-data="{ active: null }" class="space-y-4">
                <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest border-b pb-2">Preguntas frecuentes</h4>

                <div class="border border-slate-200 rounded-lg overflow-hidden">
                    <button @click="active = (active === 1 ? null : 1)" class="w-full flex justify-between items-center p-4 bg-slate-50 text-left">
                        <span class="text-sm font-bold text-slate-700">¿Cómo me postulo?</span>
                        <svg class="transition-transform duration-300" :class="active === 1 ? 'rotate-180' : ''" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <div x-show="active === 1" x-collapse class="p-4 text-sm text-slate-600 bg-white">
                        <p><strong>Postular es rápido y sencillo.</strong></p>
                        <p>Ingresa a la oferta y haz clic en <strong>"Quiero postular"</strong>.</p>
                    </div>
                </div>

                <div class="border border-slate-200 rounded-lg overflow-hidden">
                    <button @click="active = (active === 2 ? null : 2)" class="w-full flex justify-between items-center p-4 bg-slate-50 text-left">
                        <span class="text-sm font-bold text-slate-700">Actualiza tu perfil</span>
                        <svg class="transition-transform duration-300" :class="active === 2 ? 'rotate-180' : ''" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <div x-show="active === 2" x-collapse class="p-4 text-sm text-slate-600 bg-white">
                        <p><strong>Mantener tu perfil actualizado aumenta tus oportunidades laborales.</strong></p>
                        <p>Puedes editar tu información personal faltante, experiencia, estudios y habilidades en cualquier momento desde la sección <strong>"Actualizar mi Perfil"</strong>.</p>
                        <p>Un perfil completo y actualizado permite a los reclutadores conocerte mejor y contactarte para oportunidades acordes a tu perfil.</p>

                    </div>
                </div>

                <div class="border border-slate-200 rounded-lg overflow-hidden">
                    <button @click="active = (active === 3 ? null : 3)" class="w-full flex justify-between items-center p-4 bg-slate-50 text-left">
                        <span class="text-sm font-bold text-slate-700">Recomendaciones</span>
                        <svg class="transition-transform duration-300" :class="active === 3 ? 'rotate-180' : ''" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <div x-show="active === 3" x-collapse class="p-4 text-sm text-slate-600 bg-white">
                        <ul class="list-disc pl-4 space-y-1">
                            <li>Sube tu CV como pdf para que nuestro sistema lo lea automáticamente.</li>
                            <li>Cuando subas tu archivo sé específico con las fechas en tu CV para un almacenamiento completo.</li>
                            <li>Si olvidate tus credenciales contacta con nosotros.</li>
                            <li>Si nuestro sistema no recopila todos tus datos, puedes actualizar sólo los datos que faltan manualmente.</li>
                            <li>Un perfil bien estructurado y honesto genera mayor confianza en los empleadores.</li>

                        </ul>
                    </div>
                </div>

                <div class="border border-slate-200 rounded-lg overflow-hidden">
                    <button @click="active = (active === 4 ? null : 4)" class="w-full flex justify-between items-center p-4 bg-slate-50 text-left">
                        <span class="text-sm font-bold text-slate-700">Contacto con soporte</span>
                        <svg class="transition-transform duration-300" :class="active === 4 ? 'rotate-180' : ''" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <div x-show="active === 4" x-collapse class="p-4 text-sm text-slate-600 bg-white">
                        <p><strong>Si tienes dudas o presentas algún inconveniente con la plataforma, nuestro equipo de soporte está disponible para ayudarte.</strong></p>
                        <p>Puedes contactarnos a través del siguiente correo: <a href="mailto:gestion@corporacionibgroup.pe" style="color: #1e3a8a; text-decoration: underline;">gestion@corporacionibgroup.pe</a></p>
                        <p>Nos esforzamos por responder en el menor tiempo posible y brindarte una solución clara y efectiva.</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="container">
            <div class="content-grid-responsive">

                <div>
                    <aside class="filters-sidebar">
                        <h3 class="filters-title">Filtrar por:</h3>
                        <div>
                            <div class="filters-container">
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterUbicacion">Ubicación</label>
                                    <select id="filterUbicacion" class="filter-select">
                                        <option value="">Todas</option>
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
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterArea">Área</label>
                                    <select id="filterArea" class="filter-select">
                                        <option value="">Todas las áreas</option>
                                        <option value="ventas">Ventas</option>
                                        <option value="callcenter">CallCenter/Telemercadeo</option>
                                        <option value="atencion">Atención a clientes</option>
                                        <option value="almacen">Almacén/Logística</option>
                                        <option value="produccion">Producción/Operarios</option>
                                        <option value="administracion">Administración/Oficina</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterTipo">Tipo de Empleo</label>
                                    <select id="filterTipo" class="filter-select">
                                        <option value="">Todos los tipos</option>
                                        <option value="tiempo_completo">Tiempo Completo</option>
                                        <option value="medio_tiempo">Medio Tiempo</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label class="filter-heading" for="filterModalidad">Modalidad</label>
                                    <select id="filterModalidad" class="filter-select">
                                        <option value="">Todas las modalidades</option>
                                        <option value="presencial">Presencial</option>
                                        <option value="remoto">Remoto</option>
                                    </select>
                                </div>
                            </div>

                            <div class="filter-actions">
                                <button class="btn-clear-filters" id="clearFilters">Limpiar filtros</button>

                            </div>
                        </div>
                    </aside>

                    <section class="jobs-section">
                        <div class="jobs-header">
                            <div class="results-info">
                                <h2 id="resultsCount">0 ofertas encontradas</h2>
                            </div>
                            <div class="sort-options">
                                <label for="sortBy">Ordenar por:</label>
                                <select id="sortBy">
                                    <option value="relevancia">Relevancia</option>
                                    <option value="fecha">Más recientes</option>
                                </select>
                            </div>
                        </div>
                        <div class="jobs-list" id="jobsList"></div>
                        <div class="no-results" id="noResults" style="display: none;">
                            <div class="no-results-content">
                                <h3>No se encontraron ofertas</h3>
                            </div>
                        </div>
                        <div class="load-more-container">
                            <button class="btn-load-more" id="loadMoreJobs">Cargar más ofertas</button>
                        </div>
                    </section>
                </div>

                <aside id="infoSidebar" class="info-sidebar hidden lg:block">
                    <img src="img/IBGroup.png" alt="Logo Empresa" class="company-logo">
                    <h2 class="company-name">Explora Nuestras Ofertas Laborales</h2>
                    <p class="company-subtitle">Oportunidades laborales para profesionales de alto impacto.</p>
                    <div class="info-sidebar-actions">
                        <button id="btnSubirCVGeneral" class="btn-primary-sidebar" {{ auth()->check() ? '' : 'disabled' }}>
                            {{ auth()->check() ? 'Leer CV con IA' : 'Inicia sesión para subir CV' }}
                        </button>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    @include('Footer')

    <!-- Modal de Detalle de Trabajo (Móvil) -->
    <div class="modal" id="jobDetailModal" style="display: none;">
        <div class="modal-overlay" id="jobDetailOverlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="jobDetailTitle">Detalle de la Oferta</h3>
                <button class="modal-close" id="closeJobDetailModal">&times;</button>
            </div>
            <div class="modal-body" id="jobDetailModalBody">
                <!-- Se puebla dinámicamente desde jobs-info.js -->
            </div>
        </div>
    </div>

    <!-- Modal de Aplicación (Subir CV) -->
    <div class="modal" id="applyModal" style="display: none;">
        <div class="modal-overlay" id="modalOverlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>Postular a la oferta</h3>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="applyJobInfo"></div>
                <div class="upload-area" id="uploadArea">
                    <div class="upload-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <div class="upload-text">
                        <p><strong>Haz clic para subir</strong> o arrastra y suelta</p>
                        <p>PDF, DOC o DOCX (Máx. 5MB)</p>
                    </div>
                    <input type="file" id="cvFileInput" accept=".pdf,.doc,.docx">
                </div>

                <div id="cvFilePreview" style="display: none;">
                    <div class="file-info">
                        <div class="file-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="file-details">
                            <div class="file-name" id="cvFileName"></div>
                            <div class="file-size" id="cvFileSize"></div>
                        </div>
                        <button class="remove-btn" id="removeCvBtn">&times;</button>
                    </div>
                    <div class="progress-container" id="cvProgressContainer" style="display: none;">
                        <div class="progress-bar">
                            <div class="progress-fill" id="cvProgressFill"></div>
                        </div>
                        <div class="progress-text" id="cvProgressText">0%</div>
                    </div>
                </div>

                <div id="cvMessage" class="message"></div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" id="cancelApply">Cancelar</button>
                <button class="btn-submit" id="submitApplication">Enviar postulación</button>
            </div>
        </div>
    </div>
    <section class="profile-section" id="postulacionesSection" style="display: none;">...</section>
    <section class="profile-section" id="favoritosSection" style="display: none;">...</section>

</body>

</html>
