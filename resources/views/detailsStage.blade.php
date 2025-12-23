@extends('layouts.app')

@section('title', $stage->Poste)

@section('content')
<style>
    .stage-header {
        background-color: #f8f9fa;
        border-radius: 10px;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .stage-title {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .section-title {
        color: #3498db;
        font-weight: 600;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.5rem;
    }
    
    .section-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: #2ecc71;
    }
    
    .detail-item {
        margin-bottom: 1rem;
    }
    
    .detail-label {
        font-weight: 500;
        color: #2c3e50;
    }
    
    .detail-value {
        color: #34495e;
    }
    
    .responsibilities-list li,
    .profile-list li {
        margin-bottom: 0.5rem;
        position: relative;
        padding-left: 1.5rem;
    }
    
    .responsibilities-list li:before,
    .profile-list li:before {
        content: "•";
        position: absolute;
        left: 0;
        color: #3498db;
        font-weight: bold;
    }
    
    .tech-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .skill-badge {
        background-color: #eaf2f8;
        color: #3498db;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.85rem;
    }
    
    .soft-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .soft-skill-badge {
        background-color: #e8f8f0;
        color: #27ae60;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.85rem;
    }
</style>

<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-start flex-wrap mb-4">
                <div class="mb-3">
                    <h1 class="stage-title">{{ $stage->Poste }}</h1>
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <p class="text-muted mb-0">
                            <i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $stage->Localisation }}
                        </p>
                        <p class="text-muted mb-0">
                            <i class="fas fa-calendar-alt text-primary me-1"></i> À partir du {{ $stage->Date_Début }}
                        </p>
                        <p class="text-muted mb-0">
                            <i class="fas fa-clock text-info me-1"></i> {{ $stage->Durée }} mois
                        </p>
                    </div>
                </div>
                
                @auth
                    @if(auth()->user()->role === 'stagiaire')
                        @if(!auth()->user()->hasAppliedTo($stage->id))
                            <a href="{{ route('stages.postuler', $stage) }}" class="btn btn-primary px-4">
                                <i class="fas fa-paper-plane me-2"></i>Postuler
                            </a>
                        @else
                            <button class="btn btn-success px-4" disabled>
                                <i class="fas fa-check me-2"></i>Déjà postulé
                            </button>
                        @endif
                    @else
                        <button class="btn btn-secondary px-4" disabled>
                            <i class="fas fa-info-circle me-2"></i>Réservé aux stagiaires
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-4">
                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter pour postuler
                    </a>
                @endauth
            </div>

            <hr>

            <!-- Section Détails du poste -->
