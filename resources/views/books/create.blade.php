<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">➕ REGISTRAR NUEVO LIBRO</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl p-8 border border-gray-100">
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="bookForm">
                    @csrf

                    <!-- SECCIÓN 1: DATOS PRINCIPALES -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-gray-50 pb-4">
                            <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-lg shadow-indigo-100">1</span>
                            <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Información Principal</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Título del Libro</label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="Cien años de soledad" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition font-semibold">
                                @error('title') <span class="text-red-500 text-xs mt-1 block font-bold">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">N° Registro / Inventario</label>
                                <input type="text" name="registration_number" value="{{ old('registration_number') }}" required placeholder="REG-001" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition font-mono font-bold text-indigo-600">
                                @error('registration_number') <span class="text-red-500 text-xs mt-1 block font-bold">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="relative">
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">ISBN</label>
                                <div class="flex gap-2">
                                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}" placeholder="978..." class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                    <button type="button" id="searchIsbn" class="mt-2 bg-indigo-50 text-indigo-600 px-4 rounded-xl hover:bg-indigo-100 transition" title="Buscar datos por ISBN">
                                        🔍
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Tipo de Recurso</label>
                                <select name="type" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition font-bold text-gray-700">
                                    <option value="physical" {{ old('type') == 'physical' ? 'selected' : '' }}>📚 Solo Físico</option>
                                    <option value="digital" {{ old('type') == 'digital' ? 'selected' : '' }}>💻 Solo Digital (PDF)</option>
                                    <option value="both" {{ old('type') == 'both' ? 'selected' : '' }}>🔄 Ambos</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Categoría / Género</label>
                                <select name="category_id" id="category_select" class="mt-2 block w-full rounded-xl border-gray-200 py-3 transition text-sm">
                                    <option value="">-- Nueva Categoría --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="new_category" id="new_category" value="{{ old('new_category') }}" placeholder="Escriba el nombre de la nueva categoría aquí..." class="mt-2 block w-full rounded-xl border-indigo-500 bg-white py-3 text-sm font-bold shadow-sm focus:ring-indigo-500 border-2">
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: AUTORÍA -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-gray-50 pb-4">
                            <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-lg shadow-indigo-100">2</span>
                            <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Autoría y Responsabilidad</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="bg-gray-50/50 p-6 rounded-2xl border border-gray-100">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-3">Autor Principal</label>
                                <select name="author_id" id="author_select" class="block w-full rounded-xl border-gray-200 py-3 text-sm">
                                    <option value="">-- Nuevo Autor --</option>
                                    @foreach($authors as $author)
                                        <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="new_author" id="new_author" value="{{ old('new_author') }}" placeholder="Nombre y Apellidos del nuevo autor..." class="mt-3 block w-full rounded-xl border-indigo-500 bg-white py-3 text-sm font-bold shadow-sm focus:ring-indigo-500 border-2">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Menciones de Responsabilidad (Otros autores)</label>
                                <textarea name="additional_authors" rows="2" placeholder="Ej: Ilustrado por Juan Pérez; Traducido por María G." class="mt-2 block w-full rounded-xl border-gray-200 py-3 text-xs">{{ old('additional_authors') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: MATERIAS (SEARCHABLE) -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3 border-b border-gray-50 pb-4">
                            <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-lg shadow-indigo-100">3</span>
                            <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Materias y Etiquetas</h3>
                        </div>
                        
                        <div class="relative" id="tagSelector">
                            <div class="flex flex-wrap gap-2 p-3 border-2 border-gray-100 rounded-2xl bg-gray-50/30 focus-within:border-indigo-500 focus-within:bg-white transition-all min-h-[60px]">
                                <div id="selectedTags" class="flex flex-wrap gap-2"></div>
                                <input type="text" id="tagSearch" placeholder="Escriba para buscar o agregar materia..." class="flex-grow min-w-[200px] border-none bg-transparent focus:ring-0 p-0 text-sm font-bold text-gray-600">
                            </div>
                            <div id="tagDropdown" class="absolute z-50 w-full mt-2 bg-white border border-gray-100 shadow-2xl rounded-2xl max-h-64 overflow-y-auto hidden ring-1 ring-black ring-opacity-5">
                                @foreach($tags as $tag)
                                    <div class="tag-option px-5 py-3 hover:bg-indigo-50 cursor-pointer text-xs font-bold text-gray-700 transition flex items-center justify-between" data-id="{{ $tag->id }}" data-name="{{ $tag->name }}">
                                        <span>{{ $tag->name }}</span>
                                        <span class="text-[9px] text-indigo-300 opacity-0 group-hover:opacity-100">Seleccionar</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <input type="hidden" name="tags_json" id="tagsJson">
                    </div>

                    <!-- SECCIÓN 4: MULTIMEDIA (CON PREVIEW) -->
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-gray-50 pb-4">
                            <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-lg shadow-indigo-100">4</span>
                            <h3 class="font-black text-gray-800 uppercase tracking-widest text-sm">Multimedia y Archivos</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 flex flex-col items-center">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-4 w-full">Portada del Libro</label>
                                <div id="imagePreviewContainer" class="w-40 h-56 bg-white rounded-2xl border-4 border-dashed border-gray-200 flex items-center justify-center overflow-hidden mb-4 relative group">
                                    <img id="imagePreview" src="#" alt="Preview" class="w-full h-full object-cover hidden">
                                    <div id="previewPlaceholder" class="text-center p-4">
                                        <span class="text-3xl block mb-2">📸</span>
                                        <span class="text-[9px] font-black text-gray-400 uppercase">Sin Imagen</span>
                                    </div>
                                    <button type="button" id="removeImage" class="absolute top-2 right-2 bg-rose-500 text-white w-6 h-6 rounded-full hidden items-center justify-center text-xs shadow-lg">✕</button>
                                </div>
                                <input type="file" name="cover_image" id="cover_image" accept="image/*" class="text-[10px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white file:text-indigo-600 hover:file:bg-indigo-50 cursor-pointer">
                            </div>

                            <div class="space-y-6">
                                <div class="bg-indigo-50/50 p-6 rounded-3xl border border-indigo-100">
                                    <label class="block text-[10px] font-black text-indigo-400 uppercase mb-2">Archivo Digital (PDF)</label>
                                    <input type="file" name="digital_file" accept=".pdf" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white file:text-indigo-600">
                                    <div class="mt-4 flex items-center gap-3">
                                        <input type="checkbox" name="has_copyright" id="has_copyright" value="1" class="rounded border-indigo-300 text-indigo-600 w-5 h-5">
                                        <label for="has_copyright" class="text-[10px] font-bold text-indigo-700 cursor-pointer uppercase">🔒 Solo Lectura Online (Derechos Reservados)</label>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 uppercase">Ejemplares</label>
                                        <input type="number" name="copies_count" value="1" min="1" class="mt-1 block w-full rounded-xl border-gray-200 py-2 text-sm font-bold text-gray-700">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 uppercase">Dewey / Clasif.</label>
                                        <input type="text" name="dewey_code" id="dewey_code" placeholder="823.912" class="mt-1 block w-full rounded-xl border-gray-200 py-2 text-sm font-mono">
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
                                    <input type="text" name="publisher" id="publisher" placeholder="Alfaguara" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Año Pub.</label>
                                    <input type="text" name="published_at" id="published_at" placeholder="2024" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Edición</label>
                                    <input type="text" name="edition" id="edition" placeholder="1ª Edición" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Lugar de Publicación</label>
                                    <input type="text" name="publication_place" id="publication_place" placeholder="Madrid, España" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Idioma</label>
                                    <input type="text" name="language" value="Español" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase">Tipo de Colección</label>
                                    <input type="text" name="collection_type" placeholder="General" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase">Descripción Física</label>
                                <input type="text" name="physical_description" placeholder="350 p. : il. ; 22 cm" class="mt-1 block w-full rounded-lg border-gray-200 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase">Resumen / Sinopsis</label>
                                <textarea name="summary" id="summary" rows="4" class="mt-1 block w-full rounded-xl border-gray-200 py-2 text-xs"></textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase">Notas Internas</label>
                                <textarea name="notes" rows="2" class="mt-1 block w-full rounded-xl border-gray-200 py-2 text-xs"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-10 border-t border-gray-100">
                        <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-[10px] tracking-widest transition">← Volver al Catálogo</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-16 rounded-2xl shadow-2xl shadow-indigo-200 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            ✨ Guardar Libro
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
                
                if (showAuthor) newAuthor.focus();
                if (showCategory && !showAuthor) newCategory.focus();
            }

            authorSelect.onchange = toggleNewInputs;
            categorySelect.onchange = toggleNewInputs;
            toggleNewInputs(); // Ejecutar al cargar

            // --- ISBN AUTO-FILL (GOOGLE BOOKS API) ---
            const isbnInput = document.getElementById('isbn');
            const searchBtn = document.getElementById('searchIsbn');

            searchBtn.onclick = async () => {
                const isbn = isbnInput.value.replace(/-/g, '').trim();
                if (!isbn) return alert('Ingrese un ISBN primero');
                
                searchBtn.innerHTML = '⏳';
                try {
                    const response = await fetch(`https://www.googleapis.com/books/v1/volumes?q=isbn:${isbn}`);
                    const data = await response.json();
                    
                    if (data.totalItems > 0) {
                        const info = data.items[0].volumeInfo;
                        document.getElementById('title').value = info.title || '';
                        document.getElementById('publisher').value = info.publisher || '';
                        document.getElementById('published_at').value = info.publishedDate || '';
                        document.getElementById('summary').value = info.description || '';
                        document.getElementById('advancedSection').classList.remove('hidden');
                        alert('Datos cargados con éxito desde Google Books');
                    } else {
                        alert('No se encontraron datos para este ISBN');
                    }
                } catch (e) {
                    alert('Error al consultar la base de datos externa');
                } finally {
                    searchBtn.innerHTML = '🔍';
                }
            };

            // --- TAGS SEARCHABLE ---
            const tagSearch = document.getElementById('tagSearch');
            const tagDropdown = document.getElementById('tagDropdown');
            const selectedTagsContainer = document.getElementById('selectedTags');
            const tagOptions = document.querySelectorAll('.tag-option');
            const tagsJsonInput = document.getElementById('tagsJson');
            let selectedTags = [];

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
        });
    </script>
</x-app-layout>
