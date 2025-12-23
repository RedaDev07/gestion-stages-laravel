@extends('layouts.app')

@section('title', 'Accueil - Plateforme de Gestion des Stages')

@section('content')

<style>
    :root {
        --primary-color: #3498db;  /* Bleu professionnel */
        --secondary-color: #2ecc71; /* Vert pour les actions */
        --accent-color: #e74c3c;   /* Rouge pour les alertes */
        --light-color: #f8f9fa;    /* Fond clair */
        --dark-color: #2c3e50;     /* Texte foncé */
        --text-color: #34495e;    /* Gris foncé pour texte */
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    body, html {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: var(--text-color);
    }

    /* Hero Section - Nouveau design */
    .hero-section {
        background: linear-gradient(135deg, rgba(52, 152, 219, 0.9) 0%, rgba(46, 204, 113, 0.8) 100%), 
                    url('{{ asset("images/gestionstage1.jpg") }}') no-repeat center center;
        background-size: cover;
        min-height: 80vh;
        display: flex;
        align-items: center;
        color: white;
        position: relative;
        overflow: hidden;
    }
    

    .hero-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .hero-subtitle {
        font-size: 1.5rem;
        margin-bottom: 2rem;
        max-width: 700px;
    }

    /* Boutons */
    .btn-primary-custom {
        background-color: var(--secondary-color);
        border: none;
        color: white;
        padding: 12px 30px;
        font-size: 1.1rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        font-weight: 600;
        box-shadow: var(--shadow);
    }

    .btn-primary-custom:hover {
        background-color: #27ae60;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    .btn-outline-custom {
        border: 2px solid white;
        color: white;
        background: transparent;
        padding: 12px 30px;
        font-size: 1.1rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .btn-outline-custom:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-3px);
    }

    /* Sections */
    .section {
        padding: 5rem 0;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: var(--dark-color);
        position: relative;
        display: inline-block;
    }

    .section-title:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 4px;
       background: #27ae60;
    }

    .section-subtitle {
        font-size: 1.2rem;
        color: #7f8c8d;
        margin-bottom: 3rem;
        max-width: 700px;
    }

    /* Cartes */
    .feature-card {
        background: white;
        border-radius: 10px;
        padding: 2rem;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: var(--shadow);
        border: none;
        text-align: center;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .feature-icon {
        font-size: 2.5rem;
        color: #27ae60;
        margin-bottom: 1.5rem;
        display: inline-block;
    }

    .feature-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: var(--dark-color);
    }

    /* Process Section */
    .process-step {
        display: flex;
        margin-bottom: 2rem;
        align-items: flex-start;
    }

    .step-number {
        background: #27ae60;
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 700;
        margin-right: 1.5rem;
        flex-shrink: 0;
    }

    .step-content h4 {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--dark-color);
    }

    /* Statistiques */
    .stats-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, #27ae60 100%);
        color: white;
        padding: 4rem 0;
    }

    .stat-item {
        text-align: center;
        padding: 1.5rem;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 1.2rem;
        opacity: 0.9;
    }

    /* Témoignages */
    .testimonial-card {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: var(--shadow);
        margin: 1rem;
    }

    .testimonial-text {
        font-style: italic;
        margin-bottom: 1.5rem;
    }

    .testimonial-author {
        font-weight: 600;
        color: var(--primary-color);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
        }
        
        .section-title {
            font-size: 2rem;
        }
    }
    .Cta{
        background: linear-gradient(135deg, var(--primary-color) 0%, #27ae60 100%);
    }
</style>

<!-- Hero Section - Plus moderne avec CTA clair -->
<section class="hero-section">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="hero-title">Plateforme de Gestion des Stages Académiques</h1>
                <p class="hero-subtitle">Optimisez la recherche, le suivi et la validation des stages pour étudiants, enseignants et entreprises partenaires.</p>
                
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('register') }}" class="btn btn-primary-custom">
                        <i class="fas fa-user-plus me-2"></i> S'inscrire
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-custom">
                        <i class="fas fa-sign-in-alt me-2"></i> Se connecter
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Fonctionnalités -->
<section class="section bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Nos Fonctionnalités</h2>
            <p class="section-subtitle mx-auto">Une plateforme complète pour simplifier toute la gestion des stages académiques</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="feature-title">Recherche Avancée</h3>
                    <p>Filtrez les offres de stage par domaine, localisation ou entreprise. Trouvez le stage idéal en quelques clics.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-file-upload"></i>
                    </div>
                    <h3 class="feature-title">Dépôt Numérique</h3>
                    <p>Soumettez votre dossier de stage en ligne avec tous les documents nécessaires, sans paperasse.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="feature-title">Tableaux de Bord</h3>
                    <p>Suivez l'avancement de votre dossier en temps réel avec des indicateurs visuels clairs.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 class="feature-title">Messagerie Intégrée</h3>
                    <p>Communiquez facilement avec les enseignants et administrateurs via notre système de messagerie.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3 class="feature-title">Notifications</h3>
                    <p>Recevez des alertes instantanées pour chaque étape importante de votre processus de stage.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <h3 class="feature-title">Génération de Documents</h3>
                    <p>Générez automatiquement vos conventions de stage et rapports aux formats PDF.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Processus -->
