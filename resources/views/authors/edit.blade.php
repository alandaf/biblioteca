<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">EDITAR AUTOR</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form action="{{ route('authors.update', $author) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf @method('PUT')
                    
                    <div class="flex items-center gap-8 border-b border-gray-50 pb-8">
                        <div class="flex-1 space-y-6">
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Nombre Completo</label>
                                <input type="text" name="name" value="{{ old('name', $author->name) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                            </div>

                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Nacionalidad</label>
                                <input type="text" name="nationality" value="{{ old('nationality', $author->nationality) }}" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                            </div>
                        </div>

                        <div class="w-48 text-center space-y-4">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest text-center">Foto de Perfil</label>
                            <div class="relative group">
                                <div class="w-40 h-40 mx-auto rounded-full overflow-hidden border-4 border-indigo-50 bg-gray-50 shadow-inner flex items-center justify-center">
                                    @if($author->profile_image)
                                        <img src="{{ asset('storage/' . $author->profile_image) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-16 h-16 text-gray-200" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                    @endif
                                </div>
                                <input type="file" name="profile_image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <div class="mt-2 text-[10px] text-gray-400 font-bold uppercase tracking-widest group-hover:text-indigo-600 transition">Haga clic para cambiar</div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Biografía corta</label>
                        <textarea name="bio" rows="4" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">{{ old('bio', $author->bio) }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="{{ route('authors.index') }}" class="text-gray-500 hover:text-gray-700 text-sm font-bold uppercase tracking-widest">
                            ← Volver atrás
                        </a>
                        <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 px-10 rounded-lg shadow-xl uppercase tracking-widest transition duration-200">
                            Actualizar Datos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
