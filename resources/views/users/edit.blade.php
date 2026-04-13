<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">✏️ EDITAR PERFIL DE PERSONAL</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl p-8 border border-gray-100">
                <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Nombre Completo</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Correo Electrónico</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Nueva Contraseña</label>
                            <input type="password" name="password" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition" placeholder="Dejar en blanco para no cambiar">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Cargo / Puesto Actual</label>
                            <input type="text" name="position" value="{{ old('position', $user->position) }}" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                    </div>

                    <div class="bg-indigo-50/50 p-6 rounded-2xl border border-indigo-100">
                        <label class="block text-xs font-black text-indigo-900 uppercase tracking-widest mb-4">Jerarquía de Acceso</label>
                        <div class="grid grid-cols-1 gap-4">
                            <label class="flex items-center p-4 bg-white rounded-xl border border-gray-100 cursor-pointer hover:border-indigo-300 transition">
                                <input type="radio" name="role" value="user" {{ $user->role == 'user' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500 w-5 h-5">
                                <div class="ml-4">
                                    <span class="block text-xs font-black text-gray-900 uppercase">Lector / Alumno</span>
                                    <span class="block text-[10px] text-gray-500">Solo acceso a la colección digital y búsqueda.</span>
                                </div>
                            </label>

                            <label class="flex items-center p-4 bg-white rounded-xl border border-gray-100 cursor-pointer hover:border-indigo-300 transition">
                                <input type="radio" name="role" value="librarian" {{ in_array($user->role, ['librarian', 'admin']) ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500 w-5 h-5">
                                <div class="ml-4">
                                    <span class="block text-xs font-black text-indigo-600 uppercase">Encargado de Biblioteca</span>
                                    <span class="block text-[10px] text-gray-500">Gestión de stock, préstamos y escritorio.</span>
                                </div>
                            </label>

                            <label class="flex items-center p-4 bg-white rounded-xl border border-gray-100 cursor-pointer hover:border-indigo-300 transition">
                                <input type="radio" name="role" value="superadmin" {{ $user->role == 'superadmin' ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500 w-5 h-5">
                                <div class="ml-4">
                                    <span class="block text-xs font-black text-rose-600 uppercase">Super Usuario</span>
                                    <span class="block text-[10px] text-gray-500">Control total y gestión de personal.</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50 mt-10">
                        <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-xs tracking-widest transition">← Cancelar</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-12 rounded-xl shadow-2xl shadow-indigo-100 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            💾 Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
