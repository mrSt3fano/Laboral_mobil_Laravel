<head>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<div>
    <nav x-data="{ open: false }" class="fixed top-0 z-50 w-full shadow-md transition-all duration-300"
        style="background-color:#071e40;">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <div class="hidden sm:flex shrink-0 items-center">
                    <a class="inline-block py-1 mr-4 align-top" href="{{ route('index') }}">
                        <img src="{{ asset('img/executivesearch.png') }}" width="185" height="50" class="block"
                            alt="Logo">
                    </a>
                </div>

                <div class="hidden sm:flex flex-1 justify-center">
                    <ul
                        style="list-style: none; display: flex; gap: 1.5rem; margin: 0; padding: 0; align-items: center; flex-wrap: nowrap;">
                        <li><a href="{{ url('/') }}"
                                style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">INICIO</a>
                        </li>
                        <li><a href="{{ url('/#nosotros') }}"
                                style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">NOSOTROS</a>
                        </li>
                        <li><a href="{{ url('/#metodologia') }}"
                                style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">METODOLOGÍA</a>
                        </li>
                        <li><a href="{{ url('/#diferencia') }}"
                                style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">¿QUÉ
                                NOS DIFERENCIA?</a></li>
                        <li><a href="{{ url('/#contacto') }}"
                                style="color: white; text-decoration: none; font-weight: 500; font-size: 0.85rem; white-space: nowrap;">CONTACTO</a>
                        </li>
                        <li><a href="{{ route('usuarioName') }}"
                                style="color: #3b82f6; text-decoration: none; font-weight: 600; font-size: 0.85rem; white-space: nowrap;">TRABAJOS</a>
                        </li>
                    </ul>
                </div>

                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="block px-4 py-2 text-xs text-gray-400 border-b border-gray-100">
                                <strong>{{ Auth::user()->name }}</strong><br>
                                <span>{{ Auth::user()->email }}</span>
                            </div>

                            @if (Auth::user()->rol == 1 || Auth::user()->rol == 2)
                            <x-dropdown-link :href="route('administradorName')">{{ __('Publicar') }}</x-dropdown-link>
                            @else
                            <x-dropdown-link :href="route('pregunta')">{{ __('¿Desea publicar?') }}</x-dropdown-link>
                            @endif

                            @if (Auth::user()->rol == 1)
                            <x-dropdown-link :href="route('gerenciaName')">{{ __('Gerencia') }}</x-dropdown-link>
                            @endif

                            <div class="border-t border-gray-100"></div>
                            <x-dropdown-link
                                :href="route('profile.edit')">{{ __('Actualizar mi Login') }}</x-dropdown-link>
                            <x-dropdown-link
                                :href="route('actualizarDatos')">{{ __('Actualizar mi Perfil') }}</x-dropdown-link>
                            <x-dropdown-link :href="route('SubirArchivo')">{{ __('Lector IA') }}</x-dropdown-link>

                            <div class="border-t border-gray-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Cerrar Sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                    @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}"
                            class="text-white text-sm font-medium hover:text-blue-400">Iniciar sesión</a>
                        @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">Regístrate</a>
                        @endif
                    </div>
                    @endauth
                </div>

                <div class="flex sm:hidden shrink items-center min-w-0">
                    <a class="inline-block py-1 mr-2 align-top max-w-[120px] sm:max-w-none" href="{{ route('index') }}">
                        <img src="{{ asset('img/executivesearch.png') }}" class="w-full h-auto" alt="Logo">
                    </a>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Quick Links & Social (Mobile Only) -->
                    <div class="flex sm:hidden items-center gap-2">
                        <a href="{{ url('/') }}"
                            class="text-white text-[0.6rem] font-medium tracking-tighter uppercase whitespace-nowrap">INICIO</a>
                        <a href="{{ route('usuarioName') }}"
                            class="text-blue-400 text-[0.6rem] font-bold tracking-tighter whitespace-nowrap">TRABAJOS</a>

                        <div class="flex gap-1 items-center">
                            <a href="https://www.facebook.com/ibgcorpoficial/" target="_blank"
                                class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center text-white">
                                <i class="fab fa-facebook-f text-[8px]"></i>
                            </a>
                            <a href="https://www.linkedin.com/company/corporacion-ibgroup/" target="_blank"
                                class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center text-white">
                                <i class="fab fa-linkedin-in text-[8px]"></i>
                            </a>
                            <a href="https://twitter.com/IBGroupConsulto" target="_blank"
                                class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center text-white">
                                <i class="fab fa-twitter text-[8px]"></i>
                            </a>
                        </div>
                    </div>

                    <button @click="open = ! open"
                        class="inline-flex sm:hidden items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">

                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-b border-gray-200">
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="url('/')" :active="request()->is('/')">
                    {{ __('INICIO') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('usuarioName')" :active="request()->routeIs('usuarioName')">
                    {{ __('TRABAJOS') }}
                </x-responsive-nav-link>

            </div>

            <div class="pt-4 pb-1 border-t border-gray-200">
                @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    @if (Auth::user()->rol == 1 || Auth::user()->rol == 2)
                    <x-responsive-nav-link :href="route('administradorName')">
                        {{ __('Publicar') }}
                    </x-responsive-nav-link>
                    @else
                    <x-responsive-nav-link :href="route('pregunta')">
                        {{ __('¿Desea publicar?') }}
                    </x-responsive-nav-link>
                    @endif

                    @if (Auth::user()->rol == 1)
                    <x-responsive-nav-link :href="route('gerenciaName')">
                        {{ __('Gerencia') }}
                    </x-responsive-nav-link>
                    @endif

                    <hr class="my-1 border-gray-200">

                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Actualizar mi Login') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('actualizarDatos')">
                        {{ __('Actualizar mi Perfil') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('SubirArchivo')">
                        {{ __('Lector IA') }}
                    </x-responsive-nav-link>

                    <hr class="my-1 border-gray-200">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Cerrar Sesión') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
                @else
                <div class="mt-3 space-y-1 px-4 pb-3">
                    <a href="{{ route('login') }}"
                        class="block text-base font-medium text-gray-600 hover:text-gray-800">
                        {{ __('Iniciar sesión') }}
                    </a>
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="block text-base font-medium text-blue-600 hover:text-blue-800 mt-2">
                        {{ __('Regístrate') }}
                    </a>
                    @endif
                </div>
                @endauth
            </div>
        </div>
    </nav>
</div>