<div class="mb-4">
    <h2 class="section-title">Détails du stage</h2>
    <div class="row g-3">
        <!-- Colonne gauche -->
        <div class="col-md-6">
            <div class="detail-card">
                <div class="detail-icon bg-primary">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <h5 class="detail-label">Type</h5>
                    <p class="detail-value">Stage académique</p>
                </div>
            </div>

            <div class="detail-card">
                <div class="detail-icon bg-info">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h5 class="detail-label">Durée</h5>
                    <p class="detail-value">6 mois</p>
                </div>
            </div>
        </div>

        <!-- Colonne droite -->
        <div class="col-md-6">
            <div class="detail-card">
                <div class="detail-icon bg-success">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div>
                    <h5 class="detail-label">Période</h5>
                    <p class="detail-value">Juin - Décembre 2025</p>
                </div>
            </div>

            <div class="detail-card">
                <div class="detail-icon bg-secondary">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <h5 class="detail-label">Localisation</h5>
                    <p class="detail-value">{{ $stage->Localisation }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .detail-card {
        background: white;
        border-radius: 10px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-left: 4px solid #3498db;
    }
    
    .detail-card:hover {
        background-color: #f8f9fa;
    }
    
    .detail-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.25rem;
        color: white;
        font-size: 1.1rem;
    }
    
    .detail-label {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 0.25rem;
        font-size: 0.95rem;
    }
    
    .detail-value {
        color: #34495e;
        margin-bottom: 0;
        font-size: 1rem;
    }
    
    .bg-primary { background-color: #3498db; }
    .bg-info { background-color: #17a2b8; }
    .bg-success { background-color: #2ecc71; }
    .bg-secondary { background-color: #7f8c8d; }
</style>
            <!-- Section Mission -->
            <div class="mb-4">
                <h2 class="section-title">Mission</h2>
                <div class="ps-3">
                    <p>En tant que <strong>{{ $stage->Poste }}</strong>, vos principales missions seront :</p>

                    <ul class="responsibilities-list mb-3">
                        <li>Rédiger la documentation technique, en particulier le dossier de conception.</li>
                        <li>Développer des applications Low-Code efficaces et durables.</li>
                        <li>Respecter les bonnes pratiques et le planning établi.</li>
                        <li>Soutenir les équipes pendant les phases de tests et déploiements.</li>
                        <li>Surveiller les applications en production et proposer des évolutions.</li>
                        <li>Participer aux réunions d'avancement et rendre compte régulièrement.</li>
                        <li>Collaborer avec les différentes équipes métiers pour comprendre les besoins.</li>
                    </ul>

                    <p>Ce stage vous offrira l'opportunité de :</p>
                    <ul class="responsibilities-list">
                        <li>Travailler sur des projets concrets avec un impact réel.</li>
                        <li>Acquérir une expérience professionnelle significative.</li>
                        <li>Développer vos compétences techniques et relationnelles.</li>
                        <li>Bénéficier d'un encadrement personnalisé par un tuteur expérimenté.</li>
                    </ul>
                </div>
            </div>

            <!-- Section Profil recherché -->
            <div class="mb-4">
                <h2 class="section-title">Profil recherché</h2>
                <div class="ps-3">
                    <div class="detail-item">
                        <span class="detail-label">Formation :</span>
                        <span class="detail-value">{{ $stage->Formation_Requis }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Compétences techniques :</span>
                        <div class="tech-skills">
                            @foreach(explode(',', $stage->Compétences_Techniques) as $skill)
                                <span class="skill-badge">{{ trim($skill) }}</span>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Compétences comportementales :</span>
                        <div class="soft-skills">
                            @foreach(explode(',', $stage->Compétences_Comportementales) as $skill)
                                <span class="soft-skill-badge">{{ trim($skill) }}</span>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Langues requises :</span>
                        <span class="detail-value">{{ $stage->Langues }}</span>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Expérience souhaitée :</span>
                        <span class="detail-value">{{ $stage->Expérience }}</span>
                    </div>
                </div>
            </div>

            <!-- Section Avantages -->
            <div class="mb-4">
                <h2 class="section-title">Avantages</h2>
                <div class="ps-3">
                    <ul class="responsibilities-list">
                        <li>Environnement de travail dynamique et innovant</li>
                        <li>Accompagnement personnalisé par un tuteur expérimenté</li>
                        <li>Possibilité de télétravail partiel selon les besoins</li>
                        <li>Accès à des formations et ressources professionnelles</li>
                        <li>Bureau équipé avec matériel performant</li>
                        <li>Tickets restaurant ou remboursement des frais de déjeuner</li>
                        <li>Remboursement partiel des transports</li>
                    </ul>
                </div>
            </div>

            <!-- Section Processus de recrutement -->
            <div class="mb-4">
                <h2 class="section-title">Processus de recrutement</h2>
                <div class="ps-3">
                    <ol class="process-steps">
                        <li class="mb-2"><strong>Dépôt de candidature :</strong> Via notre plateforme avant le {{ $stage->Date_Limite }}</li>
                        <li class="mb-2"><strong>Pré-sélection :</strong> Analyse des CV et lettres de motivation</li>
                        <li class="mb-2"><strong>Entretien téléphonique :</strong> Pour les candidats retenus</li>
                        <li class="mb-2"><strong>Entretien technique :</strong> En présentiel ou visioconférence</li>
                        <li><strong>Réponse :</strong> Sous 15 jours après le dernier entretien</li>
                    </ol>
                </div>
            </div>

            <!-- Bouton Postuler en bas de page -->
            <div class="text-center mt-4">
                @auth
                    @if(auth()->user()->role === 'stagiaire')
                        @if(!auth()->user()->hasAppliedTo($stage->id))
                            <a href="{{ route('stages.postuler', $stage) }}" class="btn btn-primary px-4">
                                <i class="fas fa-paper-plane me-2"></i>Postuler maintenant
                            </a>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-4">
                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter pour postuler
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection