<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <!-- Logo Institucional Small -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/logo_IPP_PNG.png') }}" alt="IPPP Banner" style="height: 48px !important; width: auto !important; object-fit: contain !important;" class="block h-12 w-auto">
                        <div class="hidden lg:block border-l border-gray-200 pl-3">
                            <span class="block text-[10px] font-black text-indigo-600 uppercase tracking-widest leading-none">Biblioteca</span>
                            <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-tighter leading-none mt-1">SISTEMA INSTITUCIONAL</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-[10px] font-black uppercase tracking-widest">
                        {{ __('Escritorio') }}
                    </x-nav-link>

                    <x-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')" class="text-[10px] font-black uppercase tracking-widest">
                        {{ __('Colección') }}
                    </x-nav-link>

                    @if(\App\Models\SiteSetting::getValue('enable_digital_repository', '1') !== '0')
                    <x-nav-link :href="route('academic.index')" :active="request()->routeIs('academic.*')" class="text-[10px] font-black uppercase tracking-widest">
                        {{ __('Repositorio Digital') }}
                    </x-nav-link>
                    @endif
                    
                    @if(Auth::user()->isAdmin())
                        @if(Auth::user()->isSuperAdmin())
                            <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="text-[10px] font-black uppercase tracking-widest text-indigo-600">
                                {{ __('Gestión Personal') }}
                            </x-nav-link>
                        @endif

                        <x-nav-link :href="route('loans.index')" :active="request()->routeIs('loans.*')" class="text-[10px] font-black uppercase tracking-widest">
                            {{ __('Préstamos') }}
                        </x-nav-link>

                        <x-nav-link :href="route('import.index')" :active="request()->routeIs('import.*')" class="text-[10px] font-black uppercase tracking-widest">
                            {{ __('Carga Masiva') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="flex flex-col items-end mr-4">
                    <span class="text-[10px] font-black text-gray-900 leading-none">{{ Auth::user()->name }}</span>
                    <span class="text-[8px] font-bold text-indigo-500 uppercase tracking-widest mt-1">
                        {{ Auth::user()->position ?: (Auth::user()->isSuperAdmin() ? 'Super Usuario' : (Auth::user()->isLibrarian() ? 'Encargado Biblioteca' : 'Alumno / Lector')) }}
                    </span>
                </div>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center p-2 border border-transparent text-sm leading-4 font-medium rounded-full text-gray-500 bg-gray-50 hover:text-gray-700 transition ease-in-out duration-150">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('settings.index')">Configuración</x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">Perfil Personal</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Cerrar Sesión</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
