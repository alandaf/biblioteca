<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">🚀 CARGA INTELIGENTE DE DATOS</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl p-8 border border-gray-100">
                <div class="mb-10 flex justify-between items-start flex-wrap gap-4">
                    <div class="flex-1 min-w-[280px]">
                        <h3 class="text-lg font-black text-indigo-900 uppercase tracking-tighter">Instrucciones de Importación</h3>
                        <p class="mt-2 text-gray-600 text-sm leading-relaxed">
                            Sube tus archivos de **Excel (.xlsx)** o **.csv** directamente. El sistema procesará automáticamente los autores, categorías, registros y préstamos.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <a href="{{ route('import.sample', ['type' => 'books']) }}" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-black py-2.5 px-6 rounded-xl text-[10px] uppercase tracking-widest transition flex items-center gap-2 border border-indigo-100 shadow-sm">
                            📥 Plantilla Libros (.xlsx)
                        </a>
                        <a href="{{ route('import.sample', ['type' => 'loans']) }}" class="bg-blue-50 hover:bg-blue-100 text-blue-700 font-black py-2.5 px-6 rounded-xl text-[10px] uppercase tracking-widest transition flex items-center gap-2 border border-blue-100 shadow-sm">
                            📥 Plantilla Préstamos (.csv)
                        </a>
                    </div>
                </div>

                <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-4">¿Qué deseas importar?</label>
                            <select name="import_type" class="w-full border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 font-bold text-gray-700">
                                <option value="books">📚 Catálogo Base de Libros</option>
                                <option value="loans">📑 Registro Histórico de Préstamos</option>
                            </select>
                        </div>
                    </div>

                    <div class="relative group">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Selecciona tu archivo Excel</label>
                        <div class="flex items-center justify-center w-full">
                            <label for="import_file" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-2xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-300 transition duration-300">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-10 h-10 mb-3 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <p class="mb-2 text-sm text-gray-700 font-bold">Haz clic para subir o arrastra el archivo</p>
                                    <p class="text-xs text-gray-500 uppercase tracking-tighter">Archivos .xlsx o .csv</p>
                                </div>
                                <input id="import_file" name="import_file" type="file" class="hidden" required />
                            </label>
                        </div>
                        @error('import_file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end pt-8 border-t border-gray-50 mt-10">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-12 rounded-xl shadow-2xl shadow-indigo-100 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            🚀 Iniciar Proceso de Carga
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-8 bg-blue-50 p-6 rounded-2xl border border-blue-100">
                <h4 class="text-sm font-bold text-blue-900 uppercase mb-2 italic">⚠️ Nota Importante para el Administrador</h4>
                <p class="text-xs text-blue-700 leading-relaxed">
                    Al importar el **Catálogo Base**, el sistema usará el <strong>Número de Registro</strong> como identificador único. 
                    Al importar **Préstamos**, se crearán automáticamente los perfiles de los lectores si no existen en la base de datos actual.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