<section class="section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h2 class="section-title">Comment ça marche ?</h2>
                <p class="section-subtitle">Un processus simplifié en 4 étapes pour votre stage</p>
                
                <div class="process-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Créez votre profil</h4>
                        <p>Complétez votre profil étudiant ou entreprise avec toutes les informations nécessaires.</p>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Recherchez ou proposez un stage</h4>
                        <p>Parcourez les offres disponibles ou déposez une nouvelle offre si vous êtes une entreprise.</p>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Soumettez votre candidature</h4>
                        <p>Postulez aux offres qui vous intéressent avec un dossier complet en quelques clics.</p>
                    </div>
                </div>
                
                <div class="process-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Suivez et validez</h4>
                        <p>Suivez l'avancement de votre candidature et validez les différentes étapes administratives.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <img src="{{ asset('images/processus.png') }}" alt="Processus de stage" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Section Statistiques -->
<section class="stats-section">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Entreprises Partenaires</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">2,000+</div>
                    <div class="stat-label">Stagiaires</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfaction</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-number">24h</div>
                    <div class="stat-label">Réponse Moyenne</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Services Publics -->
<section class="public-service-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="public-section-title">
                <span class="highlight-blue">Plateforme Publique</span> de Gestion des Stages
            </h2>
            <div class="public-divider"></div>
            <p class="public-section-subtitle">Un service numérique conçu pour faciliter les stages académiques</p>
        </div>

        <div class="row g-4">
            <!-- Service 1 -->
            <div class="col-md-4">
                <div class="public-service-card">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h3>Candidats</h3>
                    </div>
                    <div class="service-body">
                        <p>Accédez à toutes les fonctionnalités pour votre recherche de stage :</p>
                        <ul>
                            <li>Dépôt de candidature en ligne</li>
                            <li>Suivi administratif simplifié</li>
                            <li>Accompagnement personnalisé</li>
                        </ul>
                    </div>
                    <div class="service-footer">
                        <a href="#" class="public-service-link">En savoir plus <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-md-4">
                <div class="public-service-card">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-school"></i>
                        </div>
                        <h3>Établissements</h3>
                    </div>
                    <div class="service-body">
                        <p>Outils dédiés pour les administrateurs :</p>
                        <ul>
                            <li>Validation des conventions</li>
                            <li>Suivi pédagogique</li>
                            <li>Tableaux de bord</li>
                        </ul>
                    </div>
                    <div class="service-footer">
                        <a href="#" class="public-service-link">En savoir plus <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-md-4">
                <div class="public-service-card">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>Organisations d'accueil</h3>
                    </div>
                    <div class="service-body">
                        <p>Proposez et gérez vos offres de stage :</p>
                        <ul>
                            <li>Publication simplifiée</li>
                            <li>Gestion des candidatures</li>
                            <li>Évaluation en ligne</li>
                        </ul>
                    </div>
                    <div class="service-footer">
                        <a href="#" class="public-service-link">En savoir plus <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="public-cta-box mt-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="cta-title">Un service public numérique gratuit</h3>
                    <p class="cta-text mb-md-0">Accessible à tous les étudiants, établissements d'enseignement et organisations partenaires.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('login') }}" class="btn btn-public">Accéder au service</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .public-service-section {
        padding: 4rem 0;
        background-color: #f8f9fa;
        position: relative;
    }

    .public-section-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1rem;
    }

    .highlight-blue {
        color: #1a5276;
        position: relative;
    }

    .highlight-blue:after {
        content: '';
        position: absolute;
        bottom: 5px;
        left: 0;
        width: 100%;
        height: 8px;
        background-color: rgba(26, 82, 118, 0.2);
        z-index: -1;
    }

    .public-divider {
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #1a5276 0%, #27ae60 100%);
        margin: 1.5rem auto;
        border-radius: 2px;
    }

    .public-section-subtitle {
        font-size: 1.2rem;
        color: #7f8c8d;
        max-width: 600px;
        margin: 0 auto;
    }

    .public-service-card {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 2px 10px #27ae60;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-top: 4px solid #1a5276;
    }

    .public-service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .service-header {
        padding: 1.5rem;
        background-color: #f8f9fa;
        border-bottom: 1px solid #eaecef;
    }

    .service-icon {
        width: 50px;
        height: 50px;
        background-color: #eaf2f8;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        color: #1a5276;
        font-size: 1.25rem;
    }

    .public-service-card h3 {
        font-size: 1.3rem;
        color: #2c3e50;
        margin-bottom: 0;
    }

    .service-body {
        padding: 1.5rem;
    }

    .service-body p {
        color: #34495e;
        margin-bottom: 1rem;
    }

    .service-body ul {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .service-body li {
        position: relative;
        padding-left: 1.5rem;
        margin-bottom: 0.5rem;
        color: #34495e;
    }

    .service-body li:before {
        content: "•";
        position: absolute;
        left: 0;
        color: #3498db;
        font-weight: bold;
    }

    .service-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid #eaecef;
        background-color: #f8f9fa;
    }

    .public-service-link {
        color: #1a5276;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .public-service-link i {
        margin-left: 0.5rem;
        transition: transform 0.3s ease;
    }

    .public-service-link:hover i {
        transform: translateX(3px);
    }

    .public-cta-box {
        background: linear-gradient(135deg, #1a5276 0%, #27ae60 100%);
        border-radius: 8px;
        padding: 2rem;
        color: white;
    }

    .cta-title {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .cta-text {
        opacity: 0.9;
    }

    .btn-public {
        background-color: white;
        color: #1a5276;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-public:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 768px) {
        .public-section-title {
            font-size: 1.8rem;
        }
        
        .public-cta-box .text-md-end {
            text-align: left !important;
            margin-top: 1rem;
        }
    }
</style>

<!-- CTA Final -->
<section class="section text-white Cta">
    <div class="container text-center">
        <h2 class="mb-4">Prêt à simplifier votre gestion des stages ?</h2>
        <p class="lead mb-5">Rejoignez notre plateforme dès maintenant et bénéficiez d'un suivi optimal pour vos stages.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 py-3" style="color: var(--primary-color);">
                <i class="fas fa-user-plus me-2"></i> Créer un compte
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4 py-3">
                <i class="fas fa-sign-in-alt me-2"></i> Se connecter
            </a>
        </div>
    </div>
</section>

@endsection