<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">🚀 CARGA MASIVA DE PERSONAL</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm rounded-r-xl">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl p-8 border border-gray-100">
                <div class="mb-10">
                    <div class="flex justify-between items-start flex-wrap gap-4">
                        <div class="flex-1 min-w-[280px]">
                            <h3 class="text-lg font-black text-indigo-900 uppercase tracking-tight">Instrucciones de la Planilla</h3>
                            <p class="mt-2 text-gray-600 text-sm leading-relaxed">
                                Sube una planilla de **Excel (.xlsx)** o un archivo **.csv**. El archivo debe comenzar a leerse desde la **fila 2** (la fila 1 se asume como cabecera). Las columnas deben tener el siguiente orden:
                            </p>
                        </div>
                        <a href="{{ route('users.import-sample') }}" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-black py-2.5 px-6 rounded-xl text-[10px] uppercase tracking-widest transition flex items-center gap-2 border border-indigo-100 shadow-sm">
                            📥 Descargar Plantilla (.csv)
                        </a>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-xl border border-gray-100 bg-gray-50/50 p-4">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
                            <thead class="bg-gray-100 font-black uppercase text-gray-500 tracking-wider">
                                <tr>
                                    <th class="px-4 py-2">Columna</th>
                                    <th class="px-4 py-2">Campo</th>
                                    <th class="px-4 py-2">Obligatorio</th>
                                    <th class="px-4 py-2">Descripción / Opciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-gray-600">
                                <tr>
                                    <td class="px-4 py-2 font-bold">A</td>
                                    <td class="px-4 py-2 text-indigo-700 font-bold">Nombre</td>
                                    <td class="px-4 py-2 font-bold text-red-500">SÍ</td>
                                    <td class="px-4 py-2">Nombre completo de la persona.</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2 font-bold">B</td>
                                    <td class="px-4 py-2 text-indigo-700 font-bold">Email</td>
                                    <td class="px-4 py-2 font-bold text-red-500">SÍ</td>
                                    <td class="px-4 py-2">Correo electrónico (debe ser único).</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2 font-bold">C</td>
                                    <td class="px-4 py-2 text-indigo-700 font-bold">Contraseña</td>
                                    <td class="px-4 py-2 text-gray-400">NO</td>
                                    <td class="px-4 py-2">Si se deja vacío, se asignará <strong>12345678</strong> por defecto.</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2 font-bold">D</td>
                                    <td class="px-4 py-2 text-indigo-700 font-bold">Rol</td>
                                    <td class="px-4 py-2 text-gray-400">NO</td>
                                    <td class="px-4 py-2">Valores permitidos: <strong>superadmin</strong>, <strong>librarian</strong> (o admin), <strong>user</strong>. Por defecto: <em>user</em>.</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2 font-bold">E</td>
                                    <td class="px-4 py-2 text-indigo-700 font-bold">Cargo</td>
                                    <td class="px-4 py-2 text-gray-400">NO</td>
                                    <td class="px-4 py-2">Puesto o cargo de la persona (opcional).</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <form action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <div class="relative group">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Selecciona tu archivo Excel</label>
                        <div class="flex items-center justify-center w-full">
                            <label for="import_file" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-3xl cursor-pointer bg-gray-50 hover:bg-indigo-50 hover:border-indigo-300 transition duration-300">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-10 h-10 mb-3 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    <p class="mb-2 text-sm text-gray-700 font-bold">Haz clic para subir o arrastra el archivo</p>
                                    <p class="text-xs text-gray-500 uppercase tracking-tighter">Archivos .xlsx, .csv o .txt</p>
                                </div>
                                <input id="import_file" name="import_file" type="file" class="hidden" required />
                            </label>
                        </div>
                        @error('import_file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50 mt-10">
                        <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-xs tracking-widest transition">← Volver al Personal</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-12 rounded-xl shadow-2xl shadow-indigo-100 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            🚀 Iniciar Carga de Personal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
