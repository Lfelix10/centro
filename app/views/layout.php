<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Home'; ?> - Centro de Explicações</title>
    
<!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Links normais da navbar */
        .navbar-dark .navbar-nav .nav-link {
            transition: color 0.3s ease, background-color 0.3s ease;
        }

        /* Hover e ativo: cor amarela */
        .navbar-dark .navbar-nav .nav-link:hover,
        .navbar-dark .navbar-nav .nav-link.active {
            color: #ffc107 !important; /* amarelo */
        }

        /* Botão de login */
        .navbar-dark .navbar-nav .btn-success {
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        /* Hover do botão login */
        .navbar-dark .navbar-nav .btn-success:hover,
        .navbar-dark .navbar-nav .btn-success.active {
            background-color: #ffc107 !important;
            border-color: #ffc107 !important;
            color: #212529 !important; /* deixa o texto legível no amarelo */
        }

        :root {
            --primary-color: #4e73df;
            --secondary-color: #1cc88a;
            --dark-color: #5a5c69;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
            padding: 5rem 0;
            margin-bottom: 3rem;
            border-radius: 0 0 20px 20px;
        }
        
        .feature-card {
            transition: transform 0.3s;
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            margin-bottom: 2rem;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-success {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>/">
                <i class="fas fa-graduation-cap me-2"></i>Centro de Explicações
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (isset($viewFile) && ($viewFile === 'home' || $viewFile === 'index')) ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isset($viewFile) && $viewFile === 'sobre' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/sobre">
                            <i class="fas fa-info-circle me-1"></i>Sobre
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isset($viewFile) && $viewFile === 'disciplinas' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/disciplinas">
                            <i class="fas fa-book me-1"></i>Disciplinas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isset($viewFile) && $viewFile === 'contato' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/contato">
                            <i class="fas fa-envelope me-1"></i>Contacto
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link <?php echo isset($viewFile) && $viewFile === 'register' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/register">
                            <i class="fas fa-user-plus me-1"></i>Registrar
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-success <?php echo isset($viewFile) && $viewFile === 'login' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/login">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-danger <?php echo isset($viewFile) && $viewFile === 'logout' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/logout">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container">
        <div class="content">
            <?php
            if (isset($viewFile)) {
                $viewPath = __DIR__ . '/' . str_replace('/', DIRECTORY_SEPARATOR, $viewFile) . '.php';
                if (file_exists($viewPath)) {
                    require_once $viewPath;
                } else {
                    echo "<p>View não encontrada: $viewPath</p>";
                }
            } else {
                echo "<p>Nenhuma view definida.</p>";
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5>Links Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo BASE_URL; ?>/" class="text-white">Home</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/sobre" class="text-white">Sobre Nós</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/disciplinas" class="text-white">Disciplinas</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/contato" class="text-white">Contato</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5>Contato</h5>
                    <p>
                        <i class="fas fa-phone me-2"></i> (+258) 842167684 <br>
                        <i class="fas fa-envelope me-2"></i> levyfelix9@gmail.com
                    </p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5>Redes Sociais</h5>
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-whatsapp"></i></a>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5>Horário de Funcionamento</h5>
                    <p>Segunda a Sexta: 8h às 20h<br>Sábado: 9h às 14h</p>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Centro de Explicações. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="<?php echo BASE_URL; ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>