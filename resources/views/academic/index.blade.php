<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">📚 APOYO ACADÉMICO DIGITAL</h2>
            @if(Auth::user()->isLibrarian() || Auth::user()->isSuperAdmin())
                <a href="{{ route('academic.manage') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2.5 px-6 rounded-xl shadow-lg shadow-indigo-100 uppercase text-[10px] tracking-widest transition transform hover:scale-105">
                    ⚙️ Gestionar Recursos
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-10 text-center">
                <h3 class="text-2xl font-black text-gray-900 uppercase tracking-tighter">Explorador de Documentación</h3>
                <p class="text-gray-500 mt-2 font-medium">Selecciona una asignatura para acceder a los textos digitales y material de apoyo en Drive.</p>
            </div>

            @if($areas->isEmpty())
                <div class="bg-white p-12 rounded-3xl shadow-xl text-center border border-dashed border-gray-200">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    </div>
                    <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No hay recursos configurados aún.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($areas as $area)
                        <a href="{{ route('academic.show', $area) }}" class="group relative bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 flex flex-col items-center text-center transform hover:-translate-y-2 overflow-hidden">
                            <!-- Fondo decorativo sutil -->
                            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                            
                            <div class="w-20 h-20 bg-indigo-600 rounded-2xl flex items-center justify-center text-white mb-6 shadow-xl shadow-indigo-100 group-hover:bg-indigo-700 transition-colors z-10">
                                @if($area->icon)
                                    <span class="text-3xl">{{ $area->icon }}</span>
                                @else
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                                @endif
                            </div>

                            <h4 class="text-lg font-black text-gray-900 uppercase tracking-tight mb-2 z-10">{{ $area->name }}</h4>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mb-6 z-10">{{ $area->description ?: 'Documentación y Archivos Digitales' }}</p>
                            
                            <span class="mt-auto px-6 py-2 bg-gray-50 text-indigo-600 rounded-full text-[10px] font-black uppercase tracking-widest group-hover:bg-indigo-600 group-hover:text-white transition-all z-10">
                                Explorar archivos →
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
