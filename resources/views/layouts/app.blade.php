<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gestion des Stages')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome (icônes) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Styles personnalisés -->
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --accent-color: #e74c3c;
            --light-color: #f8f9fa;
            --dark-color: #2c3e50;
            --text-color: #34495e;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
            background-color: #fff;
        }
        
        main {
            flex: 1;
            padding-top: 20px;
            padding-bottom: 40px;
        }
        
        
    /* Nouvelle couleur pour la navbar */
   .navbar {
    background: linear-gradient(to right, #2c3e50, #3498db) !important;
    color: white !important;
}

.navbar-brand, .nav-link {
    color: white !important;
}

.nav-link:hover {
    color: var(--secondary-color) !important;
    background-color: rgba(46, 204, 113, 0.1); /* 10% de votre couleur secondaire */
}

    
    .navbar.scrolled {
        background-color: rgba(26, 82, 118, 0.95);
        backdrop-filter: blur(10px);
    }
    
    .navbar-brand, .nav-link {
        color: white !important;
        transition: all 0.3s ease;
    }
    
    .nav-link:hover {
        color: #aed6f1 !important;
        transform: translateY(-2px);
    }
    
    .navbar-toggler {
        border-color: rgba(255,255,255,0.5);
    }
    
    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3e%3cpath stroke='rgba(255, 255, 255, 0.8)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
    
    .dropdown-menu {
        background-color: #1a5276;
        border: none;
    }
    
    .dropdown-item {
        color: white;
    }
    
    .dropdown-item:hover {
        background-color: #2471a3;
        color: white;
    }
    
    /* Animation pour la navbar */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .navbar {
        animation: fadeInDown 0.5s ease-out;
    }

        
        /* Boutons */
        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #27ae60;
            border-color: #27ae60;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        /* Footer */
        .footer {
            background-color: var(--light-color) !important;
            padding: 3rem 0;
            color: var(--text-color);
        }
        
        .footer h5 {
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 1.2rem;
            font-size: 1.1rem;
        }
        
        .footer a {
            color: var(--text-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer a:hover {
    color: #2ecc71 !important; /* Votre couleur secondaire */
    text-decoration: underline;
}
        
        .footer .text-muted {
            color: #7f8c8d !important;
        }
        
        /* Alertes */
        .alert {
            border-radius: 8px;
        }
        
        /* Dropdown */
        .dropdown-menu {
            border: none;
            box-shadow: var(--shadow);
            border-radius: 8px;
            padding: 0.5rem;
        }
        
        .dropdown-item {
            border-radius: 4px;
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background-color: rgba(52, 152, 219, 0.1);
            color: var(--primary-color);
        }
        
        /* Badge */
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.3rem;
            }
            
            .nav-link {
                padding: 0.5rem 0 !important;
                margin: 0.2rem 0;
            }
            
            .nav-link.active:after {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-briefcase"></i>eStagia  
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('stages.*')) active @endif" href="{{ route('stages.index') }}">
                            <i class="fas fa-search me-1"></i> Offres de Stage
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a href="{{ route('admin.stages.show-all') }}" class="nav-link">
                                    <i class="fas fa-table me-1"></i> Voir tous les stages
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if(request()->routeIs('services')) active @endif" href="{{ route('services.index') }}">
                                    <i class="fas fa-cogs me-1"></i> Les services
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link @if(request()->routeIs('demande.stage')) active @endif" href="{{ route('demande.stage') }}">
                                    <i class="fas fa-file-alt me-1"></i> Demande 
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if(request()->routeIs('suivi.demande')) active @endif" href="{{ route('suivi.demande') }}">
                                    <i class="fas fa-tasks me-1"></i> Suivi 
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if(request()->routeIs('contact')) active @endif" href="{{ route('contact') }}">
                                    <i class="fas fa-envelope me-1"></i> Contact
                                </a>
                            </li>
                        @endif
                    @endauth

                    @guest
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('demande.stage')) active @endif" href="{{ route('demande.stage') }}">
                                <i class="fas fa-file-alt me-1"></i> Demande de stage
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('suivi.demande')) active @endif" href="{{ route('suivi.demande') }}">
                                <i class="fas fa-tasks me-1"></i> Suivi demande
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('contact')) active @endif" href="#">
                                <i class="fas fa-envelope me-1"></i> Contact
                            </a>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-1"></i> Tableau de bord
                            </a>
                        </li>
                    @endauth
                </ul>
                
                <!-- Boutons de connexion -->
                <div class="d-flex align-items-center">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                                @if(auth()->user()->role === 'admin')
                                    <span class="badge bg-danger ms-1">Admin</span>
                                @endif
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user-cog me-1"></i> Profil</a></li>
                                @if(auth()->user()->role === 'admin')
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt me-1"></i> Dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                            <i class="fas fa-sign-in-alt me-1"></i> Connexion
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                <i class="fas fa-user-plus me-1"></i> Inscription
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="container my-4">
        <!-- Messages flash -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if($errors->any()))
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Footer -->
<footer class="footer border-top" style="background: linear-gradient(to right, #2c3e50, #3498db); color: white;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="text-white"><i class="fas fa-briefcase me-2"></i>eStagia</h5>
                <p>Plateforme professionnelle de gestion des stages pour étudiants et entreprises.</p>
                <div class="mt-3">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-2 mb-4 mb-md-0">
                <h5 class="text-white">Liens</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}" class="text-white text-decoration-none">Accueil</a></li>
                    <li class="mb-2"><a href="{{ route('stages.index') }}" class="text-white text-decoration-none">Offres</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Demandes</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-4 mb-md-0">
                <h5 class="text-white">Légal</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">CGU</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Confidentialité</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Mentions légales</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="text-white">Contact</h5>
                <address>
                    <p><i class="fas fa-map-marker-alt me-2"></i> 123 Rue de l'Exemple<br>75000 Paris, France</p>
                    <p><i class="fas fa-envelope me-2"></i> contact@estagia.com<br>
                    <i class="fas fa-phone me-2"></i> +33 1 23 45 67 89</p>
                </address>
            </div>
        </div>
        <hr class="my-4 bg-light">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="mb-2 mb-md-0">© {{ date('Y') }} eStagia. Tous droits réservés.</div>
            <div>
                <img src="{{ asset('images/logo-footer.png') }}" alt="Logo" height="40" class="me-3 bg-white p-1 rounded">
                <img src="{{ asset('images/certification.png') }}" alt="Certification" height="40" class="bg-white p-1 rounded">
            </div>
        </div>
    </div>
</footer>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personnalisés -->
    @stack('scripts')
</body>
</html>