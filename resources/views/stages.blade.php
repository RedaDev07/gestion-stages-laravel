@extends('layouts.app')

@section('title', 'Offres de Stage')

@section('content')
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
    
    .search-section {
        background: linear-gradient(135deg, rgba(52, 152, 219, 0.9) 0%, rgba(46, 204, 113, 0.8) 100%);
        padding: 3rem 0;
        margin-bottom: 3rem;
        color: white;
    }
    
    .search-container {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .search-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }
    
    .search-subtitle {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }
    
    .search-form .input-group {
        box-shadow: var(--shadow);
    }
    
    .search-form input {
        border: none;
        padding: 15px 20px;
        font-size: 1.1rem;
    }
    
    .search-form button {
        background-color: var(--dark-color);
        border: none;
        padding: 0 25px;
        font-weight: 600;
    }
    
    .search-form button:hover {
        background-color: #1a252f;
    }
    
    .offer-card {
        border: none;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
        border-left: 4px solid var(--secondary-color);
    }
    
    .offer-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .offer-card .card-body {
        padding: 1.5rem;
    }
    
    .offer-title {
        font-size: 1.4rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }
    
    .offer-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 1rem;
    }
    
    .offer-meta-item {
        display: flex;
        align-items: center;
        color: #7f8c8d;
        font-size: 0.9rem;
    }
    
    .offer-meta-item i {
        margin-right: 5px;
        color: var(--secondary-color);
    }
    
    .offer-company {
        font-weight: 500;
        color: var(--primary-color);
    }
    
    .offer-description {
        color: var(--text-color);
        margin-bottom: 1.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .offer-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid #eee;
    }
    
    .offer-date {
        font-size: 0.85rem;
        color: #95a5a6;
    }
    
    .btn-details {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-details:hover {
        background-color: #2980b9;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .no-results {
        text-align: center;
        padding: 3rem;
        background-color: white;
        border-radius: 10px;
        box-shadow: var(--shadow);
    }
    
    .no-results-icon {
        font-size: 3rem;
        color: #bdc3c7;
        margin-bottom: 1rem;
    }
    
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 3rem;
    }
    
    .pagination .page-item.active .page-link {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    .pagination .page-link {
        color: var(--primary-color);
        margin: 0 5px;
        border-radius: 5px;
    }
    
    .filter-section {
        background-color: white;
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
    }
    
    .filter-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--light-color);
    }
    
    .filter-group {
        margin-bottom: 1.5rem;
    }
    
    .filter-group-title {
        font-size: 0.95rem;
        font-weight: 500;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }
    
    .filter-options {
        list-style: none;
        padding-left: 0;
    }
    
    .filter-options li {
        margin-bottom: 0.3rem;
    }
    
    .filter-options a {
        color: #7f8c8d;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.2s;
    }
    
    .filter-options a:hover, .filter-options a.active {
        color: var(--primary-color);
        font-weight: 500;
    }
    
    .btn-apply-filters {
        background-color: var(--secondary-color);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 5px;
        font-weight: 500;
        width: 100%;
        transition: all 0.3s ease;
    }
    
    .btn-apply-filters:hover {
        background-color: #27ae60;
    }
</style>

<!-- Hero Search Section -->
<section class="search-section">
    <div class="container search-container">
        <h1 class="search-title">Trouvez le stage parfait</h1>
        <p class="search-subtitle">Parcourez nos offres de stage et trouvez l'opportunité qui correspond à vos compétences et aspirations professionnelles.</p>
        
        <form action="{{ route('stages.index') }}" method="GET" class="search-form">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Rechercher par poste, entreprise ou mots-clés..." value="{{ request('search') }}">
                <button class="btn" type="submit">Rechercher</button>
            </div>
        </form>
    </div>
</section>

