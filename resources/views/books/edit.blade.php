<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">📝 EDITAR LIBRO</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl p-8 border border-gray-100">
                <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Título del Libro</label>
                            <input type="text" name="title" value="{{ old('title', $book->title) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">ISBN / Código</label>
                            <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-gray-50/50 p-6 rounded-2xl border border-gray-100">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Recurso Digital (PDF)</label>
                            <input type="file" name="digital_file" class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition border border-dashed border-indigo-200 p-2 rounded-xl">
                            <p class="text-[9px] text-gray-400 mt-1 uppercase">Subir nuevo para reemplazar</p>
                        </div>
                        <div class="flex flex-col justify-center gap-3">
                            <div class="flex items-center gap-3 bg-white p-4 rounded-xl border border-indigo-100 shadow-sm">
                                <input type="checkbox" name="has_copyright" id="has_copyright" value="1" {{ old('has_copyright', $book->has_copyright) ? 'checked' : '' }} class="rounded border-indigo-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5">
                                <label for="has_copyright" class="text-xs font-bold text-indigo-700 cursor-pointer">
                                    🔒 Solo Lectura Online (Copyright)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 border-b border-gray-50 pb-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Imagen de Portada</label>
                            <input type="file" name="cover_image" class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 transition">
                            @error('cover_image') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        @if($book->cover_image)
                            <div class="flex flex-col items-center justify-center p-4 bg-gray-50 rounded-2xl border border-gray-100">
                                <span class="text-[10px] font-black text-gray-400 uppercase mb-2">Portada Actual</span>
                                <img src="{{ asset('storage/' . $book->cover_image) }}" class="h-40 rounded-lg shadow-lg object-cover border-4 border-white" alt="Portada">
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Autor</label>
                            <select name="author_id" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Género / Categoría</label>
                            <select name="category_id" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Estado</label>
                            <select name="status" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                <option value="available" {{ old('status', $book->status) == 'available' ? 'selected' : '' }}>Disponible</option>
                                <option value="borrowed" {{ old('status', $book->status) == 'borrowed' ? 'selected' : '' }}>Prestado</option>
                                <option value="lost" {{ old('status', $book->status) == 'lost' ? 'selected' : '' }}>Perdido</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Fecha / Año de Publicación</label>
                            <input type="text" name="published_at" value="{{ old('published_at', $book->published_at) }}" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Sinopsis / Descripción</label>
                        <textarea name="description" rows="3" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50 mt-10">
                        <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-xs tracking-widest transition">← Volver</a>
                        <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-black py-4 px-12 rounded-xl shadow-2xl shadow-orange-100 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            💾 Actualizar Libro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
