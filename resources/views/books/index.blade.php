<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">📚 CATÁLOGO DE LIBROS</h2>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('books.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-black py-2.5 px-6 rounded-xl shadow-lg shadow-green-100 uppercase text-[10px] tracking-widest transition transform hover:scale-105">
                    + Registrar Libro
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-[1600px] mx-auto sm:px-4 lg:px-6">
            
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 shadow-sm rounded-r-xl">
                    <p class="text-xs font-bold uppercase tracking-wider">{{ session('success') }}</p>
                </div>
            @endif

            <!-- BARRA DE BÚSQUEDA Y FILTRO COMPACTA -->
            <div class="mb-6 bg-white p-3 rounded-xl shadow-lg border border-gray-100">
                <form action="{{ route('books.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                    <!-- Buscador -->
                    <div class="relative flex-grow min-w-[300px]">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-indigo-500 font-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Título, autor o ISBN..." class="block w-full pl-9 pr-4 py-2 bg-gray-50 border-gray-100 rounded-lg focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-300 text-xs font-semibold">
                    </div>

                    <!-- Filtro por Materia -->
                    <div class="w-full md:w-60">
                        <select name="tag_id" onchange="this.form.submit()" class="block w-full py-2 bg-gray-50 border-gray-100 rounded-lg focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-300 text-[10px] font-black text-indigo-900 uppercase tracking-tight">
                            <option value="">FILTRAR POR MATERIA</option>
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" {{ request('tag_id') == $tag->id ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-1.5 ml-auto">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black px-4 py-2 rounded-lg shadow-md uppercase text-[9px] tracking-widest transition">
                            Buscar
                        </button>

                        @if(request('search') || request('tag_id'))
                            <a href="{{ route('books.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-500 font-bold px-3 py-2 flex items-center rounded-lg transition uppercase text-[9px]" title="Limpiar">
                                ✕
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- FORMULARIO DE ACCIONES EN MASA -->
            <form action="{{ route('books.bulk-labels') }}" method="POST" target="_blank" id="bulkForm">
                @csrf
                <div class="mb-4 flex justify-between items-center bg-indigo-900 p-4 rounded-2xl shadow-lg hidden" id="bulkActions">
                    <div class="flex items-center gap-3">
                        <span class="bg-indigo-500 text-white w-8 h-8 rounded-full flex items-center justify-center font-black text-xs" id="selectedCount">0</span>
                        <p class="text-white text-[10px] font-black uppercase tracking-widest">Libros seleccionados para etiquetar</p>
                    </div>
                    <button type="submit" class="bg-white text-indigo-900 px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-50 transition shadow-xl">
                        🖨️ Generar Etiquetas en Masa
                    </button>
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100">
                    <div class="overflow-x-auto overflow-y-hidden">
                        <table class="w-full divide-y divide-gray-200 text-left table-fixed">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="w-10 px-4 py-3 text-center">
                                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    </th>
                                    <th class="w-20 px-4 py-3 text-[10px] font-black text-indigo-900 uppercase tracking-wider">REG.</th>
                                    <th class="w-72 px-4 py-3 text-[10px] font-black text-indigo-900 uppercase tracking-wider">TÍTULO / ISBN</th>
                                    <th class="w-48 px-4 py-3 text-[10px] font-black text-indigo-900 uppercase tracking-wider">AUTOR</th>
                                    <th class="w-56 px-4 py-3 text-[10px] font-black text-indigo-900 uppercase tracking-wider">MATERIAS</th>
                                    <th class="w-32 px-4 py-3 text-[10px] font-black text-indigo-900 uppercase tracking-wider">COLECCIÓN</th>
                                    <th class="w-32 px-4 py-3 text-[10px] font-black text-indigo-900 uppercase tracking-wider">FORMATO</th>
                                    <th class="w-32 px-4 py-3 text-[10px] font-black text-indigo-900 uppercase tracking-wider">EDITOR / AÑO</th>
                                    <th class="w-24 px-4 py-3 text-center text-[10px] font-black text-indigo-900 uppercase tracking-wider">CLASIF.</th>
                                    <th class="w-28 px-4 py-3 text-center text-[10px] font-black text-indigo-900 uppercase tracking-wider">ESTADO</th>
                                    @if(Auth::user()->isAdmin())
                                        <th class="w-24 px-4 py-3 text-right text-[10px] font-black text-indigo-900 uppercase tracking-wider">ACCIONES</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($books as $book)
                                    <tr class="hover:bg-indigo-50/20 transition duration-150">
                                        <td class="px-4 py-3 text-center">
                                            <input type="checkbox" name="book_ids[]" value="{{ $book->id }}" class="book-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="text-[10px] font-black text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded border border-indigo-100 inline-block">
                                                {{ $book->registration_number }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-col">
                                                <div class="text-[11px] font-black text-gray-900 uppercase tracking-tight leading-tight break-words">{{ $book->title }}</div>
                                                <div class="text-[8px] font-mono text-gray-400 mt-0.5 tracking-tighter">ISBN: {{ $book->isbn ?: 'N/A' }}</div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-[10px] font-bold text-gray-700 tracking-tight leading-tight break-words">{{ $book->author->name }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap gap-1">
                                                @forelse($book->tags as $tag)
                                                    <span class="px-1.5 py-0.5 bg-gray-50 text-gray-500 rounded text-[7px] font-black uppercase tracking-tighter border border-gray-100 whitespace-nowrap">
                                                        {{ $tag->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-[9px] text-gray-300 italic">---</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-[9px] font-bold text-gray-500 uppercase tracking-widest leading-tight whitespace-normal">{{ $book->collection_type ?: 'General' }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="flex flex-col gap-1">
                                                @if($book->type == 'digital' || $book->type == 'both')
                                                    <a href="{{ route('books.read', $book) }}" class="inline-flex items-center justify-center gap-1 px-2 py-1 bg-indigo-600 text-white rounded text-[8px] font-black uppercase tracking-widest hover:bg-indigo-700 transition" title="Leer">
                                                        Leer Digital
                                                    </a>
                                                @endif
                                                <span class="text-[8px] font-black text-gray-400 uppercase tracking-tighter">
                                                    {{ $book->type == 'physical' ? 'Físico' : ($book->type == 'digital' ? 'Digital' : 'Mixto') }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-[9px] font-bold text-gray-700 uppercase tracking-tighter leading-tight break-words">{{ $book->publisher ?: '---' }}</div>
                                            <div class="text-[9px] font-semibold text-gray-400">{{ $book->published_at ?: '---' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="text-[9px] font-black bg-amber-50 text-amber-700 px-1.5 py-0.5 rounded border border-amber-100 inline-block font-mono">
                                                {{ $book->dewey_code ?: '---' }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @php
                                                $statusColors = [
                                                    'available' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                                    'borrowed' => 'bg-amber-50 text-amber-600 border-amber-100',
                                                    'lost' => 'bg-rose-50 text-rose-600 border-rose-100'
                                                ];
                                                $statusNames = ['available' => 'En estante', 'borrowed' => 'Prestado', 'lost' => 'Extraviado'];
                                            @endphp
                                            <span class="px-2 py-0.5 rounded-full text-[7px] font-black uppercase tracking-widest border {{ $statusColors[$book->status] }}">
                                                {{ $statusNames[$book->status] }}
                                            </span>
                                        </td>
                                        @if(Auth::user()->isAdmin())
                                        <td class="px-4 py-3 text-right">
                                            <div class="flex justify-end gap-1">
                                                @if($book->status == 'available')
                                                    <a href="{{ route('loans.quick', $book) }}" class="p-1 text-emerald-500 hover:text-emerald-600 transition" title="Préstamo Express">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                                    </a>
                                                @endif
                                                <a href="{{ route('books.label', $book) }}" target="_blank" class="p-1 text-amber-500 hover:text-amber-600 transition" title="Generar Etiqueta QR">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                                </a>
                                                <a href="{{ route('books.edit', $book) }}" class="p-1 text-indigo-400 hover:text-indigo-600 transition" title="Editar">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </a>
                                                <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('¿Eliminar?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="p-1 text-rose-300 hover:text-rose-500 transition">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="px-4 py-20 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                </div>
                                                <p class="text-gray-400 font-bold text-xs">No se encontraron libros.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($books->hasPages())
                        <div class="px-4 py-3 bg-gray-50 border-t border-gray-100">
                            {{ $books->links() }}
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.book-checkbox');
            const bulkActions = document.getElementById('bulkActions');
            const selectedCount = document.getElementById('selectedCount');

            const updateBulkActions = () => {
                const checked = document.querySelectorAll('.book-checkbox:checked');
                selectedCount.innerText = checked.length;
                
                if (checked.length > 0) {
                    bulkActions.classList.remove('hidden');
                    bulkActions.classList.add('flex');
                } else {
                    bulkActions.classList.add('hidden');
                    bulkActions.classList.remove('flex');
                }
            };

            selectAll.onchange = () => {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                updateBulkActions();
            };

            checkboxes.forEach(cb => {
                cb.onchange = updateBulkActions;
            });
        });
    </script>
    @endpush
</x-app-layout>
