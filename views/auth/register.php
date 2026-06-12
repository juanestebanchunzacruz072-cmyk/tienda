<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - AgroStock</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 40px 0;
            /* Fondo con degradado sutil */
            background-image: linear-gradient(135deg, rgba(46, 125, 50, 0.1) 0%, rgba(129, 199, 132, 0.1) 100%);
        }

        /* Contenedor principal de la tarjeta de registro */
        .contenedor-registro {
            max-width: 1000px;
            width: 100%;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
        }

        /* Sección de la imagen (lado izquierdo en pantallas grandes) */
        .imagen-registro {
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

        .imagen-registro h2 {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .imagen-registro p {
            font-weight: 300;
            font-size: 1.1rem;
        }

        /* Sección del formulario (lado derecho) */
        .formulario-registro {
            flex: 1.2;
            padding: 40px 40px;
        }

        .encabezado-registro {
            margin-bottom: 25px;
            text-align: center;
        }

        .encabezado-registro h3 {
            color: var(--dark-bg);
            font-weight: 700;
            font-size: 1.8rem;
        }

        .encabezado-registro p {
            color: #6c757d;
        }

        /* Estilos personalizados para los inputs de Bootstrap */
        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            transition: all 0.3s;
        }

        /* Efecto al enfocar/seleccionar un input */
        .form-control:focus, .form-select:focus {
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
        .form-control.con-icono, .form-select.con-icono {
            border-left: none;
        }

        /* Botón principal de Registro */
        .btn-registrar {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            border: none;
            transition: all 0.3s;
            margin-top: 15px;
        }

        .btn-registrar:hover {
            background-color: #1b5e20;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.4);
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
            body {
                padding: 60px 0 20px 0;
            }
            .contenedor-registro {
                flex-direction: column;
                margin: 0 20px;
                border-radius: 15px;
            }
            .imagen-registro {
                padding: 30px 20px;
                display: none !important; /* Ocultamos la imagen en móviles para ahorrar espacio */
            }
            .formulario-registro {
                padding: 30px 20px;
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
                <div class="contenedor-registro">
                    
                    <!-- Lado izquierdo: Imagen y texto descriptivo -->
                    <div class="imagen-registro d-none d-md-flex">
                        <i class="fa-solid fa-seedling fa-3x mb-3 text-white"></i>
                        <h2>Únete a AgroStock</h2>
                        <p>Crea tu cuenta y comienza a gestionar tus insumos agrícolas de manera eficiente.</p>
                    </div>

                    <!-- Lado derecho: Área del Formulario de Registro -->
                    <div class="formulario-registro">
                        <div class="encabezado-registro">
                            <h3>Crear una Cuenta</h3>
                            <p>Completa tus datos para registrarte en el sistema</p>
                        </div>

                        <!-- Formulario de registro basado en la tabla 'usuarios' -->
                        <form action="../../controladores/auth/registerController.php" method="POST">
                            
                            <!-- Campo Nombre -->
                            <div class="mb-3">
                                <label for="nombre" class="form-label fw-semibold text-dark">Nombre Completo</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" class="form-control con-icono" id="nombre" name="nombre" placeholder="Ej. Juan Pérez" required>
                                </div>
                            </div>

                            <!-- Campo Correo Electrónico -->
                            <div class="mb-3">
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
                            </div>

                            <!-- Aceptación de términos -->
                            <div class="form-check mb-4 mt-2">
                                <input class="form-check-input" type="checkbox" id="terminos" required>
                                <label class="form-check-label text-muted" for="terminos">
                                    Acepto los <a href="#" style="color: var(--primary-color);">Términos y Condiciones</a> y la Política de Privacidad
                                </label>
                            </div>

                            <!-- Botón de envío del formulario -->
                            <button type="submit" class="btn btn-registrar">
                                <i class="fa-solid fa-user-plus me-2"></i> Crear Cuenta
                            </button>
                            
                            <!-- Enlace para ir al login -->
                            <div class="text-center mt-4">
                                <p class="text-muted mb-0">¿Ya tienes una cuenta? <a href="login.php" class="text-decoration-none" style="color: var(--primary-color); font-weight: 600;">Iniciar Sesión</a></p>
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
