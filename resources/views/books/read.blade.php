<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center -m-6 p-6 bg-gray-900 shadow-2xl">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center text-white shadow-lg shadow-indigo-500/20">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <div>
                    <h2 class="font-black text-sm md:text-lg text-white uppercase tracking-tight">LECTURA PROTEGIDA: <span class="text-indigo-400 font-normal">{{ $book->title }}</span></h2>
                    <p class="text-[9px] text-gray-500 font-black uppercase tracking-widest leading-none mt-1 italic">Propiedad Privada • Sistema Senior</p>
                </div>
            </div>
            <a href="{{ route('books.index') }}" class="px-4 py-2 bg-gray-800 hover:bg-red-600 text-[10px] font-black text-gray-400 hover:text-white rounded-xl border border-gray-700 hover:border-red-500 uppercase tracking-widest transition shadow-xl">✕ Salir</a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-950 min-h-screen">
        <div class="max-w-5xl mx-auto space-y-6 px-4">
            
            {{-- Toolbar Pro --}}
            <div class="bg-gray-900 border border-gray-800 rounded-2xl shadow-2xl p-4 flex flex-wrap items-center justify-between gap-6">
                <div class="flex items-center gap-2">
                    <button id="prev-page" class="p-3 bg-gray-800 text-gray-400 rounded-xl hover:bg-indigo-600 hover:text-white transition shadow-sm disabled:opacity-30 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <div class="flex items-center gap-3 bg-gray-800 px-6 py-2 rounded-xl border border-gray-700">
                        <span class="text-white font-black text-sm" id="page-num">1</span>
                        <span class="text-gray-500 font-bold text-xs uppercase italic">de</span>
                        <span class="text-white font-black text-sm" id="page-count">?</span>
                    </div>
                    <button id="next-page" class="p-3 bg-gray-800 text-gray-400 rounded-xl hover:bg-indigo-600 hover:text-white transition shadow-sm disabled:opacity-30 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>

                <div class="hidden sm:flex items-center gap-3">
                    <button id="zoom-out" class="p-2 bg-gray-800 text-gray-400 rounded-lg hover:bg-gray-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                    </button>
                    <span id="zoom-val" class="text-xs font-black text-gray-500 w-12 text-center uppercase tracking-widest">100%</span>
                    <button id="zoom-in" class="p-2 bg-gray-800 text-gray-400 rounded-lg hover:bg-gray-700 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </button>
                </div>

                <div class="flex items-center gap-2 px-3 py-1 bg-amber-500/10 border border-amber-500/20 rounded-full">
                    <div class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></div>
                    <span class="text-[9px] font-black text-amber-500 uppercase tracking-widest leading-none">Protección Nivel 3: Blindado</span>
                </div>
            </div>

            {{-- Viewer Container --}}
            <div id="pdf-viewer-container" class="bg-gray-900 rounded-3xl overflow-hidden border border-gray-800 shadow-[0_0_100px_rgba(0,0,0,0.5)] flex justify-center p-4 min-h-[80vh]">
                <div class="relative inline-block border-4 border-gray-950 rounded-lg shadow-2xl max-w-full">
                    <canvas id="pdf-render" class="max-w-full h-auto rounded-sm cursor-default"></canvas>
                    {{-- Capa Anti-Copia --}}
                    <div id="glass-layer" class="absolute inset-0 z-50 pointer-events-auto cursor-default" oncontextmenu="return false;"></div>
                </div>
            </div>
            
        </div>
    </div>

    @push('scripts')
    {{-- PDF.js V2.16 (Más Estable para entornos locales) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <script>
        const url = "{{ asset('storage/' . $book->file_path) }}";
        const pdfjsLib = window['pdfjs-dist/build/pdf'];
        
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';

        let pdfDoc = null,
            pageNum = 1,
            pageIsRendering = false,
            pageNumPending = null,
            scale = 1.3,
            canvas = document.querySelector('#pdf-render'),
            ctx = canvas.getContext('2d');

        // Función de Renderizado
        const renderPage = num => {
            pageIsRendering = true;

            pdfDoc.getPage(num).then(page => {
                const viewport = page.getViewport({ scale });
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                const renderCtx = {
                    canvasContext: ctx,
                    viewport
                };

                page.render(renderCtx).promise.then(() => {
                    pageIsRendering = false;
                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });

                document.querySelector('#page-num').textContent = num;
            });
        };

        const queueRenderPage = num => {
            if (pageIsRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        };

        const showPrevPage = () => {
            if (pageNum <= 1) return;
            pageNum--;
            queueRenderPage(pageNum);
        };

        const showNextPage = () => {
            if (pageNum >= pdfDoc.numPages) return;
            pageNum++;
            queueRenderPage(pageNum);
        };

        // Inicializar el Documento
        pdfjsLib.getDocument(url).promise.then(pdfDoc_ => {
            pdfDoc = pdfDoc_;
            document.querySelector('#page-count').textContent = pdfDoc.numPages;
            renderPage(pageNum);
        }).catch(err => {
            console.error('Error Crítico:', err);
            // Si el visor pro falla, avisamos al usuario
            alert('El visor protegido está experimentando un error de carga local.');
        });

        // Eventos
        document.querySelector('#prev-page').addEventListener('click', showPrevPage);
        document.querySelector('#next-page').addEventListener('click', showNextPage);
        document.querySelector('#zoom-in').addEventListener('click', () => {
            scale += 0.2;
            document.querySelector('#zoom-val').textContent = Math.round(scale * 77) + "%";
            renderPage(pageNum);
        });
        document.querySelector('#zoom-out').addEventListener('click', () => {
            if(scale <= 0.6) return;
            scale -= 0.2;
            document.querySelector('#zoom-val').textContent = Math.round(scale * 77) + "%";
            renderPage(pageNum);
        });

        // Bloqueos de Seguridad
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('keydown', e => {
            if((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 's' || e.key === 'u')) {
                e.preventDefault();
                alert('Impresión y descarga bloqueadas por Derechos de Autor.');
            }
        });
    </script>
    @endpush
</x-app-layout>
