<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">📝 MODIFICAR PRÉSTAMO</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl p-8 border border-gray-100">
                <div class="mb-8 border-b border-gray-100 pb-6">
                    <h3 class="text-sm font-black text-indigo-900 uppercase tracking-tighter">Libro: {{ $loan->book->title }}</h3>
                    <p class="text-[10px] text-gray-400 font-mono mt-1">ISBN: {{ $loan->book->isbn }}</p>
                </div>

                <form method="POST" action="{{ route('loans.update', $loan) }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Lector -->
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Lector / Usuario</label>
                            <select name="reader_id" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                @foreach($readers as $reader)
                                    <option value="{{ $reader->id }}" {{ old('reader_id', $loan->reader_id) == $reader->id ? 'selected' : '' }}>
                                        {{ $reader->name }} {{ $reader->id_card ? "($reader->id_card)" : "" }}
                                    </option>
                                @endforeach
                            </select>
                            @error('reader_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Estado -->
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Estado del Préstamo</label>
                            <select name="status" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                <option value="active" {{ old('status', $loan->status) == 'active' ? 'selected' : '' }}>Activo / En préstamo</option>
                                <option value="returned" {{ old('status', $loan->status) == 'returned' ? 'selected' : '' }}>Devuelto / En estante</option>
                                <option value="overdue" {{ old('status', $loan->status) == 'overdue' ? 'selected' : '' }}>Atrasado / Pendiente</option>
                            </select>
                            @error('status') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Fecha Salida -->
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Fecha de Salida</label>
                            <input type="date" name="loan_date" value="{{ old('loan_date', $loan->loan_date->format('Y-m-d')) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                            @error('loan_date') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Fecha Límite -->
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Fecha Límite de Entrega</label>
                            <input type="date" name="due_date" value="{{ old('due_date', $loan->due_date->format('Y-m-d')) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                            @error('due_date') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Notas -->
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Notas Adicionales</label>
                        <textarea name="notes" rows="3" class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition" placeholder="Observaciones sobre el estado del libro, devoluciones parciales, etc.">{{ old('notes', $loan->notes) }}</textarea>
                        @error('notes') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-100 mt-10">
                        <a href="{{ route('loans.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-xs tracking-widest transition">
                            ← Volver al listado
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-12 rounded-xl shadow-2xl shadow-indigo-100 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            💾 Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- INTEGRACIÓN DE TOM SELECT PARA BÚSQUEDA FLUIDA -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <style>
        .ts-control {
            border-radius: 0.75rem !important;
            padding: 0.75rem 1rem !important;
            border-color: #e5e7eb !important;
            font-weight: 600 !important;
            color: #374151 !important;
        }
        .ts-dropdown {
            border-radius: 1rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
            border: 1px solid #f3f4f6 !important;
            margin-top: 5px !important;
        }
        .ts-dropdown .active {
            background-color: #4f46e5 !important;
            color: white !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new TomSelect('select[name="reader_id"]', {
                create: false,
                sortField: { field: "text", direction: "asc" },
                placeholder: "Busca por nombre o RUT/DNI...",
                maxOptions: 50
            });
        });
    </script>
</x-app-layout>
