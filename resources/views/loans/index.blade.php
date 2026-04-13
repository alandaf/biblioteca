<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">📖 CONTROL DE PRÉSTAMOS</h2>
            <a href="{{ route('loans.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-2 px-6 rounded-lg shadow-lg text-xs tracking-widest transition duration-300">
                + NUEVO PRÉSTAMO
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-100">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Libro</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Lector</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Fechas</th>
                            <th class="px-6 py-4 text-center text-xs font-black text-gray-400 uppercase tracking-widest">Estado</th>
                            <th class="px-6 py-4 text-right text-xs font-black text-gray-400 uppercase tracking-widest">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100 font-medium whitespace-nowrap">
                        @foreach($loans as $loan)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900">{{ $loan->book->title }}</div>
                                <div class="text-[10px] text-gray-400 font-mono tracking-tighter">ISBN: {{ $loan->book->isbn }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-bold text-gray-700">{{ $loan->reader->name }}</div>
                                <div class="text-xs text-indigo-400">{{ $loan->reader->id_card }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-[10px] uppercase font-black text-gray-400">Salida: {{ $loan->loan_date->format('d/m/Y') }}</div>
                                <div class="text-[10px] uppercase font-black text-orange-600">Límite: {{ $loan->due_date->format('d/m/Y') }}</div>
                                @if($loan->return_date)
                                    <div class="text-[10px] uppercase font-black text-green-600">Devuelto: {{ $loan->return_date->format('d/m/Y') }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($loan->status == 'active')
                                    <span class="px-3 py-1 text-[10px] font-black rounded-full bg-blue-50 text-blue-600 border border-blue-100 uppercase tracking-widest">Activo</span>
                                @elseif($loan->status == 'returned')
                                    <span class="px-3 py-1 text-[10px] font-black rounded-full bg-green-50 text-green-600 border border-green-100 uppercase tracking-widest">En Estante</span>
                                @else
                                    <span class="px-3 py-1 text-[10px] font-black rounded-full bg-red-50 text-red-600 border border-red-100 uppercase tracking-widest">Atrasado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right flex justify-end gap-2">
                                <a href="{{ route('loans.edit', $loan) }}" class="p-2 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded transition" title="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                @if($loan->status == 'active')
                                    <form action="{{ route('loans.return', $loan) }}" method="POST" onsubmit="return confirm('¿Confirmar devolución del libro?')">
                                        @csrf
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-black py-2 px-4 rounded text-[10px] uppercase tracking-widest transition">
                                            📦 Devolver
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('loans.destroy', $loan) }}" method="POST" onsubmit="return confirm('¿Eliminar registro?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-gray-300 hover:text-red-500 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $loans->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