<div class="container">
    <div class="row">
        <!-- Filters Column -->
        <div class="col-md-3">
            <div class="filter-section">
                <h3 class="filter-title">Filtrer les résultats</h3>
                
                <div class="filter-group">
                    <h4 class="filter-group-title">Localisation</h4>
                    <ul class="filter-options">
                        <li><a href="#" class="active">Toutes les régions</a></li>
                        <li><a href="#">Île-de-France</a></li>
                        <li><a href="#">Auvergne-Rhône-Alpes</a></li>
                        <li><a href="#">Nouvelle-Aquitaine</a></li>
                        <li><a href="#">Hauts-de-France</a></li>
                        <li><a href="#">Provence-Alpes-Côte d'Azur</a></li>
                    </ul>
                </div>
                
                <div class="filter-group">
                    <h4 class="filter-group-title">Domaine</h4>
                    <ul class="filter-options">
                        <li><a href="#" class="active">Tous les domaines</a></li>
                        <li><a href="#">Informatique</a></li>
                        <li><a href="#">Marketing</a></li>
                        <li><a href="#">Finance</a></li>
                        <li><a href="#">Ressources Humaines</a></li>
                        <li><a href="#">Ingénierie</a></li>
                    </ul>
                </div>
                
                <div class="filter-group">
                    <h4 class="filter-group-title">Durée</h4>
                    <ul class="filter-options">
                        <li><a href="#" class="active">Toutes durées</a></li>
                        <li><a href="#">1-2 mois</a></li>
                        <li><a href="#">3-4 mois</a></li>
                        <li><a href="#">5-6 mois</a></li>
                        <li><a href="#">6 mois et plus</a></li>
                    </ul>
                </div>
                
                <button class="btn-apply-filters">Appliquer les filtres</button>
            </div>
        </div>
        
        <!-- Offers Column -->
        <div class="col-md-9">
            <div class="row">
                @forelse ($stages as $s)
                    <div class="col-12">
                        <div class="offer-card">
                            <div class="card-body">
                                <h3 class="offer-title">{{ $s->Poste }}</h3>
                                
                                <div class="offer-meta">
                                    <span class="offer-meta-item">
                                        <i class="fas fa-building"></i>
                                        <span class="offer-company">{{ $s->Entreprise }}</span>
                                    </span>
                                    <span class="offer-meta-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        {{ $s->Localisation }}
                                    </span>
                                    <span class="offer-meta-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        {{ date('d/m/Y', strtotime($s->Date_Annonce)) }}
                                    </span>
                                </div>
                                
                                <p class="offer-description">
                                    {{-- Vous pouvez ajouter une description ici si disponible --}}
                                    Opportunité passionnante pour un stagiaire motivé souhaitant acquérir de l'expérience dans le domaine {{ $s->Domaine }}.
                                </p>
                                
                                <div class="offer-footer">
                                    <span class="offer-date">
                                        Publiée le {{ date('d/m/Y', strtotime($s->Date_Annonce)) }}
                                    </span>
                                    <a href="{{ route('stages.show', $s->id) }}" class="btn-details">
                                        Voir détails <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="no-results">
                            <div class="no-results-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h3>Aucun stage disponible</h3>
                            <p class="text-muted">Nous n'avons trouvé aucun stage correspondant à vos critères.</p>
                            <a href="{{ route('stages.index') }}" class="btn btn-primary mt-3">
                                Réinitialiser les filtres
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination -->
            @if($stages->hasPages())
                <div class="pagination-container">
                    {{ $stages->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- CTA Section -->
<section class="section text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); margin-top: 4rem;">
    <div class="container text-center">
        <h2 class="mb-4">Vous représentez une entreprise ?</h2>
        <p class="lead mb-5">Publiez vos offres de stage et trouvez les talents de demain.</p>
        
    </div><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Recherche d'offres de stage (auto AJAX)</title>
<style>
  body { font-family: Arial, sans-serif; margin: 20px; }
  .filter-form input {
    padding: 8px;
    margin-right: 10px;
    width: 200px;
  }
  .offer-card {
    border: 1px solid #ddd;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 6px;
  }
</style>
</head>
<body>

<h1>Recherche d'offres de stage</h1>

<form id="filterForm" class="filter-form" onsubmit="return false;">
  <input type="text" name="poste" id="poste" placeholder="Poste recherché" autocomplete="off" />
  <input type="text" name="localisation" id="localisation" placeholder="Localisation" autocomplete="off" />
</form>

<div id="results">
  <!-- Les résultats chargés ici -->
</div>



</body>
</html>

</section>
@endsection