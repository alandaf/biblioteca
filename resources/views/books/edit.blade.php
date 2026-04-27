<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">📝 EDITAR LIBRO</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl p-8 border border-gray-100">
                <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="bookForm">
                    @csrf
                    @method('PUT')

                    <!-- SECCIÓN 1: DATOS PRINCIPALES -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-gray-50 pb-4">
                            <span class="bg-orange-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-lg shadow-orange-100">1</span>
                            <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Información Principal</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Título del Libro</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 transition font-semibold">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">N° Registro / Inventario</label>
                                <input type="text" name="registration_number" value="{{ old('registration_number', $book->registration_number) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 transition font-mono font-bold text-orange-600">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">ISBN</label>
                                <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 transition">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Tipo de Recurso</label>
                                <select name="type" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 transition font-bold text-gray-700">
                                    <option value="physical" {{ old('type', $book->type) == 'physical' ? 'selected' : '' }}>📚 Solo Físico</option>
                                    <option value="digital" {{ old('type', $book->type) == 'digital' ? 'selected' : '' }}>💻 Solo Digital (PDF)</option>
                                    <option value="both" {{ old('type', $book->type) == 'both' ? 'selected' : '' }}>🔄 Ambos</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Categoría / Género</label>
                                <select name="category_id" id="category_select" class="mt-2 block w-full rounded-xl border-gray-200 py-3 transition text-sm">
                                    <option value="">-- Nueva Categoría --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="new_category" id="new_category" value="{{ old('new_category') }}" placeholder="Escriba el nombre de la nueva categoría aquí..." class="mt-2 block w-full rounded-xl border-indigo-500 bg-white py-3 text-sm font-bold shadow-sm focus:ring-indigo-500 border-2">
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: AUTORÍA -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-gray-50 pb-4">
                            <span class="bg-orange-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-lg shadow-orange-100">2</span>
                            <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Autoría y Responsabilidad</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="bg-gray-50/50 p-6 rounded-2xl border border-gray-100">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3">Autor Principal</label>
                                <select name="author_id" id="author_select" class="block w-full rounded-xl border-gray-200 py-3 text-sm">
                                    <option value="">-- Nuevo Autor --</option>
                                    @foreach($authors as $author)
                                        <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="new_author" id="new_author" value="{{ old('new_author') }}" placeholder="Nombre y Apellidos del nuevo autor..." class="mt-3 block w-full rounded-xl border-indigo-500 bg-white py-3 text-sm font-bold shadow-sm focus:ring-indigo-500 border-2">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Otros Autores / Menciones</label>
                                <textarea name="additional_authors" rows="2" class="mt-2 block w-full rounded-xl border-gray-200 py-3 text-xs">{{ old('additional_authors', $book->additional_authors) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: MATERIAS (SEARCHABLE) -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 border-b border-gray-50 pb-4">
                            <span class="bg-orange-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-lg shadow-orange-100">3</span>
                            <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Materias y Etiquetas</h3>
                        </div>
                        
                        <div class="relative" id="tagSelector">
                            <div class="flex flex-wrap gap-2 p-3 border-2 border-gray-100 rounded-2xl bg-gray-50/30 focus-within:border-orange-500 focus-within:bg-white transition-all min-h-[60px]">
                                <div id="selectedTags" class="flex flex-wrap gap-2"></div>
                                <input type="text" id="tagSearch" placeholder="Buscar materia..." class="flex-grow min-w-[200px] border-none bg-transparent focus:ring-0 p-0 text-sm font-bold text-gray-600">
                            </div>
                            <div id="tagDropdown" class="absolute z-50 w-full mt-2 bg-white border border-gray-100 shadow-2xl rounded-2xl max-h-64 overflow-y-auto hidden">
                                @foreach($tags as $tag)
                                    <div class="tag-option px-5 py-3 hover:bg-orange-50 cursor-pointer text-xs font-bold text-gray-700 transition" data-id="{{ $tag->id }}" data-name="{{ $tag->name }}">
                                        {{ $tag->name }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <input type="hidden" name="tags_json" id="tagsJson">
                    </div>

                    <!-- SECCIÓN 4: MULTIMEDIA (CON PREVIEW) -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-gray-50 pb-4">
                            <span class="bg-orange-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-lg shadow-orange-100">4</span>
                            <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Multimedia y Archivos</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 flex flex-col items-center">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-4 w-full text-center">Portada del Libro</label>
                                <div id="imagePreviewContainer" class="w-40 h-56 bg-white rounded-2xl border-4 border-white shadow-xl flex items-center justify-center overflow-hidden mb-4 relative group">
                                    <img id="imagePreview" src="{{ $book->cover_image ? route('books.cover', $book) : '#' }}" alt="Preview" class="w-full h-full object-cover {{ $book->cover_image ? '' : 'hidden' }}">
                                    <div id="previewPlaceholder" class="text-center p-4 {{ $book->cover_image ? 'hidden' : '' }}">
                                        <span class="text-3xl block mb-2">📸</span>
                                        <span class="text-[9px] font-black text-gray-400 uppercase">Sin Imagen</span>
                                    </div>
                                    <button type="button" id="removeImage" class="absolute top-2 right-2 bg-rose-500 text-white w-6 h-6 rounded-full {{ $book->cover_image ? 'flex' : 'hidden' }} items-center justify-center text-xs shadow-lg">✕</button>
                                </div>
                                <input type="file" name="cover_image" id="cover_image" accept="image/*" class="text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white file:text-orange-600 hover:file:bg-orange-50 cursor-pointer">
                            </div>

                            <div class="space-y-6">
                                <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100">
                                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-2">Estado del Libro</label>
                                    <select name="status" required class="w-full rounded-xl border-gray-200 py-3 text-sm font-bold text-gray-700">
                                        <option value="available" {{ old('status', $book->status) == 'available' ? 'selected' : '' }}>✅ Disponible</option>
                                        <option value="borrowed" {{ old('status', $book->status) == 'borrowed' ? 'selected' : '' }}>📖 Prestado</option>
                                        <option value="lost" {{ old('status', $book->status) == 'lost' ? 'selected' : '' }}>❌ Perdido</option>
                                    </select>
                                </div>
                                <div class="bg-indigo-50/50 p-6 rounded-3xl border border-indigo-100">
                                    <label class="block text-[10px] font-black text-indigo-400 uppercase mb-2">Recurso Digital (PDF)</label>
                                    <input type="file" name="digital_file" accept=".pdf" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white file:text-indigo-600">
                                    <div class="mt-4 flex items-center gap-3">
                                        <input type="checkbox" name="has_copyright" id="has_copyright" value="1" {{ old('has_copyright', $book->has_copyright) ? 'checked' : '' }} class="rounded border-indigo-300 text-indigo-600 w-5 h-5">
                                        <label for="has_copyright" class="text-[10px] font-bold text-indigo-700 cursor-pointer uppercase">🔒 Solo Lectura Online</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 5: AVANZADO (COLAPSABLE) -->
                    <div class="bg-gray-50/30 rounded-3xl border border-gray-100 overflow-hidden">
                        <button type="button" onclick="document.getElementById('advancedSection').classList.toggle('hidden'); this.querySelector('.arrow').classList.toggle('rotate-180')" class="w-full px-6 py-4 flex justify-between items-center hover:bg-gray-50 transition">
                            <div class="flex items-center gap-3">
                                <span class="bg-gray-400 text-white w-6 h-6 rounded-md flex items-center justify-center font-black text-[10px]">5</span>
                                <h3 class="font-black text-gray-500 uppercase tracking-widest text-[10px]">Información Bibliográfica Avanzada</h3>
                            </div>
                            <span class="arrow transition-transform duration-300">▼</span>
                        </button>
                        
                        <div id="advancedSection" class="px-8 py-6 space-y-6 hidden border-t border-gray-100 bg-white">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Editorial</label>
                                    <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Año Pub.</label>
                                    <input type="text" name="published_at" value="{{ old('published_at', $book->published_at) }}" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Edición</label>
                                    <input type="text" name="edition" value="{{ old('edition', $book->edition) }}" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Lugar Pub.</label>
                                    <input type="text" name="publication_place" value="{{ old('publication_place', $book->publication_place) }}" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Idioma</label>
                                    <input type="text" name="language" value="{{ old('language', $book->language) }}" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Tipo de Colección</label>
                                    <input type="text" name="collection_type" value="{{ old('collection_type', $book->collection_type) }}" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Descripción Física</label>
                                    <input type="text" name="physical_description" value="{{ old('physical_description', $book->physical_description) }}" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Ejemplares / Dewey</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="number" name="copies_count" value="{{ old('copies_count', $book->copies_count) }}" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                        <input type="text" name="dewey_code" value="{{ old('dewey_code', $book->dewey_code) }}" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase">Resumen / Sinopsis</label>
                                <textarea name="summary" rows="4" class="mt-1 block w-full rounded-xl border-gray-200 py-2 text-xs">{{ old('summary', $book->summary) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase">Notas Internas</label>
                                <textarea name="notes" rows="2" class="mt-1 block w-full rounded-xl border-gray-200 py-2 text-xs">{{ old('notes', $book->notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-10 border-t border-gray-100">
                        <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-[10px] tracking-widest transition">← Volver</a>
                        <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-black py-4 px-16 rounded-2xl shadow-2xl shadow-orange-200 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            💾 Actualizar Libro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- PREVIEW DE IMAGEN ---
            const coverInput = document.getElementById('cover_image');
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('previewPlaceholder');
            const removeBtn = document.getElementById('removeImage');

            coverInput.onchange = evt => {
                const [file] = coverInput.files;
                if (file) {
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    removeBtn.classList.remove('hidden');
                }
            }

            removeBtn.onclick = () => {
                coverInput.value = "";
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
                removeBtn.classList.add('hidden');
            }

            // --- AUTOR / CATEGORIA TOGGLE ---
            const authorSelect = document.getElementById('author_select');
            const newAuthor = document.getElementById('new_author');
            const categorySelect = document.getElementById('category_select');
            const newCategory = document.getElementById('new_category');

            function toggleNewInputs() {
                const showAuthor = authorSelect.value === "";
                const showCategory = categorySelect.value === "";
                
                newAuthor.style.display = showAuthor ? 'block' : 'none';
                newCategory.style.display = showCategory ? 'block' : 'none';
            }
            authorSelect.onchange = toggleNewInputs;
            categorySelect.onchange = toggleNewInputs;
            toggleNewInputs();

            // --- TAGS SEARCHABLE ---
            const tagSearch = document.getElementById('tagSearch');
            const tagDropdown = document.getElementById('tagDropdown');
            const selectedTagsContainer = document.getElementById('selectedTags');
            const tagOptions = document.querySelectorAll('.tag-option');
            const tagsJsonInput = document.getElementById('tagsJson');
            let selectedTags = @json($book->tags->map(fn($t) => ['id' => $t->id, 'name' => $t->name]));

            tagSearch.onfocus = () => tagDropdown.classList.remove('hidden');
            document.onclick = e => { if (!document.getElementById('tagSelector').contains(e.target)) tagDropdown.classList.add('hidden'); };

            tagSearch.oninput = () => {
                const q = tagSearch.value.toLowerCase();
                tagOptions.forEach(opt => opt.classList.toggle('hidden', !opt.dataset.name.toLowerCase().includes(q)));
                tagDropdown.classList.remove('hidden');
            };

            tagOptions.forEach(opt => {
                opt.onclick = () => {
                    addTag(opt.dataset.id, opt.dataset.name);
                    tagSearch.value = "";
                    tagDropdown.classList.add('hidden');
                };
            });

            tagSearch.onkeydown = e => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const name = tagSearch.value.trim();
                    if (name) {
                        const existing = Array.from(tagOptions).find(o => o.dataset.name.toLowerCase() === name.toLowerCase());
                        existing ? addTag(existing.dataset.id, existing.dataset.name) : addTag("NEW:" + name, name);
                        tagSearch.value = "";
                        tagDropdown.classList.add('hidden');
                    }
                }
            };

            function addTag(id, name) {
                if (selectedTags.find(t => String(t.id) === String(id))) return;
                selectedTags.push({id, name});
                renderTags();
            }

            window.removeTag_Global = id => {
                selectedTags = selectedTags.filter(t => String(t.id) !== String(id));
                renderTags();
            };

            function renderTags() {
                selectedTagsContainer.innerHTML = selectedTags.map(t => `
                    <div class="flex items-center gap-1.5 px-3 py-1 bg-indigo-600 text-white rounded-full text-[9px] font-black uppercase tracking-widest shadow-md">
                        <span>${t.name}</span>
                        <button type="button" onclick="removeTag_Global('${t.id}')">✕</button>
                    </div>
                `).join('');
                tagsJsonInput.value = JSON.stringify(selectedTags);
            }
            renderTags();
        });
    </script>
</x-app-layout>
