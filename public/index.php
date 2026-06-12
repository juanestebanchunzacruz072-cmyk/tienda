<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroStock - Gestión de Insumos Agrícolas</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2E7D32; /* Verde oscuro agrícola */
            --secondary-color: #81C784; /* Verde claro */
            --accent-color: #F9A825; /* Amarillo sol */
            --dark-bg: #1B262C;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        /* Navbar personalizado */
        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .navbar-brand, .nav-link {
            color: #ffffff !important;
        }
        
        .nav-link:hover {
            color: var(--accent-color) !important;
        }
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(46, 125, 50, 0.8), rgba(27, 38, 44, 0.8)), url('https://images.unsplash.com/photo-1625246333195-78d9c38ad449?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .hero-subtitle {
            font-size: 1.25rem;
            font-weight: 300;
            margin-bottom: 40px;
        }
        .btn-custom-primary {
            background-color: var(--accent-color);
            color: #333;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-custom-primary:hover {
            background-color: #FFB300;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        /* Features Section */
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        .feature-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }
        /* Footer */
        .footer {
            background-color: var(--dark-bg);
            color: white;
            padding: 40px 0 20px;
        }
    </style>
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="fa-solid fa-leaf me-2"></i>AgroStock</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#caracteristicas">Características</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacto">Contacto</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <!-- Enlace al login del sistema -->
                        <a class="btn btn-outline-light rounded-pill px-4" href="../vistas/auth/login.php">Ingresar al Sistema</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container mt-5">
            <h1 class="hero-title">Gestión Inteligente de Insumos Agrícolas</h1>
            <p class="hero-subtitle">Control de inventario, ventas y análisis de datos en una sola plataforma diseñada para el campo.</p>
            <div>
                <a href="login.php" class="btn btn-custom-primary btn-lg me-3"><i class="fa-solid fa-seedling me-2"></i>Comenzar Ahora</a>
                <a href="#caracteristicas" class="btn btn-outline-light btn-lg rounded-pill px-4">Saber más</a>
            </div>
        </div>
    </header>
    <!-- Características -->
    <section id="caracteristicas" class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Todo lo que necesitas para tu agro-negocio</h2>
                <p class="text-muted">Herramientas profesionales para optimizar tus recursos.</p>
            </div>
            
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fa-solid fa-boxes-stacked feature-icon"></i>
                        <h3 class="feature-title">Control de Inventario</h3>
                        <p class="text-muted">Monitorea tus existencias de fertilizantes, semillas y agroquímicos en tiempo real. Evita quiebres de stock.</p>
                    </div>
                </div>
                
                <!-- Card 2 -->
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fa-solid fa-cash-register feature-icon"></i>
                        <h3 class="feature-title">Punto de Venta (POS)</h3>
                        <p class="text-muted">Sistema de facturación y ventas ágil, diseñado para atender rápidamente a tus clientes en mostrador.</p>
                    </div>
                </div>
                
                <!-- Card 3 -->
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fa-solid fa-chart-line feature-icon"></i>
                        <h3 class="feature-title">Reportes y Analítica</h3>
                        <p class="text-muted">Toma decisiones informadas con reportes detallados de ganancias, productos más vendidos y tendencias.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Call to Action Inferior -->
    <section class="py-5" style="background-color: var(--secondary-color); color: #1B262C;">
        <div class="container text-center">
            <h3 class="fw-bold mb-3">¿Listo para modernizar tu gestión agrícola?</h3>
            <p class="mb-4">Únete a cientos de negocios que ya optimizan sus procesos con AgroStock.</p>
            <a href="login.php" class="btn btn-dark btn-lg rounded-pill px-5">Acceder al Sistema</a>
        </div>
    </section>
    <!-- Footer -->
    <footer id="contacto" class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-leaf me-2 text-success"></i>AgroStock</h5>
                    <p class="text-muted">Tu socio tecnológico para el campo. Sistema integral de inventario y ventas de insumos agrícolas.</p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h6 class="fw-bold text-uppercase mb-3">Enlaces</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-muted text-decoration-none">Inicio</a></li>
                        <li><a href="#caracteristicas" class="text-muted text-decoration-none">Características</a></li>
                        <li><a href="login.php" class="text-muted text-decoration-none">Iniciar Sesión</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold text-uppercase mb-3">Contacto</h6>
                    <ul class="list-unstyled text-muted">
                        <li><i class="fa-solid fa-envelope me-2"></i> info@agrostock.com</li>
                        <li><i class="fa-solid fa-phone me-2"></i> +1 234 567 890</li>
                    </ul>
                </div>
            </div>
            <hr class="mt-4 mb-3 border-secondary">
            <div class="text-center text-muted small">
                &copy; <?php echo date("Y"); ?> AgroStock. Todos los derechos reservados.
            </div>
        </div>
    </footer>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
