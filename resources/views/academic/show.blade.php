<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('academic.index') }}" class="text-gray-400 hover:text-indigo-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">
                    📂 {{ $area->name }}
                </h2>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">Visor de Drive</span>
                <a href="https://drive.google.com/drive/folders/{{ $area->drive_id }}" target="_blank" class="bg-white border border-gray-200 text-gray-600 font-black py-2 px-4 rounded-xl text-[10px] uppercase tracking-widest hover:bg-gray-50 transition shadow-sm">
                    🌐 Abrir en Drive
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl border border-gray-100" style="height: 80vh;">
                @if($area->drive_id)
                    <iframe 
                        src="https://drive.google.com/embeddedfolderview?id={{ $area->drive_id }}#list" 
                        style="width:100%; height:100%; border:0;" 
                        frameborder="0" 
                        allowfullscreen>
                    </iframe>
                @else
                    <div class="flex flex-col items-center justify-center h-full p-12 text-center">
                        <div class="w-20 h-20 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h4 class="text-xl font-black text-gray-900 uppercase">Enlace no configurado</h4>
                        <p class="text-gray-500 mt-2 max-w-md mx-auto">Esta ruta académica aún no tiene un ID de Google Drive asociado. Por favor, solicita al administrador que lo configure.</p>
                        <a href="{{ route('academic.index') }}" class="mt-8 text-indigo-600 font-bold uppercase text-xs tracking-widest">← Volver al índice</a>
                    </div>
                @endif
            </div>
            
            <div class="mt-6 flex items-center justify-between text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                <span>{{ $area->description ?: 'Documentación de apoyo oficial' }}</span>
                <span>Prohibida la edición de archivos en raíz</span>
            </div>
        </div>
    </div>
</x-app-layout>
