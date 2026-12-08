<!doctype html>
<html lang="es" class="scroll-smooth">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="IBHunters - Executive Search">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="fontawesome-5.10.1/css/all.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#071e40',
                        brandBlue: '#3b82f6',
                    },
                    fontFamily: {
                        montserrat: ['Montserrat', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer components {
            .tit-p { @apply font-bold text-navy uppercase block mb-4 text-center; }
            .cont-p { @apply text-gray-600 text-justify leading-relaxed text-sm; }
            .vermas-p { @apply bg-navy py-2 px-4 rounded mt-4 transition-all hover:opacity-90 text-center; }
            .inp { @apply w-full rounded-md border-gray-300 focus:border-brandBlue focus:ring-brandBlue shadow-sm p-2 bg-white border; }
        }
        .transition { transform: scale(1.05); transition: all 0.3s ease; }
    </style>

    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-59801623-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'UA-59801623-1');

        $(document).ready(function  () {
            $('.effect').hover(function () {
                $(this).addClass('transition');
            }, function () {
                $(this).removeClass('transition');
            });

            // Lógica de toggle original
            $(".ver-cont-PMBC, .ver-cont-GCC, .ver-cont-BRS, .ver-cont-AC").hide();
            $(".mas-infoPMBC").click(function () {
                $(".ver-cont-PMBC").toggle();
            });
            $(".mas-infoGCC").click(function () {
                $(".ver-cont-GCC").toggle();
            });
            $(".mas-infoBRS").click(function () {
                $(".ver-cont-BRS").toggle();
            });
            $(".mas-infoAC").click(function () {
                $(".ver-cont-AC").toggle();
            });
        });

        function SoloNumeros(evt) {
            let keynum = window.event ? evt.keyCode : evt.which;
            if ((keynum > 47 && keynum < 58) || keynum == 8 || keynum == 13) return true;
            alert("Ingresar solo numeros");
            return false;
    }
    </script>
</head>

<body id="cu" class="font-montserrat bg-white text-gray-800">

    <header class="bg-navy sticky top-0 z-[100] shadow-md py-3">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between gap-4">
                <a class="shrink-0 min-w-[200px]" href="/">
                    <img src="img/executivesearch.png" width="180" height="45" alt="IBHunters">
                </a>

                <nav class="hidden lg:flex flex-1 justify-center">
                    <ul class="flex items-center gap-6 m-0 p-0 list-none">
                        <li><a href="#"
                                class="text-white hover:opacity-80 font-medium text-[0.85rem] whitespace-nowrap transition-all">INICIO</a>
                        </li>
                        <li><a href="#nosotros"
                                class="text-white hover:opacity-80 font-medium text-[0.85rem] whitespace-nowrap transition-all">NOSOTROS</a>
                        </li>
                        <li><a href="#metodologia"
                                class="text-white hover:opacity-80 font-medium text-[0.85rem] whitespace-nowrap transition-all">METODOLOGÍA</a>
                        </li>
                        <li><a href="#diferencia"
                                class="text-white hover:opacity-80 font-medium text-[0.85rem] whitespace-nowrap transition-all uppercase">¿Qué
                                nos diferencia?</a></li>
                        <li><a href="#contacto"
                                class="text-white hover:opacity-80 font-medium text-[0.85rem] whitespace-nowrap transition-all">CONTACTO</a>
                        </li>
                        <li><a href="{{ route('usuarioName') }}"
                                class="text-brandBlue hover:brightness-110 font-bold text-[0.85rem] whitespace-nowrap transition-all">TRABAJOS</a>
                        </li>
                    </ul>
                </nav>

                <!-- Mobile-specific quick links and social icons (Logo hidden on laptop) -->
                <div class="flex items-center justify-between lg:justify-end gap-2 overflow-hidden flex-1 lg:flex-none">
                    <a class="lg:hidden shrink w-auto min-w-0 max-w-[120px] sm:max-w-[180px]" href="/">
                        <img src="img/executivesearch.png" class="w-full h-auto" alt="IBHunters">
                    </a>

                    <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                        <!-- Quick Links (Mobile Only) -->
                        <div class="lg:hidden flex gap-2 items-center">
                            <a href="{{ url('/') }}"
                                class="text-white text-[0.6rem] font-medium tracking-tighter uppercase whitespace-nowrap">INICIO</a>
                            <a href="{{ route('usuarioName') }}"
                                class="text-[#3b82f6] text-[0.6rem] font-bold tracking-tighter whitespace-nowrap">TRABAJOS</a>
                        </div>

                        <div class="flex gap-1 items-center">
                            <a href="https://www.facebook.com/ibgcorpoficial/" target="_blank"
                                class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-all">
                                <i class="fab fa-facebook-f text-[8px]"></i>
                            </a>
                            <a href="https://www.linkedin.com/company/corporacion-ibgroup/" target="_blank"
                                class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-all">
                                <i class="fab fa-linkedin-in text-[8px]"></i>
                            </a>
                            <a href="https://twitter.com/IBGroupConsulto" target="_blank"
                                class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-all">
                                <i class="fab fa-twitter text-[8px]"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div :class="{'block': open, 'hidden': ! open}"
                    class="hidden sm:hidden bg-white border-b border-gray-200">
                    <div class="pt-2 pb-3 space-y-1">
                        <x-responsive-nav-link :href="url('/')" :active="request()->is('/')">
                            {{ __('INICIO') }}
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('usuarioName')" :active="request()->routeIs('usuarioName')">
                            {{ __('TRABAJOS') }}
                        </x-responsive-nav-link>
                    </div>
                </div>
            </div>
    </header>

    <div class="relative overflow-hidden w-full h-auto">
        <div class="flex transition-transform duration-500">
            <img src="img/slider2.jpg" class="w-full object-cover" alt="Slider">
        </div>
    </div>

    <section id="nosotros" class="py-16">
        <div class="container mx-auto px-4 max-w-5xl">
            <h2 class="text-center text-navy text-3xl font-extrabold mb-4">NOSOTROS</h2>
            <hr class="w-24 mx-auto border-t-2 border-navy mb-8">
            <p class="text-justify leading-relaxed mb-10">

IBhunters es una unidad de negocio de IBCorp que cuenta con más de 10 años de experiencia gestionando procesos de Reclutamiento de Profesionales Altamente Especializados y Headhunting Ejecutivo. Nuestra experiencia nos permite realizar con éxito búsquedas de Ejecutivos de diversos niveles directivos, Profesionales Sénior, Posiciones de diversas especialidades de la Ingeniería y posiciones de profesionales altamente calificados de diversas profesiones. Tenemos gran experiencia buscando regionalmente con éxito posiciones para los sectores de construcción e infraestructura, energía, minería, hidrocarburos, tecnologías de información, y en general búsquedas de candidatos para empresas que requieren posiciones difíciles de encontrar por su nivel de calificación y competencias, por su escasez, por la rigidez en el perfil (licitaciones), por gran experiencia laboral y académica requerida.
            </p>
            <img src="img/procesoExitoso.jpg" class="effect shadow-lg mx-auto block max-w-full h-auto rounded-lg"
                alt="Proceso Exitoso">
        </div>
    </section>

    <section id="metodologia" class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-center text-navy text-3xl font-extrabold mb-4">¿CÓMO LO HACEMOS?</h2>
            <hr class="w-24 mx-auto border-t-2 border-navy mb-12">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div class="flex flex-col items-center">
                    <span class="tit-p">Evaluación del contexto y atractivo del puesto</span>
                    <img src="img/paso1.jpg" class="effect rounded-lg shadow-md" alt="Paso 1">
                </div>
                <div class="flex flex-col items-center">
                    <span class="tit-p">Perfil del Puesto</span>
                    <img src="img/paso2.jpg" class="effect rounded-lg shadow-md" alt="Paso 2">
                </div>
                <div class="flex flex-col items-center">
                    <span class="tit-p">Metodologías</span>
                    <img src="img/paso3.jpg" class="effect rounded-lg shadow-md" alt="Paso 3">
                </div>
                <div class="flex flex-col items-center">
                    <span class="tit-p">Estrategias de búsqueda</span>
                    <img src="img/paso4.jpg" class="effect rounded-lg shadow-md" alt="Paso 4">
                </div>
                <div class="flex flex-col items-center">
                    <span class="tit-p text-center px-4">Contacto inicial y elaboración de short list de
                        candidatos</span>
                    <img src="img/paso5.jpg" class="effect rounded-lg shadow-md" alt="Paso 5">
                </div>
                <div class="flex flex-col items-center">
                    <span class="tit-p">Cierre con el candidato seleccionado</span>
                    <img src="img/paso6.jpg" class="effect rounded-lg shadow-md" alt="Paso 6">
                </div>
            </div>
        </div>
    </section>

    <section id="diferencia" class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-center text-navy text-3xl font-extrabold mb-4 uppercase">¿QUÉ NOS DIFERENCIA?</h2>
            <hr class="w-24 mx-auto border-t-2 border-navy mb-12">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-6xl mx-auto">
                <div class="flex flex-col items-center">
                    <span class="tit-p">Potente Modelo de Búsqueda de Candidatos</span>
                    <img src="img/dif1.jpg" class="rounded shadow-sm mb-4" alt="Diferencia 1">
                    <a href="#diferencia" class="mas-infoPMBC vermas-p text-white text-xs font-bold">
                        <span class="fas fa-angle-double-right mr-2"></span> VER MÁS <span
                            class="fas fa-angle-double-left ml-2"></span>
                    </a>
                    <div class="ver-cont-PMBC mt-4 p-4 bg-gray-50 border-l-4 border-navy rounded">
                        <p class="cont-p">Para la efectividad en nuestra búsqueda, utilizamos las mejores herramientas de búsqueda para que nos faciliten hallar los perfiles que nos piden. Gracias a los años que tenemos en el mercado tenemos experiencia en procesos de búsqueda de perfiles muy complejos y difíciles para empresas del sector Construcción, Energía, Minería, Industrial, Tecnologías de Información y entre otros. IB Hunters busca brindar a nuestros clientes el mejor talento dentro del mercado y en el menor tiempo posible. Buscamos y encontramos candidatos que agreguen valor a la organización y que tengan la capacidad de lograr resultados mayores al de la competencia.</p>
                    </div>
                </div>
                <div class="flex flex-col items-center">
                    <span class="tit-p">Gran capacidad consultiva</span>
                    <img src="img/dif2.jpg" class="rounded shadow-sm mb-4" alt="Diferencia 2">
                    <a href="#diferencia" class="mas-infoGCC vermas-p text-white text-xs font-bold">
                        <span class="fas fa-angle-double-right mr-2"></span> VER MÁS <span
                            class="fas fa-angle-double-left ml-2"></span>
                    </a>
                    <div class="ver-cont-GCC mt-4 p-4 bg-gray-50 border-l-4 border-navy rounded">
                        <p class="cont-p">Nuestros objetivos son definidos, por ello diseñamos el perfil del candidato ideal, en conjunto con nuestro cliente, recaudando toda la información. Desde ese momento, gestionamos las posibles brechas que se puedan presentar entre el perfil deseado y los candidatos disponibles en el mercado laboral. Encontramos no solo profesionales que poseen la experiencia y el conocimiento que se requiere, sino también encontramos candidatos que encajan con la cultura de la organización.</p>
                    </div>
                </div>
                <div class="flex flex-col items-center">
                    <span class="tit-p">Búsqueda con reclutadores en simultáneo</span>
                    <img src="img/dif3.jpg" class="rounded shadow-sm mb-4" alt="Diferencia 3">
                    <a href="#diferencia" class="mas-infoBRS vermas-p text-white text-xs font-bold">
                        <span class="fas fa-angle-double-right mr-2"></span> VER MÁS <span
                            class="fas fa-angle-double-left ml-2"></span>
                    </a>
                    <div class="ver-cont-BRS mt-4 p-4 bg-gray-50 border-l-4 border-navy rounded">
                        <p class="cont-p">Tenemos la capacidad para asumir las difíciles búsquedas de ejecutivos de alto nivel, sin perder la calidad en nuestros procesos de selección; contamos con una estructura altamente organizada, que nos diferencia de otros. Dicha estructura está dirigida por Consultores experimentados que se encargan de entender el perfil y liderar la búsqueda. Esta búsqueda es ejecutada de manera simultánea por diversos reclutadores que tienen como objetivo una misma búsqueda. Esto nos permite presentar candidatos con alta capacidad de respuesta y calidad en los perfiles presentados en tiempo récord.</p>
                    </div>
                </div>
                <div class="flex flex-col items-center">
                    <span class="tit-p">Assessment center</span>
                    <img src="img/dif5.jpg" class="rounded shadow-sm mb-4" alt="Diferencia 4">
                    <a href="#diferencia" class="mas-infoAC vermas-p text-white text-xs font-bold">
                        <span class="fas fa-angle-double-right mr-2"></span> VER MÁS <span
                            class="fas fa-angle-double-left ml-2"></span>
                    </a>
                    <div class="ver-cont-AC mt-4 p-4 bg-gray-50 border-l-4 border-navy rounded">
                        <p class="cont-p">En este proceso brindamos acompañamiento en dónde el candidato seleccionado podrá potenciar aún más las habilidades que tiene y ponerlas en práctica en su nuevo campo de trabajo. Se le facilitará la transición a sus nuevos roles y se le guiará cuando exista alguna crisis o dificultad con su equipo. Buscamos fortalecer sus habilidades visibles para su entorno laboral y ejercitar el liderazgo ante los desafíos que se presenten.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="contacto" class="bg-gray-100 py-16">
        <div class="container mx-auto px-4 max-w-4xl">
            <form method="POST" action="{{ route('contact') }}">
                @csrf
                <h2 class="text-center text-navy text-3xl font-extrabold mb-4">CONTACTO</h2>
                <hr class="w-24 mx-auto border-t-2 border-navy mb-12">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Nombres y Apellidos</label>
                        <input type="text" class="inp" name="nombape" placeholder="Ingrese sus Nombres y Apellidos"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Teléfono Fijo</label>
                        <input type="text" class="inp" name="tlfFijo" placeholder="Ingrese su teléfono fijo" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Celular</label>
                        <input type="text" class="inp" name="telefono" placeholder="946696666"
                            onkeypress="return SoloNumeros(event);" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Email</label>
                        <input type="email" class="inp" name="email" placeholder="nombre@ejemplo.com" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Empresa</label>
                        <input type="text" class="inp" name="empresa" placeholder="Nombre de su empresa" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Rubro de Empresa</label>
                        <select class="inp" name="rubro" required>
                            <option value="">Elija una opción</option>
                            <option value="Construccion">Construcción</option>
                            <option value="Electricidad">Electricidad</option>
                            <option value="Hidrocarburos">Hidrocarburos</option>
                            <option value="Industrial">Industrial</option>
                            <option value="Ingenieria">Ingeniería</option>
                            <option value="Mineria">Minería</option>
                            <option value="Otros">Otros</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">RUC</label>
                        <input type="text" class="inp" name="ruc" maxlength="11" onkeypress="return SoloNumeros(event);"
                            placeholder="RUC de su empresa" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Cargo</label>
                        <input type="text" class="inp" name="cargo" placeholder="Ingrese su cargo" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Cantidad de puestos</label>
                        <input type="number" class="inp" name="cntPuestos" placeholder="Cantidad a buscar" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Tipo de puesto</label>
                        <select class="inp" name="tipoPuesto" required>
                            <option value="">Elija una opción</option>
                            <option value="Personal de base">Personal de base</option>
                            <option value="Mando medios">Mando medios</option>
                            <option value="Gerentes o Directivos">Gerentes o Directivos</option>
                            <option value="Profesional altamente especializado">Profesional altamente especializado
                            </option>
                            <option value="Otros">Otros</option>
                        </select>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-semibold mb-2">Mensaje:</label>
                    <textarea class="inp h-32" name="mensaje" placeholder="Ingrese su mensaje aquí..."
                        required></textarea>
                </div>

                <div class="text-center">
                    <button type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-extrabold py-3 px-10 rounded-lg shadow-lg transition-transform active:scale-95 flex items-center gap-2 mx-auto">
                        <span class="fas fa-envelope"></span> ENVIAR
                    </button>
                    <p class="text-[10px] text-gray-500 mt-6 max-w-lg mx-auto">
                        Al Hacer clic en enviar, Usted manifiesta su consentimiento para que IBCORP realice el
                        tratamiento de sus datos personales, conforme a las <a href="terminos.html" target="blank"
                            class="text-navy font-bold underline">Condiciones y Términos detallados</a>.
                    </p>
                </div>
            </form>
        </div>
    </div>

    @include('Footer')

</body>

</html>
