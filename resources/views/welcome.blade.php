<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ACCESO | BIBLIOTECA INSTITUCIONAL IPPP</title>
    <style>
        /* Importando Montserrat para el estándar institucional de élite */
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800;900&display=swap');

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Montserrat', sans-serif;
            overflow: hidden;
            background: white;
        }

        .main-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* COLUMNA IZQUIERDA (40%) */
        .login-side {
            width: 40%;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            align-items: center;
            padding: 40px 4%;
            box-sizing: border-box;
            position: relative;
        }

        .login-content {
            width: 100%;
            max-width: 380px;
            display: flex;
            flex-direction: column;
        }

        .logo-box {
            margin-bottom: 50px;
            text-align: center;
        }

        .logo-box img {
            height: 85px;
            width: auto;
        }

        .welcome-msg {
            border-left: 5px solid #dc2626;
            padding-left: 20px;
            margin-bottom: 45px;
        }

        .welcome-msg h1 {
            font-size: 34px;
            color: #1a202c;
            margin: 0;
            font-weight: 700;
            line-height: 1.1;
        }

        .welcome-msg p {
            font-size: 14px;
            color: #718096;
            margin: 8px 0 0 0;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 22px;
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 1px solid #edf2f7;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            box-sizing: border-box;
            outline: none;
            color: #2d3748;
            transition: all 0.3s;
        }

        .form-control::placeholder { color: #cbd5e0; font-weight: 600; }
        .form-control:focus { border-color: #cbd5e0; background: #fafbfc; }

        .btn-ingresar {
            width: 100%;
            background: #001f3f;
            color: white;
            padding: 18px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 31, 63, 0.2);
            font-family: 'Montserrat', sans-serif;
        }

        .btn-ingresar:hover { background: #002d5a; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0, 31, 63, 0.25); }

        .google-btn-box {
            margin-top: 30px;
            text-align: center;
        }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            width: 100%;
            background: white;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 6px;
            color: #4a5568;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            font-family: inherit;
        }

        .btn-google:hover { background: #f8fafc; border-color: #cbd5e0; }

        .google-icon { width: 18px; height: 18px; }

        .footer-credits {
            text-align: center;
            width: 100%;
        }

        .footer-credits p {
            margin: 5px 0;
            font-size: 9px;
            font-weight: 700;
            color: #a0aec0;
            letter-spacing: 2px;
        }

        .footer-credits b { color: #2d3748; font-weight: 900; }

        /* COLUMNA DERECHA (60%) */
        .hero-side {
            width: 60%;
            background-color: #0b1121;
            background-image: linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.3)), url('{{ asset('images/fondo_pag_incio_aula_virtual.png') }}');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 100px;
            box-sizing: border-box;
        }

        .hero-text {
            color: white;
            max-width: 700px;
            z-index: 2;
        }

        .hero-text h2 {
            font-size: 68px;
            font-weight: 900;
            margin: 0 0 25px 0;
            line-height: 0.9;
            text-shadow: 0 4px 30px rgba(0,0,0,0.4);
            letter-spacing: -1px;
        }

        .hero-text p {
            font-size: 18px;
            font-weight: 400;
            border-left: 6px solid white;
            padding-left: 40px;
            line-height: 1.5;
            margin: 0;
            opacity: 0.95;
        }

        @media (max-width: 1024px) {
            .hero-side { display: none; }
            .login-side { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="main-container">
        <!-- Izquierda: Formulario Superior -->
        <div class="login-side">
            
            <div class="login-content">
                <div class="logo-box">
                    <img src="{{ asset('images/logo_IPP_PNG.png') }}" alt="ESCUDO IPP">
                </div>

                <div class="welcome-msg">
                    <h1>Bienvenido</h1>
                    <p>Biblioteca Institucional IPPP</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Correo electrónico" required>
                    </div>

                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                    </div>

                    <button type="submit" class="btn-ingresar">Ingresar al Sistema</button>
                    
                    <div class="google-btn-box">
                        <a href="{{ route('auth.google.redirect') }}" class="btn-google">
                            <svg class="google-icon" viewBox="0 0 48 48">
                                <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
                                <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
                                <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
                                <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                            </svg>
                            Ingresar con Google
                        </a>
                    </div>
                </form>
            </div>

            <div class="footer-credits">
                <p>&copy; 2026 Instituto Profesional Piloto Pardo.</p>
                <p>Desarrollado por <b>Andres Landa Figueroa</b></p>
            </div>
        </div>

        <!-- Derecha: Hero de Élite -->
        <div class="hero-side">
            <div class="hero-text">
                <h2>Biblioteca Institucional</h2>
                <p>Plataforma unificada para la gestión de recursos de aprendizaje, bibliografía técnica y proyectos institucionales.</p>
            </div>
        </div>
    </div>

</body>
</html>
