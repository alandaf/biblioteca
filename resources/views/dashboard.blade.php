<x-app-layout>
    <div class="py-8 bg-[#f8fafc] min-h-screen font-sans">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- 1. BUSCADOR GLOBAL (ESTILO LOCAL) -->
            <div class="relative group max-w-4xl mx-auto">
                <div class="relative flex items-center bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="pl-6 text-indigo-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <form action="{{ route('books.index') }}" method="GET" class="w-full flex items-center">
                        <input type="text" name="search" id="globalSearchInput" placeholder="Buscar libros, autores o códigos por ISBN..." class="w-full py-5 px-4 text-sm font-bold text-gray-600 border-none focus:ring-0 placeholder-gray-300">
                    </form>
                    <div class="pr-4">
                        <button type="button" id="startScanner" class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 2. KPIs (ESTILO LOCAL) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $kpis = [
                        ['label' => 'Catálogo', 'value' => $totalBooks, 'icon' => '📚', 'color' => 'indigo', 'link' => route('books.index')],
                        ['label' => 'Vigentes', 'value' => $activeLoansCount, 'icon' => '📖', 'color' => 'emerald', 'link' => route('loans.index')],
                        ['label' => 'Vencidos', 'value' => $overdueLoansCount, 'icon' => '⚠️', 'color' => 'rose', 'link' => route('loans.index')],
                        ['label' => 'Lectores', 'value' => $totalReaders, 'icon' => '👥', 'color' => 'amber', 'link' => route('readers.index')],
                    ];
                @endphp

                @foreach($kpis as $kpi)
                <a href="{{ $kpi['link'] }}" class="relative group">
                    <div class="relative bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-xl transition-all duration-300">
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">{{ $kpi['label'] }}</p>
                            <h4 class="text-3xl font-black text-gray-800 tracking-tighter">{{ number_format($kpi['value']) }}</h4>
                        </div>
                        <div class="w-12 h-12 bg-{{ $kpi['color'] }}-50 rounded-2xl flex items-center justify-center text-xl">
                            {{ $kpi['icon'] }}
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- 3. TENDENCIAS (ESTILO LOCAL) -->
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="font-black text-gray-400 text-[10px] uppercase tracking-widest">Tendencias en la Colección</h3>
                    <a href="{{ route('books.index') }}" class="text-[9px] font-black text-indigo-500 uppercase tracking-widest hover:underline">Ver todo el catálogo →</a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-8">
                    @foreach($popularBooks as $pBook)
                        <a href="{{ route('books.edit', $pBook) }}" class="relative group block">
                            <div class="aspect-[2/3] bg-gray-100 rounded-2xl overflow-hidden shadow-md group-hover:shadow-xl transition duration-500">
                                @if($pBook->cover_image)
                                    <img src="{{ route('books.cover', $pBook->id) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-3xl bg-gray-50 text-gray-200">📕</div>
                                @endif
                            </div>
                            <h6 class="mt-4 text-[10px] font-black text-gray-800 uppercase leading-tight line-clamp-2">{{ $pBook->title }}</h6>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- 4. SALUD DEL INVENTARIO (ESTILO LOCAL) -->
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
                <h3 class="font-black text-gray-400 text-[10px] uppercase tracking-widest mb-8">Estado del Inventario</h3>
                <div class="flex items-center gap-4 mb-4">
                    <div class="text-4xl font-black text-emerald-600 tracking-tighter">{{ round(($inventoryStats['available'] / (array_sum($inventoryStats) ?: 1)) * 100) }}%</div>
                    <div class="text-4xl font-black text-indigo-600 tracking-tighter">{{ round(($inventoryStats['borrowed'] / (array_sum($inventoryStats) ?: 1)) * 100) }}%</div>
                </div>
                <p class="text-[9px] font-black text-gray-400 uppercase">Disponibles vs En Uso</p>
                <div class="w-full h-2 bg-gray-50 rounded-full mt-6 overflow-hidden">
                    <div class="bg-emerald-500 h-full inline-block" style="width: {{ ($inventoryStats['available'] / (array_sum($inventoryStats) ?: 1)) * 100 }}%"></div>
                    <div class="bg-indigo-500 h-full inline-block" style="width: {{ ($inventoryStats['borrowed'] / (array_sum($inventoryStats) ?: 1)) * 100 }}%"></div>
                </div>
                <div class="mt-4 flex justify-between text-[9px] font-black uppercase text-gray-300">
                    <span>Seguridad: Optimizada</span>
                    <span class="text-gray-500">{{ array_sum($inventoryStats) }} Unidades</span>
                </div>
            </div>

            <!-- 5. MATERIAS (ESTILO LOCAL) -->
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
                <h3 class="font-black text-gray-400 text-[10px] uppercase tracking-widest mb-8">Materias más Consultadas</h3>
                <div class="space-y-4">
                    @foreach($popularCategories as $cat)
                        <div class="flex justify-between items-center">
                            <span class="text-[11px] font-black text-gray-700 uppercase tracking-tight">{{ $cat->name }}</span>
                            <span class="text-[10px] font-black text-gray-400">{{ $cat->loans_count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 6. ACCIONES (ESTILO LOCAL) -->
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('loans.index') }}" class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex flex-col items-center">
                    <span class="text-xl mb-2">📋</span>
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Préstamos</span>
                </a>
                <a href="{{ route('readers.index') }}" class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm flex flex-col items-center">
                    <span class="text-xl mb-2">👥</span>
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Usuarios</span>
                </a>
            </div>

        </div>
    </div>

    <!-- MODAL DE ESCÁNER QR -->
    <div id="scannerModal" class="fixed inset-0 bg-gray-950/90 backdrop-blur-lg z-[999] hidden items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-[2.5rem] overflow-hidden shadow-2xl">
            <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
                <h3 class="text-white font-black text-[10px] uppercase tracking-widest">Escáner Activo</h3>
                <button id="closeScanner" class="text-white font-black text-[10px] uppercase hover:bg-white/10 px-3 py-1 rounded-full">Cerrar</button>
            </div>
            <div class="p-6">
                <div id="reader" class="w-full aspect-square rounded-2xl overflow-hidden bg-gray-900 shadow-inner"></div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startBtn = document.getElementById('startScanner');
            const modal = document.getElementById('scannerModal');
            const closeBtn = document.getElementById('closeScanner');
            let html5QrCode = null;

            const forceClose = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (html5QrCode) html5QrCode.stop().catch(() => {});
            };

            closeBtn.addEventListener('click', forceClose);
            modal.addEventListener('click', (e) => { if (e.target === modal) forceClose(); });

            startBtn.addEventListener('click', function() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                if (!html5QrCode) html5QrCode = new Html5Qrcode("reader");
                html5QrCode.start({ facingMode: "environment" }, { fps: 20, qrbox: 250 }, (decodedText) => {
                    forceClose();
                    window.location.href = `{{ route('books.index') }}?search=${decodedText}`;
                }).catch(() => {});
            });
        });
    </script>
</x-app-layout>
