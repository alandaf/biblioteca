<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-indigo-950 leading-tight uppercase tracking-widest">
            ⚙️ PANEL DE CONFIGURACIÓN
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 font-bold rounded-r-xl shadow-sm animate-bounce">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- 1. PREFERENCIAS DE VISUALIZACIÓN (PARA TODOS LOS USUARIOS) -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-gray-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-xl">🎨</div>
                        <div>
                            <h3 class="text-lg font-black text-gray-800 uppercase tracking-tight">Accesibilidad y Estilo</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Personaliza tu experiencia visual</p>
                        </div>
                    </div>

                    <form action="{{ route('settings.theme') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-4">Elige un tema de color</label>
                            <div class="grid grid-cols-2 gap-4">
                                @foreach(['standard' => ['label' => 'Indigo Pro', 'color' => '#4f46e5'], 'ocean' => ['label' => 'Océano Profundo', 'color' => '#0ea5e9'], 'emerald' => ['label' => 'Bosque Esmeralda', 'color' => '#10b981'], 'midnight' => ['label' => 'Noche Cerrada', 'color' => '#1e293b']] as $val => $data)
                                    <label class="relative cursor-pointer group">
                                        <input type="radio" name="theme_preference" value="{{ $val }}" class="peer sr-only theme-radio" {{ Auth::user()->theme_preference == $val ? 'checked' : '' }} data-color="{{ $data['color'] }}">
                                        <div class="p-4 rounded-2xl border-2 border-gray-100 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-checked:ring-2 peer-checked:ring-indigo-600/20 transition-all group-hover:bg-gray-50">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-4 h-4 rounded-full shadow-sm" style="background-color: {{ $data['color'] }}"></div>
                                                    <span class="text-xs font-black text-gray-700 uppercase">{{ $data['label'] }}</span>
                                                </div>
                                                <div class="hidden peer-checked:block text-indigo-600">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <script>
                            document.querySelectorAll('.theme-radio').forEach(radio => {
                                radio.addEventListener('change', (e) => {
                                    const color = e.target.dataset.color;
                                    // Vista previa en vivo
                                    document.documentElement.style.setProperty('--theme-primary', color);
                                    // Forzar la clase de tema en el body para la vista previa
                                    document.body.className = document.body.className.replace(/theme-\w+/g, 'theme-' + e.target.value);
                                });
                            });
                        </script>

                        <div class="p-6 bg-gray-900 rounded-3xl border-4 border-indigo-500/20">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-white font-black text-xs uppercase tracking-widest">Modo Alto Contraste</h4>
                                    <p class="text-gray-400 text-[10px] font-bold mt-1 uppercase">Texto oscuro puro y fondos limpios para mejor lectura</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="high_contrast" value="1" class="sr-only peer" {{ Auth::user()->high_contrast ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 bg-indigo-600 text-white font-black rounded-2xl shadow-lg shadow-indigo-100 uppercase text-xs tracking-widest hover:bg-indigo-700 transition transform hover:-translate-y-1">
                            Guardar mis Preferencias
                        </button>
                    </form>
                </div>

                <!-- 2. CONFIGURACIÓN GLOBAL DE CORREO (SOLO ADMINS) -->
                @if(Auth::user()->isSuperAdmin())
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-gray-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center text-xl">✉️</div>
                        <div>
                            <h3 class="text-lg font-black text-gray-800 uppercase tracking-tight">Ajustes de Mensajería</h3>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Configura las alertas del sistema</p>
                        </div>
                    </div>

                    <form action="{{ route('settings.global') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Asunto del Correo de Recordatorio</label>
                            <input type="text" name="email_overdue_subject" value="{{ $settings['email_overdue_subject'] ?? '🔔 RECORDATORIO: Devolución de Libro Pendiente' }}" class="w-full rounded-xl border-gray-200 py-3 font-bold text-sm text-gray-700 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Saludo Inicial</label>
                            <input type="text" name="email_greeting" value="{{ $settings['email_greeting'] ?? 'Estimado/a' }}" class="w-full rounded-xl border-gray-200 py-3 font-bold text-sm text-gray-700 focus:ring-indigo-500">
                        </div>

                        <div class="p-6 bg-indigo-50 rounded-2xl border border-indigo-100">
                            <p class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest mb-4">🔧 Módulos del Sistema</p>
                            <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-indigo-100 mb-4">
                                <div>
                                    <h4 class="text-indigo-900 font-black text-xs uppercase tracking-widest">Repositorio Digital</h4>
                                    <p class="text-gray-400 text-[9px] font-bold uppercase">Habilita o deshabilita la sección de apoyo académico</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="enable_digital_repository" value="0">
                                    <input type="checkbox" name="enable_digital_repository" value="1" class="sr-only peer" {{ \App\Models\SiteSetting::getValue('enable_digital_repository', '1') == '1' ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                            <p class="text-[9px] text-indigo-900 font-medium leading-relaxed">
                                Los parámetros técnicos (Servidor, Puerto, Usuario) se gestionan en el archivo <code class="bg-indigo-100 px-1 rounded">.env</code> del servidor para máxima seguridad. Si necesitas cambiarlos, solicita asistencia técnica.
                            </p>
                        </div>

                        <button type="submit" class="w-full py-4 bg-gray-900 text-white font-black rounded-2xl shadow-xl uppercase text-xs tracking-widest hover:bg-black transition">
                            Actualizar Configuración Global
                        </button>
                    </form>
                </div>
                @endif
            </div>

            <!-- 3. MANTENIMIENTO DEL SISTEMA (SOLO SUPERADMIN) -->
            @if(Auth::user()->isSuperAdmin())
            <div class="bg-rose-50 p-8 rounded-[2.5rem] shadow-xl border border-rose-100">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center text-xl">🛠️</div>
                    <div>
                        <h3 class="text-lg font-black text-rose-800 uppercase tracking-tight">Mantenimiento del Sistema</h3>
                        <p class="text-[10px] font-bold text-rose-400 uppercase tracking-widest">Herramientas críticas para el servidor</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-6 bg-white rounded-3xl border border-rose-100">
                        <h4 class="text-xs font-black text-gray-800 uppercase mb-2">Sincronizar Base de Datos</h4>
                        <p class="text-[9px] text-gray-400 mb-4 uppercase font-bold">Usa esto si has subido cambios nuevos y no tienes consola SSH.</p>
                        <form action="{{ route('settings.run-migrations') }}" method="POST">
                            @csrf
                            <button type="submit" onclick="return confirm('¿Estás seguro? Esto sincronizará las tablas.')" class="w-full py-3 bg-rose-600 text-white font-black rounded-xl text-[10px] uppercase tracking-widest hover:bg-rose-700 transition shadow-lg shadow-rose-100">
                                Ejecutar Migraciones
                            </button>
                        </form>
                    </div>

                    <div class="p-6 bg-white rounded-3xl border border-rose-100">
                        <h4 class="text-xs font-black text-gray-800 uppercase mb-2">Reparar Enlaces de Imágenes</h4>
                        <p class="text-[9px] text-gray-400 mb-4 uppercase font-bold">Recrea el acceso a las portadas y QRs si no se visualizan.</p>
                        <form action="{{ route('settings.storage-link') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-3 bg-gray-800 text-white font-black rounded-xl text-[10px] uppercase tracking-widest hover:bg-black transition shadow-lg">
                                Recrear Storage Link
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
