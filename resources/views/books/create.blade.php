<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">➕ RESGISTRAR NUEVO LIBRO</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl p-8 border border-gray-100">
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                                <input type="file" name="digital_file" class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition border border-dashed border-indigo-200 p-2 rounded-xl">
                                @error('digital_file') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="flex items-center gap-3 bg-indigo-50/50 p-4 rounded-xl border border-indigo-100">
                                <input type="checkbox" name="has_copyright" id="has_copyright" value="1" {{ old('has_copyright') ? 'checked' : '' }} class="rounded border-indigo-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5">
                                <label for="has_copyright" class="text-xs font-bold text-indigo-700 cursor-pointer">
                                    🔒 Este libro tiene Derechos de Autor (Solo Lectura Online)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Autor</label>
                            <select name="author_id" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                <option value="">Seleccione un autor...</option>
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>
                                        {{ $author->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('author_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Género Literario</label>
                            <select name="category_id" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                <option value="">Seleccione una categoría...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Fecha / Año de Publicación</label>
                            <input type="text" name="published_at" value="{{ old('published_at') }}" placeholder="Ej: 2024 o Mayo 2023" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Sinopsis / Descripción</label>
                        <textarea name="description" rows="3" placeholder="Cuéntanos brevemente de qué trata este libro..." class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50 mt-10">
                        <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-xs tracking-widest transition">
                            ← Cancelar y Volver
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-12 rounded-xl shadow-2xl shadow-indigo-100 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            ✨ Guardar en el Catálogo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
