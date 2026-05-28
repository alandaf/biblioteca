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

            <!-- FORMULARIO DE ACCIONES EN MASA (Ahora fuera de la tabla para evitar anidamiento) -->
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
            </form>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                        <table id="books-table" class="min-w-full divide-y divide-gray-200 text-left">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-2 py-4 text-center" style="width: 30px;">
                                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                    </th>
                                    <th class="px-2 py-4 text-[9px] font-black text-indigo-400 uppercase tracking-widest">REG.</th>
                                    <th class="px-2 py-4 text-[9px] font-black text-indigo-400 uppercase tracking-widest">TÍTULO / ISBN</th>
                                    <th class="px-2 py-4 text-[9px] font-black text-indigo-400 uppercase tracking-widest">AUTOR</th>
                                    <th class="px-2 py-4 text-[9px] font-black text-indigo-400 uppercase tracking-widest">MATERIAS</th>
                                    <th class="px-2 py-4 text-[9px] font-black text-indigo-400 uppercase tracking-widest">COLECCIÓN</th>
                                    <th class="px-2 py-4 text-[9px] font-black text-indigo-400 uppercase tracking-widest">FORMATO</th>
                                    <th class="px-2 py-4 text-[9px] font-black text-indigo-400 uppercase tracking-widest">EDITOR / AÑO</th>
                                    <th class="px-2 py-4 text-center text-[9px] font-black text-indigo-400 uppercase tracking-widest">CLASIF.</th>
                                    <th class="px-2 py-4 text-center text-[9px] font-black text-indigo-400 uppercase tracking-widest">ESTADO</th>
                                    <th class="px-2 py-4 text-right text-[9px] font-black text-indigo-400 uppercase tracking-widest">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse($books as $book)
                                    <tr class="hover:bg-indigo-50/20 transition duration-150">
                                        <td class="px-4 py-3 text-center">
                                            <input type="checkbox" name="book_ids[]" value="{{ $book->id }}" form="bulkForm" class="book-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                        </td>
                                        <td class="px-2 py-4 text-center">
                                            <div class="inline-flex items-center justify-center px-2 py-1 bg-blue-50 text-blue-600 rounded text-[9px] font-bold border border-blue-100 font-mono">
                                                {{ $book->registration_number }}
                                            </div>
                                        </td>
                                        <td class="px-2 py-4">
                                            <div class="flex flex-col max-w-[200px]">
                                                <div class="text-[10px] font-bold text-gray-800 uppercase leading-tight">{{ $book->title }}</div>
                                                <div class="text-[8px] text-gray-400 mt-0.5">ISBN: {{ $book->isbn ?: 'N/A' }}</div>
                                            </div>
                                        </td>
                                        <td class="px-2 py-4">
                                            <div class="text-[9px] text-gray-600 font-medium whitespace-nowrap">{{ $book->author->name }}</div>
                                        </td>
                                        <td class="px-2 py-4">
                                            <div class="flex flex-wrap gap-1 max-w-[120px]">
                                                @forelse($book->tags as $tag)
                                                    <span class="px-1 py-0.5 bg-gray-50 text-gray-400 rounded text-[7px] font-bold uppercase border border-gray-100">
                                                        {{ $tag->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-[8px] text-gray-300">---</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="px-2 py-4">
                                            <div class="text-[9px] text-gray-500 uppercase font-medium">{{ $book->collection_type ?: 'GENERAL' }}</div>
                                        </td>
                                        <td class="px-2 py-4">
                                            <div class="flex flex-col gap-1">
                                                @if($book->type == 'digital' || $book->type == 'both')
                                                    <a href="{{ route('books.read', $book) }}" class="inline-flex items-center justify-center px-2 py-1 bg-indigo-600 text-white rounded text-[8px] font-black uppercase hover:bg-indigo-700 transition shadow-sm">
                                                        LEER DIGITAL
                                                    </a>
                                                @endif
                                                <span class="text-[7px] font-bold text-gray-400 uppercase text-center">
                                                    {{ $book->type == 'physical' ? 'FÍSICO' : ($book->type == 'digital' ? 'DIGITAL' : 'MIXTO') }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-2 py-4">
                                            <div class="text-[9px] text-gray-700 uppercase leading-tight">{{ $book->publisher ?: '---' }}</div>
                                            <div class="text-[9px] text-gray-400">{{ $book->published_at ?: '---' }}</div>
                                        </td>
                                        <td class="px-2 py-4 text-center">
                                            <div class="inline-block px-2 py-1 bg-amber-50 text-amber-700 rounded text-[9px] font-bold border border-amber-100 font-mono">
                                                {{ $book->dewey_code ?: '---' }}
                                            </div>
                                        </td>
                                        <td class="px-2 py-4 text-center">
                                            @php
                                                $statusColors = [
                                                    'available' => 'bg-emerald-50 text-emerald-500 border-emerald-100',
                                                    'borrowed' => 'bg-amber-50 text-amber-500 border-amber-100',
                                                    'lost' => 'bg-rose-50 text-rose-500 border-rose-100'
                                                ];
                                                $statusNames = ['available' => 'EN ESTANTE', 'borrowed' => 'PRESTADO', 'lost' => 'EXTRAVIADO'];
                                            @endphp
                                            <span class="px-2 py-1 rounded-md text-[8px] font-black border {{ $statusColors[$book->status] }}">
                                                {{ $statusNames[$book->status] }}
                                            </span>
                                        </td>
                                        <td class="px-2 py-4 text-right">
                                            <div class="flex justify-end items-center gap-2">
                                                @if($book->status == 'available' && $book->type != 'digital')
                                                    <a href="{{ route('loans.quick', $book) }}" class="text-emerald-400 hover:text-emerald-600 transition" title="Préstamo Express">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                                    </a>
                                                @endif
                                                <a href="{{ route('books.label', $book) }}" target="_blank" class="text-amber-400 hover:text-amber-600 transition" title="Etiqueta Individual">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                                </a>
                                                <a href="{{ route('books.edit', $book) }}" class="text-blue-400 hover:text-blue-600 transition" title="Editar">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </a>
                                                <button type="button" onclick="deleteBook('{{ route('books.destroy', $book) }}')" class="text-rose-400 hover:text-rose-600 transition" title="Eliminar">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </div>
                                        </td>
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

                    {{-- Pagination removed for DataTables --}}
                </div>
            </div>
            
            <!-- Formulario oculto para eliminación -->
            <form id="delete-form" action="" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>


    @push('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <style>
        /* Estilos Premium para DataTables */
        .dataTables_wrapper .dataTables_filter { 
            margin-bottom: 1.5rem;
            float: left !important;
            text-align: left !important;
        }
        .dataTables_wrapper .dataTables_filter label {
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #4f46e5;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #f3f4f6;
            border-radius: 12px;
            padding: 8px 16px;
            outline: none;
            transition: all 0.3s;
            font-size: 12px;
            font-weight: 600;
            width: 300px;
            background-color: #f9fafb;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #4f46e5;
            background-color: white;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.1);
        }
        table.dataTable thead th {
            border-bottom: 2px solid #f3f4f6 !important;
            background-color: #f9fafb;
            padding: 12px 15px !important;
            vertical-align: middle;
        }
        /* Personalización de la barra de desplazamiento */
        .dataTables_scrollBody::-webkit-scrollbar {
            height: 8px;
        }
        .dataTables_scrollBody::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .dataTables_scrollBody::-webkit-scrollbar-thumb {
            background: #c7d2fe;
            border-radius: 10px;
        }
        .dataTables_scrollBody::-webkit-scrollbar-thumb:hover {
            background: #818cf8;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #4f46e5 !important;
            color: white !important;
            border: none !important;
            border-radius: 0.5rem !important;
            font-size: 0.75rem;
        }
        .dataTables_info { 
            font-size: 10px; 
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #9ca3af; 
            padding-top: 1.5rem !important;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Inicializar DataTable
            const table = $('#books-table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
                },
                "paging": false,
                "responsive": false, 
                "scrollX": true, 
                "autoWidth": false,
                "dom": '<"flex flex-wrap justify-between items-center p-4"f>rt<"flex flex-wrap justify-between items-center p-4"i>',
                "columnDefs": [
                    { "orderable": false, "targets": [0, 10] } 
                ]
            });

            // Lógica de Selección en Masa (Etiquetas) compatible con DataTables
            const bulkActions = $('#bulkActions');
            const selectedCount = $('#selectedCount');

            const updateBulkActions = () => {
                const checked = $('.book-checkbox:checked').length;
                selectedCount.text(checked);
                
                if (checked > 0) {
                    bulkActions.removeClass('hidden').addClass('flex');
                } else {
                    bulkActions.addClass('hidden').removeClass('flex');
                }
            };

            // Event Delegation para checkboxes (necesario por la paginación de DataTable)
            $('#books-table').on('change', '.book-checkbox', function() {
                updateBulkActions();
            });

            $('#selectAll').on('change', function() {
                const isChecked = $(this).is(':checked');
                // Seleccionar solo los visibles en la página actual o todos? 
                // Usualmente todos los de la página actual es lo esperado.
                table.rows({ page: 'current' }).nodes().to$().find('.book-checkbox').prop('checked', isChecked);
                updateBulkActions();
            });

            // Re-chequear al cambiar de página
            table.on('draw', function() {
                updateBulkActions();
            });

            // Función para manejar eliminación sin anidar formularios
            window.deleteBook = function(url) {
                if (confirm('¿Estás seguro de que deseas eliminar este libro del catálogo?')) {
                    const form = $('#delete-form');
                    form.attr('action', url);
                    form.submit();
                }
            };
        });
    </script>
    @endpush
</x-app-layout>
