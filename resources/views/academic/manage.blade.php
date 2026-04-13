<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">⚙️ GESTIONAR APOYO ACADÉMICO DIGITAL</h2>
            <a href="{{ route('academic.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2.5 px-6 rounded-xl shadow-lg shadow-indigo-100 uppercase text-[10px] tracking-widest transition transform hover:scale-105">
                + Nueva Área
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 font-bold rounded-r-xl shadow-sm">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 uppercase tracking-widest text-[10px] font-black text-gray-400">
                            <tr>
                                <th class="px-6 py-5 text-left">Icono</th>
                                <th class="px-6 py-5 text-left">Área / Asignatura</th>
                                <th class="px-6 py-5 text-left">Google Drive ID</th>
                                <th class="px-6 py-5 text-center">Orden</th>
                                <th class="px-6 py-5 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($areas as $area)
                                <tr class="hover:bg-gray-50/50 transition duration-150">
                                    <td class="px-6 py-4">
                                        <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center text-xl shadow-sm">
                                            {{ $area->icon ?: '📂' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-black text-gray-900 uppercase tracking-tight">{{ $area->name }}</div>
                                        <div class="text-[10px] text-gray-400 font-medium uppercase truncate max-w-xs">{{ $area->description ?: 'Sin descripción' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <code class="text-[10px] bg-indigo-50 text-indigo-700 px-2 py-1 rounded font-mono">{{ $area->drive_id }}</code>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="text-xs font-bold text-gray-400">{{ $area->order }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-1">
                                            <a href="{{ route('academic.show', $area) }}" target="_blank" class="p-2 text-gray-400 hover:text-indigo-600 transition" title="Ver como alumno">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            <a href="{{ route('academic.edit', $area) }}" class="p-2 text-indigo-400 hover:text-indigo-600 transition" title="Editar">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <form action="{{ route('academic.destroy', $area) }}" method="POST" onsubmit="return confirm('¿Eliminar este recurso educativo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-300 hover:text-rose-500 transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8 p-8 bg-indigo-600 rounded-3xl shadow-xl shadow-indigo-100 text-white flex items-center gap-8 border border-white/10">
                <div class="bg-white/20 p-5 rounded-2xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black uppercase tracking-widest">Guía para el Administrador</h3>
                    <p class="text-indigo-100 text-xs mt-1 leading-relaxed">Para añadir una carpeta, entra a Drive, haz clic derecho en la carpeta, selecciona "Compartir" y asegúrate de que esté configurada como **"Cualquier persona con el enlace puede ver"**. Luego copia el código largo de la URL y pégalo aquí.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
