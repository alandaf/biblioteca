<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">📝 EDITAR DATOS DEL LECTOR</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl p-8 border border-gray-100">
                <form action="{{ route('readers.update', $reader) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PATCH')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Nombre Completo</label>
                            <input type="text" name="name" value="{{ old('name', $reader->name) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Documento ID / Carnet / RUT</label>
                            <input type="text" name="id_card" value="{{ old('id_card', $reader->id_card) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                            @error('id_card') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Correo Electrónico (Opcional)</label>
                            <input type="email" name="email" value="{{ old('email', $reader->email) }}" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Teléfono de Contacto</label>
                            <input type="text" name="phone" value="{{ old('phone', $reader->phone) }}" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Dirección / Institución</label>
                        <textarea name="address" rows="3" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">{{ old('address', $reader->address) }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50 mt-10">
                        <a href="{{ route('readers.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-xs tracking-widest transition">
                            ← Cancelar y Volver
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-12 rounded-xl shadow-2xl shadow-indigo-100 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            🔄 Actualizar Lector
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
