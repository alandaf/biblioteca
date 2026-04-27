<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Etiqueta QR Pro - {{ $book->registration_number }}</title>
    <style>
        /* Configuración de Impresión (70mm x 40mm) */
        @page {
            size: 70mm 40mm;
            margin: 0;
        }
        
        body {
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* Contenedor de la Etiqueta con Zoom para Pantalla */
        .label-card {
            width: 70mm;
            height: 40mm;
            background: white;
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            display: flex;
            padding: 3mm;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            border-radius: 2mm;
            /* Zoom en pantalla para mejor revisión */
            transform: scale(1.5);
        }

        /* Sección del QR (Más aire) */
        .qr-box {
            flex: 0 0 26mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-right: 0.5px dashed #e2e8f0;
            padding-right: 2mm;
        }
        .qr-box img {
            width: 24mm;
            height: 24mm;
            display: block;
        }
        .qr-caption {
            font-size: 7px;
            font-weight: 900;
            color: #4f46e5;
            margin-top: 2mm;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Sección de Información */
        .info-box {
            flex: 1;
            padding-left: 4mm;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            min-width: 0;
        }

        .header-tag {
            font-size: 6px;
            font-weight: 900;
            color: #6366f1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2mm;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 1mm;
        }

        .title {
            font-size: 11px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.2;
            margin-bottom: 1.5mm;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-transform: uppercase;
        }

        .author {
            font-size: 8px;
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
            padding-top: 2mm;
        }

        .reg-id {
            font-size: 12px;
            font-weight: 900;
            color: #000;
            font-family: 'Courier New', monospace;
            background: #f8fafc;
            padding: 1mm 2mm;
            border: 1px solid #e2e8f0;
            border-radius: 1mm;
        }

        .dewey {
            font-size: 8px;
            font-weight: 800;
            color: #94a3b8;
        }

        /* Controles */
        .controls {
            position: fixed;
            bottom: 40px;
            display: flex;
            gap: 15px;
            z-index: 100;
        }
        .btn {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 16px;
            font-weight: 900;
            font-size: 14px;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
            transition: all 0.3s ease;
        }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(79, 70, 229, 0.4); }

        /* Ajustes de Impresión Final */
        @media print {
            body { background: white; min-height: 0; }
            .label-card { 
                box-shadow: none; 
                border-radius: 0; 
                border: none; 
                transform: none; /* Quitamos el zoom para imprimir tamaño real */
            }
            .controls { display: none; }
        }
    </style>
</head>
<body>

    <div class="controls">
        <button class="btn" onclick="window.print()">🖨️ Imprimir Etiqueta (70x40mm)</button>
        <button class="btn" style="background: #1e293b" onclick="window.close()">Cerrar</button>
    </div>

    <div class="label-card">
        <div class="qr-box">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ url('/books?search=' . $book->registration_number) }}" alt="QR">
            <div class="qr-caption">Escanea</div>
        </div>
        <div class="info-box">
            <div class="header-tag">BIBLIOTECA INSTITUCIONAL</div>
            <div class="title">{{ $book->title }}</div>
            <div class="author">{{ $book->author->name ?? 'Autor No Registrado' }}</div>
            
            <div class="footer-info">
                <div class="dewey">{{ $book->dewey_code ?: '' }}</div>
                <div class="reg-id">{{ $book->registration_number }}</div>
            </div>
        </div>
    </div>

</body>
</html>
