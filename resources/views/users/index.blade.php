<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">
                {{ __('Gestión de Personal') }}
            </h2>
            <div class="flex gap-3">
                <a href="{{ route('users.import-form') }}" class="bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 font-black py-2.5 px-6 rounded-xl shadow-sm uppercase text-[10px] tracking-widest transition transform hover:scale-105">
                    🚀 Carga Masiva (Excel)
                </a>
                <a href="{{ route('users.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2.5 px-6 rounded-xl shadow-lg shadow-indigo-100 uppercase text-[10px] tracking-widest transition transform hover:scale-105">
                    + Registrar Personal
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 font-bold rounded-r-xl shadow-sm">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 font-bold rounded-r-xl shadow-sm">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-3xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table id="users-table" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 uppercase tracking-widest text-[10px] font-black text-gray-400">
                            <tr>
                                <th class="px-6 py-5 text-left">Persona / Email</th>
                                <th class="px-6 py-5 text-left">Cargo / Puesto</th>
                                <th class="px-6 py-5 text-center">Rango de Acceso</th>
                                <th class="px-6 py-5 text-center">Identidad</th>
                                <th class="px-6 py-5 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($users as $user)
                                <tr class="hover:bg-indigo-50/10 transition-colors duration-150">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-black text-gray-900 uppercase tracking-tight">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-400 font-medium">{{ $user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-[10px] font-bold text-gray-500 uppercase tracking-tighter">{{ $user->position ?: '---' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($user->isSuperAdmin())
                                            <span class="px-3 py-1 text-[9px] uppercase font-black bg-rose-50 text-rose-700 border border-rose-100 rounded-lg tracking-widest shadow-sm">Súper Usuario</span>
                                        @elseif($user->isLibrarian())
                                            <span class="px-3 py-1 text-[9px] uppercase font-black bg-indigo-600 text-white rounded-lg shadow-md shadow-indigo-100 tracking-widest">Encargado</span>
                                        @else
                                            <span class="px-3 py-1 text-[9px] uppercase font-black bg-gray-100 text-gray-400 rounded-lg tracking-widest">Lector</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($user->google_id)
                                            <div class="inline-flex items-center gap-2 bg-blue-50 px-2 py-1 rounded-lg border border-blue-100">
                                                <svg width="14" height="14" viewBox="0 0 24 24" class="flex-shrink-0">
                                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                                    <path fill="#34A853" d="M12 23c3.11 0 5.71-1.03 7.61-2.77l-3.57-2.77c-.99.66-2.23 1.06-4.04 1.06-3.11 0-5.74-2.1-6.68-4.93H1.72v2.85C3.62 20.31 7.55 23 12 23z"/>
                                                    <path fill="#FBBC05" d="M5.32 13.59c-.24-.74-.38-1.53-.38-2.34s.14-1.6.38-2.34V6.06H1.72C.62 8.25 0 10.05 0 12s.62 3.75 1.72 5.94l3.6-2.35z"/>
                                                    <path fill="#EA4335" d="M12 4.75c1.69 0 3.21.58 4.41 1.71l3.3-3.3C17.71 1.13 15.11 0 12 0 7.55 0 3.62 2.69 1.72 6.06l3.6 2.85c.94-2.83 3.57-4.93 6.68-4.93z"/>
                                                </svg>
                                                <span class="text-[9px] font-black text-blue-600 tracking-widest">Google</span>
                                            </div>
                                        @else
                                            <span class="text-[9px] font-black text-gray-300 uppercase">Local</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-1">
                                            <a href="{{ route('users.edit', $user) }}" class="p-2 text-indigo-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition" title="Editar">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>

                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Eliminar a esta persona del sistema de forma definitiva?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-2 text-rose-300 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8 p-6 bg-indigo-50/50 rounded-3xl border border-indigo-100 flex items-center gap-5">
                <div class="bg-white p-4 rounded-2xl shadow-sm text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
                <div>
                    <h3 class="font-black text-indigo-900 uppercase text-xs tracking-widest">Protocolo de Super Usuario</h3>
                    <p class="text-xs text-indigo-700 mt-1">Como **Super Usuario**, tienes la autoridad para asignar el rango de **Encargado** a otros miembros del personal. El Encargado podrá gestionar la biblioteca pero no podrá acceder a esta sección de Gestión de Personal.</p>
                </div>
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
            $('#users-table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
                },
                "paging": false,
                "responsive": true,
                "dom": '<"flex flex-wrap justify-between items-center p-4"f>rt<"flex flex-wrap justify-between items-center p-4"i>',
                "columnDefs": [
                    { "orderable": false, "targets": [4] } // No ordenar acciones
                ]
            });
        });
    </script>
    @endpush
</x-app-layout>
