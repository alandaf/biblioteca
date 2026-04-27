<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-indigo-900 leading-tight uppercase tracking-widest">
            ⚡ PRÉSTAMO EXPRESS
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl p-8 border border-gray-100">
                
                <!-- FICHA DEL LIBRO SELECCIONADO -->
                <div class="flex items-center gap-6 p-6 bg-indigo-50/50 rounded-2xl border border-indigo-100 mb-8">
                    <div class="w-20 h-28 bg-white rounded-xl shadow-md overflow-hidden flex-shrink-0 flex items-center justify-center">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-3xl">📕</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-[9px] font-black bg-indigo-600 text-white px-2 py-0.5 rounded-full uppercase tracking-widest">Libro Identificado</span>
                        <h3 class="text-lg font-black text-gray-800 uppercase leading-tight mt-1">{{ $book->title }}</h3>
                        <p class="text-sm font-bold text-indigo-500 mt-1">Reg: {{ $book->registration_number }}</p>
                    </div>
                </div>

                <form action="{{ route('loans.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}">

                    <!-- BÚSQUEDA DEL LECTOR -->
                    <div class="space-y-2 relative" id="readerSearchContainer">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Identificar Lector (Nombre o Correo)</label>
                        <div class="relative">
                            <input type="text" id="readerSearch" placeholder="Escriba el nombre o mail institucional..." class="w-full rounded-xl border-gray-200 py-4 px-6 text-sm font-bold text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" autocomplete="off">
                            <div id="loading" class="absolute right-4 top-4 hidden">
                                <div class="animate-spin h-5 w-5 border-2 border-indigo-500 border-t-transparent rounded-full"></div>
                            </div>
                        </div>
                        
                        <!-- RESULTADOS DE BÚSQUEDA -->
                        <div id="readerResults" class="absolute z-50 w-full mt-2 bg-white border border-gray-100 shadow-2xl rounded-2xl max-h-64 overflow-y-auto hidden"></div>
                        
                        <!-- LECTOR SELECCIONADO -->
                        <div id="selectedReaderDisplay" class="hidden p-4 bg-emerald-50 border-2 border-emerald-500 rounded-2xl flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-emerald-500 text-white rounded-full flex items-center justify-center font-black">👤</div>
                                <div>
                                    <p id="selectedReaderName" class="text-xs font-black text-emerald-700 uppercase"></p>
                                    <p id="selectedReaderEmail" class="text-[10px] font-bold text-emerald-600"></p>
                                </div>
                            </div>
                            <button type="button" id="clearSelection" class="text-emerald-500 hover:text-emerald-700 font-black text-xs uppercase tracking-widest">Cambiar</button>
                        </div>
                        <input type="hidden" name="reader_id" id="readerIdInput" required>
                    </div>

                    <!-- FECHA DE DEVOLUCIÓN -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Fecha de Préstamo</label>
                            <input type="text" value="{{ now()->format('d/m/Y') }}" disabled class="mt-2 block w-full rounded-xl border-gray-100 bg-gray-50 text-gray-400 font-bold py-3 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Fecha Estimada de Devolución</label>
                            <input type="date" name="due_date" required value="{{ now()->addDays(7)->format('Y-m-d') }}" class="mt-2 block w-full rounded-xl border-gray-200 py-3 font-bold text-indigo-600 focus:ring-2 focus:ring-indigo-500 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Notas de entrega (opcional)</label>
                        <textarea name="notes" rows="2" class="mt-2 block w-full rounded-xl border-gray-200 py-3 text-sm" placeholder="Ej: Se entrega con forro plástico..."></textarea>
                    </div>

                    <div class="pt-6 border-t border-gray-100 flex justify-between items-center">
                        <a href="{{ route('books.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-[10px] tracking-widest transition">Cancelar</a>
                        <button type="submit" id="submitBtn" disabled class="bg-gray-300 text-white font-black py-4 px-12 rounded-2xl shadow-xl uppercase text-xs tracking-widest cursor-not-allowed transition-all">
                            ✅ Finalizar Préstamo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('readerSearch');
            const resultsContainer = document.getElementById('readerResults');
            const loading = document.getElementById('loading');
            const selectedDisplay = document.getElementById('selectedReaderDisplay');
            const idInput = document.getElementById('readerIdInput');
            const submitBtn = document.getElementById('submitBtn');
            const clearBtn = document.getElementById('clearSelection');

            let timeout = null;

            searchInput.oninput = () => {
                clearTimeout(timeout);
                const q = searchInput.value.trim();
                if (q.length < 3) {
                    resultsContainer.classList.add('hidden');
                    return;
                }

                timeout = setTimeout(() => {
                    loading.classList.remove('hidden');
                    fetch(`{{ route('readers.search') }}?q=${q}`)
                        .then(r => r.json())
                        .then(data => {
                            loading.classList.add('hidden');
                            resultsContainer.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(reader => {
                                    const div = document.createElement('div');
                                    div.className = 'p-4 hover:bg-indigo-50 cursor-pointer border-b border-gray-50 last:border-0 transition';
                                    div.innerHTML = `
                                        <p class="text-xs font-black text-gray-800 uppercase">${reader.name}</p>
                                        <p class="text-[10px] font-bold text-gray-400">${reader.email || 'Sin correo'}</p>
                                    `;
                                    div.onclick = () => selectReader(reader);
                                    resultsContainer.appendChild(div);
                                });
                                resultsContainer.classList.remove('hidden');
                            } else {
                                resultsContainer.innerHTML = '<p class="p-4 text-xs text-gray-400 font-bold italic">No se encontraron lectores</p>';
                                resultsContainer.classList.remove('hidden');
                            }
                        });
                }, 300);
            };

            function selectReader(reader) {
                searchInput.classList.add('hidden');
                resultsContainer.classList.add('hidden');
                selectedDisplay.classList.remove('hidden');
                
                document.getElementById('selectedReaderName').innerText = reader.name;
                document.getElementById('selectedReaderEmail').innerText = reader.email || 'Sin correo';
                idInput.value = reader.id;
                
                submitBtn.disabled = false;
                submitBtn.classList.replace('bg-gray-300', 'bg-emerald-600');
                submitBtn.classList.replace('cursor-not-allowed', 'hover:bg-emerald-700');
            }

            clearBtn.onclick = () => {
                searchInput.classList.remove('hidden');
                selectedDisplay.classList.add('hidden');
                idInput.value = '';
                searchInput.value = '';
                searchInput.focus();
                
                submitBtn.disabled = true;
                submitBtn.classList.replace('bg-emerald-600', 'bg-gray-300');
                submitBtn.classList.replace('hover:bg-emerald-700', 'cursor-not-allowed');
            };

            // Cerrar resultados al hacer clic fuera
            document.onclick = (e) => {
                if (!document.getElementById('readerSearchContainer').contains(e.target)) {
                    resultsContainer.classList.add('hidden');
                }
            };
        });
    </script>
</x-app-layout>
