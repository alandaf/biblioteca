<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="bg-indigo-600 p-2.5 rounded-2xl shadow-lg shadow-indigo-200">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div>
                    <h2 class="font-black text-2xl text-gray-900 leading-tight tracking-tight uppercase">Panel de Control</h2>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em]">Gestión Centralizada - Biblioteca IPPP</p>
                </div>
            </div>
            <div class="hidden md:flex items-center gap-2 px-6 py-2 bg-indigo-50 border border-indigo-100 rounded-full">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                </span>
                <span class="text-[9px] font-black text-indigo-700 uppercase tracking-widest">Sistema Operativo</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Grid de Estadísticas con diseño de Élite -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <!-- Libros -->
                <a href="{{ route('books.index') }}" class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-white hover:border-indigo-100 transition-all duration-300 group block transform hover:-translate-y-1 active:scale-95">
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-3 bg-indigo-50 rounded-2xl group-hover:bg-indigo-600 transition-colors duration-300">
                            <svg class="w-6 h-6 text-indigo-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5s3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Acervo</span>
                    </div>
                    <div class="text-4xl font-black text-gray-900 mb-1 tabular-nums">{{ $totalBooks }}</div>
                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Libros Registrados</div>
                </a>

                <!-- Personal -->
                <a href="{{ Auth::user()->isSuperAdmin() ? route('users.index') : '#' }}" class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-white {{ Auth::user()->isSuperAdmin() ? 'hover:border-blue-100 transform hover:-translate-y-1 active:scale-95' : 'cursor-default' }} transition-all duration-300 group block">
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-3 bg-blue-50 rounded-2xl {{ Auth::user()->isSuperAdmin() ? 'group-hover:bg-blue-600' : '' }} transition-colors duration-300">
                            <svg class="w-6 h-6 text-blue-600 {{ Auth::user()->isSuperAdmin() ? 'group-hover:text-white' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 50.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Gestión</span>
                    </div>
                    <div class="text-4xl font-black text-gray-900 mb-1 tabular-nums">{{ $totalUsers }}</div>
                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Personal Registrado</div>
                </a>

                <!-- Préstamos Activos -->
                <a href="{{ route('loans.index') }}" class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-white hover:border-green-100 transition-all duration-300 group block transform hover:-translate-y-1 active:scale-95">
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-3 bg-green-50 rounded-2xl group-hover:bg-green-600 transition-colors duration-300">
                            <svg class="w-6 h-6 text-green-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Actividad</span>
                    </div>
                    <div class="text-4xl font-black text-green-600 mb-1 tabular-nums">{{ $activeLoansCount }}</div>
                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Ejemplares en Uso</div>
                </a>

                <!-- Alertas / Atrasos -->
                <a href="{{ route('loans.index') }}" class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-white hover:border-red-100 transition-all duration-300 group block transform hover:-translate-y-1 active:scale-95">
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-3 bg-red-50 rounded-2xl group-hover:bg-red-600 transition-colors duration-300">
                            <svg class="w-6 h-6 text-red-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">Alertas</span>
                    </div>
                    <div class="text-4xl font-black text-red-600 mb-1 tabular-nums">{{ $overdueLoansCount }}</div>
                    <div class="text-[9px] font-bold text-red-500/60 uppercase tracking-widest font-black">Entregas Pendientes</div>
                </a>
            </div>

            <!-- Bitácora Reciente -->
            <div class="bg-white rounded-[3rem] shadow-2xl shadow-gray-200/40 overflow-hidden border border-gray-100">
                <div class="px-10 py-8 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-6 bg-indigo-600 rounded-full"></div>
                        <h3 class="font-black text-gray-900 uppercase tracking-[0.2em] text-xs">Bitácora de Navegación</h3>
                    </div>
                    <a href="{{ route('loans.index') }}" class="px-6 py-2 bg-white border border-gray-200 rounded-full text-[9px] font-black uppercase tracking-widest text-gray-500 hover:text-indigo-600 hover:border-indigo-100 transition-all">Ver historial completo</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <tbody class="divide-y divide-gray-50">
                            @forelse($recentLoans as $loan)
                            <tr class="hover:bg-indigo-50/20 transition-colors">
                                <td class="px-10 py-6">
                                    <div class="text-sm font-bold text-gray-900 mb-1">{{ $loan->book->title }}</div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-black text-indigo-400 uppercase tracking-tighter">{{ $loan->reader->name }}</span>
                                        <span class="w-1 h-1 bg-gray-200 rounded-full"></span>
                                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">ID: {{ substr($loan->id, 0, 8) }}</span>
                                    </div>
                                </td>
                                <td class="px-10 py-6 text-center">
                                    <span class="px-4 py-1.5 text-[8px] font-black uppercase tracking-[0.2em] rounded-full {{ $loan->status == 'active' ? 'bg-amber-50 text-amber-600 border border-amber-100' : 'bg-green-50 text-green-600 border border-green-100' }}">
                                        {{ $loan->status == 'active' ? 'En Alta' : 'Completado' }}
                                    </span>
                                </td>
                                <td class="px-10 py-6 text-right">
                                    <div class="text-[10px] font-black text-gray-800 uppercase tabular-nums">{{ $loan->loan_date->translatedFormat('d M, Y') }}</div>
                                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter">{{ $loan->loan_date->diffForHumans() }}</div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-10 py-20 text-center">
                                    <div class="text-xs font-black text-gray-300 uppercase tracking-[0.5em] italic">Bitácora Vacía - Sin Novedades</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
