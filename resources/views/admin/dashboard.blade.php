@extends('layouts.app')

@section('title', 'Tableau de Bord Admin')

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
    
    .admin-dashboard {
        background-color: #f5f7fa;
        min-height: 100vh;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 2rem 1.5rem;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: var(--shadow);
        border: none;
        text-align: center;
        border-bottom: 4px solid transparent;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .stat-card.primary {
        border-bottom-color: var(--primary-color);
    }
    
    .stat-card.success {
        border-bottom-color: var(--secondary-color);
    }
    
    .stat-card.warning {
        border-bottom-color: #f39c12;
    }
    
    .stat-card.info {
        border-bottom-color: #17a2b8;
    }
    
    .stat-card.secondary {
        border-bottom-color: #7f8c8d;
    }
    
    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
        display: inline-block;
    }
    
    .stat-icon.primary {
        color: var(--primary-color);
    }
    
    .stat-icon.success {
        color: var(--secondary-color);
    }
    
    .stat-icon.warning {
        color: #f39c12;
    }
    
    .stat-icon.info {
        color: #17a2b8;
    }
    
    .stat-icon.secondary {
        color: #7f8c8d;
    }
    
    .stat-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--dark-color);
    }
    
    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: var(--text-color);
    }
    
    .stat-btn {
        border-radius: 50px;
        font-weight: 500;
        padding: 0.5rem 1.5rem;
        transition: all 0.3s ease;
    }
    
    .welcome-section {
        background: white;
        border-radius: 12px;
        padding: 2.5rem;
        margin-top: 2rem;
        box-shadow: var(--shadow);
        border-left: 4px solid var(--primary-color);
    }
    
    .welcome-title {
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 1.5rem;
        position: relative;
    }
    
    .welcome-title:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 4px;
        background: var(--secondary-color);
    }
    
    .alert-admin {
        border-left: 4px solid var(--primary-color);
        background-color: rgba(52, 152, 219, 0.1);
    }
    
    @media (max-width: 768px) {
        .stat-value {
            font-size: 2rem;
        }
        
        .welcome-section {
            padding: 1.5rem;
        }
    }
</style>

<section class="admin-dashboard py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Carte Candidatures -->
            <div class="col-md-4 col-lg-3">
                <div class="stat-card primary">
                    <div class="stat-icon primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" viewBox="0 0 16 16" class="bi bi-people-fill">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                            <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816C7.527 9.458 8.324 9 9 9c.676 0 1.473.458 2.064 1.28.32.247.603.522.846.816.714.862 1.09 1.894 1.09 2.904 0 .572-.078 1.13-.216 1.646l-.03.077c-.029.07-.058.137-.088.2a3.5 3.5 0 0 1-.644.863c-.232.22-.466.396-.712.519a5.01 5.01 0 0 1-1.36.377c-.306.038-.618.038-.924 0a5.01 5.01 0 0 1-1.36-.377 6.238 6.238 0 0 1-.712-.519 3.5 3.5 0 0 1-.644-.863 1.9 1.9 0 0 1-.088-.2l-.03-.077A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816C7.527 9.458 8.324 9 9 9c.676 0 1.473.458 2.064 1.28.32.247.603.522.846.816.714.862 1.09 1.894 1.09 2.904 0 .572-.078 1.13-.216 1.646l-.03.077c-.029.07-.058.137-.088.2a3.5 3.5 0 0 1-.644.863c-.232.22-.466.396-.712.519a5.01 5.01 0 0 1-1.36.377c-.306.038-.618.038-.924 0a5.01 5.01 0 0 1-1.36-.377 6.238 6.238 0 0 1-.712-.519 3.5 3.5 0 0 1-.644-.863 1.9 1.9 0 0 1-.088-.2l-.03-.077z"/>
                        </svg>
                    </div>
                    <h3 class="stat-title">Candidatures</h3>
                    <p class="stat-value">{{ $usersCount ?? '0' }}</p>
                    <a href="{{ route('demande_stages.index') }}" class="btn btn-outline-primary stat-btn">Voir liste</a>
                </div>
            </div>
          
            <!-- Carte Demandes de Stage -->
            <div class="col-md-4 col-lg-3">
                <div class="stat-card success">
                    <div class="stat-icon success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" viewBox="0 0 16 16" class="bi bi-file-earmark-text">
                            <path d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5z"/>
                            <path d="M9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.5L9.5 0zM14 4.5V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5L14 4.5z"/>
                        </svg>
                    </div>
                    <h3 class="stat-title">Demandes</h3>
                    <p class="stat-value">{{ $demandeStagesCount ?? '0' }}</p>
                    <a href="{{ route('admin.demandes-sans-stage.index') }}" class="btn btn-outline-success stat-btn">Gérer</a>
                </div>
            </div>

            <!-- Carte Stages -->
            <div class="col-md-4 col-lg-3">
                <div class="stat-card warning">
                    <div class="stat-icon warning">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" viewBox="0 0 16 16" class="bi bi-briefcase">
                            <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5zm1.886 6.914L15 7.151V12.5a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5V7.15l6.614 1.764a1.5 1.5 0 0 0 .772 0zM1.5 4h13a.5.5 0 0 1 .5.5v1.616L8.129 7.948a.5.5 0 0 1-.258 0L1 6.116V4.5a.5.5 0 0 1 .5-.5z"/>
                        </svg>
                    </div>
                    <h3 class="stat-title">Stages</h3>
                    <p class="stat-value">{{ $stagesCount ?? '0' }}</p>
                    <a href="{{ route('admin.stages.show-all') }}" class="btn btn-outline-warning stat-btn">Voir offres</a>
                </div>
            </div>

            <!-- Carte Stagiaires -->
            <div class="col-md-4 col-lg-3">
                <div class="stat-card secondary">
                    <div class="stat-icon secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" viewBox="0 0 16 16" class="bi bi-person-badge">
                            <path d="M6.5 2a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1h-3zM11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                            <path d="M4.5 0A2.5 2.5 0 0 0 2 2.5V14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2.5A2.5 2.5 0 0 0 11.5 0h-7zM3 2.5A1.5 1.5 0 0 1 4.5 1h7A1.5 1.5 0 0 1 13 2.5v10.795a4.2 4.2 0 0 0-.776-.492C11.392 12.387 10.063 12 8 12s-3.392.387-4.224.803a4.2 4.2 0 0 0-.776.492V2.5z"/>
                        </svg>
                    </div>
                    <h3 class="stat-title">Stagiaires</h3>
                    <p class="stat-value">{{ $stagiaireCount ?? '0' }}</p>
                    <a href="{{ route('stagiaires.index') }}" class="btn btn-outline-secondary stat-btn">Voir liste</a>
                </div>
            </div>
        </div>

        <!-- Section Bienvenue -->
        <div class="welcome-section mt-5">
            <h2 class="welcome-title">Bienvenue sur votre tableau de bord</h2>
            <p class="lead mb-4">Vous êtes connecté en tant qu'administrateur du système.</p>
            
            <div class="alert alert-admin alert-dismissible fade show">
                <div class="d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16" class="bi bi-info-circle-fill flex-shrink-0 me-2">
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                    </svg>
                    <div>
                        <h5 class="alert-heading">Actions requises</h5>
                        <p class="mb-0">Vous avez <strong>{{ $demandeStagesCount ?? '0' }} demandes de stage</strong> en attente de traitement.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection