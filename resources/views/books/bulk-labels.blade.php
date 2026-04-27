<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Impresión de Etiquetas en Masa</title>
    <style>
        @page {
            size: letter;
            margin: 10mm;
        }
        body {
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            font-family: 'Inter', sans-serif;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fill, 70mm); /* Ajuste dinámico */
            grid-gap: 2mm;
            justify-content: center;
            padding: 5mm;
        }
        /* Estilo de la etiqueta (Copia exacta de la individual pero adaptada) */
        .label-card {
            width: 70mm;
            height: 40mm;
            background: white;
            border: 0.1mm solid #e2e8f0;
            display: flex;
            padding: 3mm;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            page-break-inside: avoid;
        }
        .qr-box {
            flex: 0 0 24mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-right: 0.5px dashed #e2e8f0;
            padding-right: 2mm;
        }
        .qr-box img {
            width: 22mm;
            height: 22mm;
        }
        .qr-caption {
            font-size: 6px;
            font-weight: 900;
            color: #4f46e5;
            margin-top: 1mm;
            text-transform: uppercase;
        }
        .info-box {
            flex: 1;
            padding-left: 3mm;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .header-tag {
            font-size: 5px;
            font-weight: 900;
            color: #6366f1;
            text-transform: uppercase;
            margin-bottom: 1mm;
        }
        .title {
            font-size: 9px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.1;
            margin-bottom: 1mm;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-transform: uppercase;
        }
        .author {
            font-size: 7px;
            font-weight: 600;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .footer-info {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .reg-id {
            font-size: 10px;
            font-weight: 900;
            color: #000;
            font-family: 'Courier New', monospace;
            background: #f8fafc;
            padding: 0.5mm 1mm;
            border: 0.2mm solid #e2e8f0;
        }
        .dewey {
            font-size: 7px;
            font-weight: 800;
            color: #94a3b8;
        }
        /* Controles de Pantalla */
        .controls {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            display: flex;
            gap: 10px;
        }
        .btn {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        @media print {
            body { background: white; }
            .container { padding: 0; }
            .controls { display: none; }
            .label-card { border: 0.1mm solid #eee; }
        }
    </style>
</head>
<body>

    <div class="controls">
        <button class="btn" onclick="window.print()">🖨️ Imprimir {{ $books->count() }} Etiquetas</button>
        <button class="btn" style="background: #1e293b" onclick="window.close()">Cerrar</button>
    </div>

    <div class="container">
        @foreach($books as $book)
            <div class="label-card">
                <div class="qr-box">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ url('/books?search=' . $book->registration_number) }}" alt="QR">
                    <div class="qr-caption">Escanea</div>
                </div>
                <div class="info-box">
                    <div class="header-tag">BIBLIOTECA INSTITUCIONAL</div>
                    <div class="title">{{ $book->title }}</div>
                    <div class="author">{{ $book->author->name ?? 'S/A' }}</div>
                    <div class="footer-info">
                        <div class="dewey">{{ $book->dewey_code ?: '' }}</div>
                        <div class="reg-id">{{ $book->registration_number }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</body>
</html>
