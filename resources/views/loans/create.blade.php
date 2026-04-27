<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase tracking-widest">📚 REGISTRAR NUEVO PRÉSTAMO</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm uppercase text-xs font-black tracking-widest">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl p-8 border border-gray-100">
                <form action="{{ route('loans.store') }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Libro Disponible</label>
                            <select name="book_id" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                <option value="">Selecciona un libro...</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}">
                                        {{ $book->registration_number }} | {{ $book->title }} {{ $book->isbn ? "($book->isbn)" : "" }}
                                    </option>
                                @endforeach
                            </select>
                            @error('book_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Lector / Alumno</label>
                            <select name="reader_id" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                                <option value="">¿A quién se lo prestamos?</option>
                                @foreach($readers as $reader)
                                    <option value="{{ $reader->id }}">{{ $reader->name }} {{ $reader->id_card ? "($reader->id_card)" : "" }}</option>
                                @endforeach
                            </select>
                            @error('reader_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Fecha Límite de Devolución</label>
                            <input type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}" required class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                            <p class="mt-2 text-[10px] text-gray-400 font-bold uppercase tracking-tighter">📅 Plazo sugerido: 7 días</p>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest">Notas Adicionales</label>
                            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Ej: Condición del ejemplar..." class="mt-2 block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-3 transition">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-gray-50 mt-10">
                        <a href="{{ route('loans.index') }}" class="text-gray-400 hover:text-gray-600 font-bold uppercase text-xs tracking-widest transition">
                            ← Cancelar y Volver
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 px-12 rounded-xl shadow-2xl shadow-indigo-100 uppercase text-xs tracking-widest transform hover:-translate-y-1 transition duration-300">
                            📦 Confirmar Préstamo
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
            new TomSelect('select[name="book_id"]', {
                create: false,
                sortField: { field: "text", direction: "asc" },
                placeholder: "Busca por título o ISBN...",
                maxOptions: 50
            });

            new TomSelect('select[name="reader_id"]', {
                create: false,
                sortField: { field: "text", direction: "asc" },
                placeholder: "Busca por nombre o RUT/DNI...",
                maxOptions: 50
            });
        });
    </script>
</x-app-layout>
