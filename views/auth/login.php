<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - AgroStock</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Variables CSS para mantener la paleta de colores del proyecto */
        :root {
            --primary-color: #2E7D32; /* Verde oscuro agrícola */
            --secondary-color: #81C784; /* Verde claro */
            --accent-color: #F9A825; /* Amarillo sol */
            --dark-bg: #1B262C;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            /* Fondo con degradado sutil */
            background-image: linear-gradient(135deg, rgba(46, 125, 50, 0.1) 0%, rgba(129, 199, 132, 0.1) 100%);
        }

        /* Contenedor principal de la tarjeta de login */
        .contenedor-login {
            max-width: 900px;
            width: 100%;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
        }

        /* Sección de la imagen (lado izquierdo en pantallas grandes) */
        .imagen-login {
            flex: 1;
            /* Imagen de fondo con capa superpuesta verde oscura */
            background: linear-gradient(rgba(46, 125, 50, 0.8), rgba(27, 38, 44, 0.8)), url('https://images.unsplash.com/photo-1592982537447-6f2a6a0a38ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 40px;
            text-align: center;
        }

        .imagen-login h2 {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .imagen-login p {
            font-weight: 300;
            font-size: 1.1rem;
        }

        /* Sección del formulario (lado derecho) */
        .formulario-login {
            flex: 1;
            padding: 50px 40px;
        }

        .encabezado-login {
            margin-bottom: 30px;
            text-align: center;
        }

        .encabezado-login h3 {
            color: var(--dark-bg);
            font-weight: 700;
            font-size: 1.8rem;
        }

        .encabezado-login p {
            color: #6c757d;
        }

        /* Estilos personalizados para los inputs de Bootstrap */
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            transition: all 0.3s;
        }

        /* Efecto al enfocar/seleccionar un input */
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.25);
        }

        /* Estilos para el icono agrupado dentro del input */
        .input-group-text {
            background-color: transparent;
            border-right: none;
            color: var(--primary-color);
        }
        
        /* Ajuste de borde para que el input y el icono parezcan un solo elemento */
        .form-control.con-icono {
            border-left: none;
        }

        /* Botón principal de Iniciar Sesión */
        .btn-iniciar-sesion {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            border: none;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .btn-iniciar-sesion:hover {
            background-color: #1b5e20;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.4);
        }

        /* Enlace para recuperar contraseña */
        .recuperar-contrasena {
            text-align: right;
            display: block;
            margin-top: 10px;
            font-size: 0.9rem;
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s;
        }

        .recuperar-contrasena:hover {
            color: var(--accent-color);
        }

        /* Botón flotante para regresar a la página principal */
        .volver-inicio {
            position: absolute;
            top: 20px;
            left: 20px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s;
        }

        .volver-inicio:hover {
            color: var(--dark-bg);
        }

        /* Diseño responsivo para adaptar el layout en dispositivos móviles */
        @media (max-width: 768px) {
            .contenedor-login {
                flex-direction: column;
                margin: 20px;
                border-radius: 15px;
            }
            .imagen-login {
                padding: 30px 20px;
            }
            .formulario-login {
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>

    <!-- Botón de regreso ubicado en la esquina superior izquierda -->
    <a href="../../public/index.php" class="volver-inicio">
        <i class="fa-solid fa-arrow-left"></i> Volver al Inicio
    </a>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Contenedor principal que agrupa la imagen y el formulario -->
                <div class="contenedor-login">
                    
                    <!-- Lado izquierdo: Imagen y texto descriptivo (Oculto en móviles con d-none d-md-flex) -->
                    <div class="imagen-login d-none d-md-flex">
                        <i class="fa-solid fa-leaf fa-3x mb-3 text-white"></i>
                        <h2>AgroStock</h2>
                        <p>Tu aliado en la gestión inteligente de insumos agrícolas.</p>
                    </div>

                    <!-- Lado derecho: Área del Formulario de autenticación -->
                    <div class="formulario-login">
                        <div class="encabezado-login">
                            <h3>¡Bienvenido de nuevo!</h3>
                            <p>Ingresa tus credenciales para acceder al sistema</p>
                        </div>

                        <!-- Formulario de inicio de sesión -->
                        <form action="#" method="POST">
                            <!-- Campo de Correo Electrónico -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold text-dark">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                    <input type="email" class="form-control con-icono" id="email" name="email" placeholder="ejemplo@agrostock.com" required>
                                </div>
                            </div>

                            <!-- Campo de Contraseña -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold text-dark">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" class="form-control con-icono" id="password" name="password" placeholder="••••••••" required>
                                </div>
                                <a href="#" class="recuperar-contrasena">¿Olvidaste tu contraseña?</a>
                            </div>

                            <!-- Opción de "Recordarme" -->
                            <div class="form-check mb-4 mt-3">
                                <input class="form-check-input" type="checkbox" id="rememberMe">
                                <label class="form-check-label text-muted" for="rememberMe">
                                    Recordarme en este dispositivo
                                </label>
                            </div>

                            <!-- Botón de envío del formulario -->
                            <button type="submit" class="btn btn-iniciar-sesion">
                                <i class="fa-solid fa-right-to-bracket me-2"></i> Iniciar Sesión
                            </button>
                            
                            <!-- Enlace de registro -->
                            <div class="text-center mt-4">
                                <p class="text-muted mb-0">¿No tienes una cuenta? <a href="../../views/auth/register.php" class="text-decoration-none" style="color: var(--primary-color); font-weight: 600;">registrarse aquí</a></p>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Scripts de Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
