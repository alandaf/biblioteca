<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">➕ NUEVA ÁREA - APOYO ACADÉMICO DIGITAL</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl p-8 border border-gray-100">
                <form action="{{ route('academic.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Nombre del Área / Asignatura</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition" placeholder="Ej: Asignaturas Máquinas">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Google Drive Folder ID</label>
                            <input type="text" name="drive_id" value="{{ old('drive_id') }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition" placeholder="Copia el ID de la URL de Drive">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Descripción Breve</label>
                        <textarea name="description" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition" rows="2" placeholder="Ej: Material de estudio para la carrera de Tripulante de Máquinas.">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Icono (Emoji o Texto)</label>
                            <input type="text" name="icon" value="{{ old('icon') }}" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition" placeholder="Ej: ⚓ o ⚙️">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Orden de Visualización</label>
                            <input type="number" name="order" value="{{ old('order', 0) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50 mt-10">
                        <a href="{{ route('academic.manage') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-xs tracking-widest transition">← Cancelar</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-12 rounded-xl shadow-2xl shadow-indigo-100 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            ✅ Guardar Área
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
