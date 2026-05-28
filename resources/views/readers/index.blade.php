<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">📋 LECTORES Y SOCIOS</h2>
            <a href="{{ route('readers.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2 px-6 rounded-lg shadow-lg text-xs tracking-widest transition duration-300">
                + NUEVO LECTOR
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-100">
                <table id="readers-table" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Nombre / ID</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Contacto</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Préstamos Activos</th>
                            <th class="px-6 py-4 text-right text-xs font-black text-gray-400 uppercase tracking-widest">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100 font-medium">
                        @foreach($readers as $reader)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900">{{ $reader->name }}</div>
                                <div class="text-xs text-indigo-500 font-mono">{{ $reader->id_card }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-xs text-gray-600">{{ $reader->email ?? 'Sin email' }}</div>
                                <div class="text-xs text-gray-400">{{ $reader->phone ?? 'Sin teléfono' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 text-xs font-black rounded-full bg-blue-50 text-blue-600">
                                    {{ $reader->loans()->where('status', 'active')->count() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('readers.edit', $reader) }}" class="inline-flex items-center px-3 py-1 bg-indigo-600 rounded text-white text-[10px] uppercase font-black tracking-widest hover:bg-indigo-700 transition">
                                        Editar
                                    </a>
                                    <form action="{{ route('readers.destroy', $reader) }}" method="POST" onsubmit="return confirm('¿Eliminar lector?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-1 bg-red-600 rounded text-white text-[10px] uppercase font-black tracking-widest hover:bg-red-700 transition">
                                            Borrar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- Pagination removed for DataTables --}}
                {{-- <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $readers->links() }}
                </div> --}}
            </div>
        </div>
    </div>

    @push('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    
    <style>
        /* Estilos Premium para DataTables */
        .dataTables_wrapper .dataTables_filter { margin-bottom: 1.5rem; float: left !important; text-align: left !important; }
        .dataTables_wrapper .dataTables_filter label {
            font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em; color: #4f46e5;
            display: flex; align-items: center; gap: 10px;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #f3f4f6; border-radius: 12px; padding: 8px 16px; outline: none; transition: all 0.3s;
            font-size: 12px; font-weight: 600; width: 300px; background-color: #f9fafb;
        }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: #4f46e5; background-color: white; box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.1); }
        table.dataTable thead th { border-bottom: 2px solid #f3f4f6 !important; background-color: #f9fafb; padding: 12px 15px !important; }
        .dataTables_info { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #9ca3af; padding-top: 1.5rem !important; }
    </style>

    <script>
        $(document).ready(function() {
            $('#readers-table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
                },
                "paging": false,
                "responsive": true,
                "dom": '<"flex flex-wrap justify-between items-center p-4"f>rt<"flex flex-wrap justify-between items-center p-4"i>',
                "columnDefs": [
                    { "orderable": false, "targets": [3] } // No ordenar acciones
                ]
            });
        });
    </script>
    @endpush
</x-app-layout>
