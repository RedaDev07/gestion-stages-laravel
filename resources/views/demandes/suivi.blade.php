@extends('layouts.app')

@section('title', 'Suivi des demandes')

@section('content')
<style>
    /* Styles cohérents avec la page d'accueil */
    .request-tracker-section {
        padding: 3rem 0;
        background-color: #f8f9fa;
        min-height: 70vh;
    }
    
    .request-tracker-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #2c3e50;
        position: relative;
        display: inline-block;
    }
    
    .request-tracker-title:after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 4px;
        background: #27ae60;
    }
    
    .request-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }
    
    .request-table thead {
        background: linear-gradient(135deg, #3498db 0%, #2ecc71 100%);
        color: white;
    }
    
    .request-table th {
        padding: 1rem;
        font-weight: 600;
        text-align: left;
    }
    
    .request-table td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #eaecef;
    }
    
    .request-table tr:last-child td {
        border-bottom: none;
    }
    
    .request-table tr:hover {
        background-color: #f8f9fa;
    }
    
    .status-pending {
        color: #f39c12;
        font-weight: 500;
    }
    
    .status-approved {
        color: #2ecc71;
        font-weight: 500;
    }
    
    .status-rejected {
        color: #e74c3c;
        font-weight: 500;
    }
    
    .no-requests {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .no-requests-icon {
        font-size: 3rem;
        color: #bdc3c7;
        margin-bottom: 1rem;
    }
    
    .pagination {
        justify-content: center;
    }
    
    .page-item.active .page-link {
        background-color: #2ecc71;
        border-color: #2ecc71;
    }
    
    .page-link {
        color: #2c3e50;
    }
    
    .page-link:hover {
        color: #2ecc71;
    }
</style>

<section class="request-tracker-section">
    <div class="container">
        <h1 class="request-tracker-title">Suivi des demandes de stage</h1>
        
        @if($demandes->count())
            <div class="request-table">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Poste</th>
                            <th>Date de postuler</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($demandes as $demande)
                            <tr>
                                <td>
                                    @if($demande->stage)
                                        {{ $demande->stage->Poste ?? 'Non précisé' }}
                                    @else
                                        {{ $demande->domaine ?? 'Non précisé' }}
                                    @endif
                                </td>
                                <td>{{ $demande->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if($demande->statut == 'en attente')
                                        <span class="status-pending">
                                            <i class="fas fa-clock me-1"></i> En attente
                                        </span>
                                    @elseif($demande->statut == 'acceptée')
                                        <span class="status-approved">
                                            <i class="fas fa-check-circle me-1"></i> Acceptée
                                        </span>
                                    @elseif($demande->statut == 'refusée')
                                        <span class="status-rejected">
                                            <i class="fas fa-times-circle me-1"></i> Refusée
                                        </span>
                                    @else
                                        {{ ucfirst($demande->statut) }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{ $demandes->links() }} <!-- Pagination -->
        @else
            <div class="no-requests">
                <div class="no-requests-icon">
                    <i class="far fa-folder-open"></i>
                </div>
                <h3>Aucune demande trouvée</h3>
                <p class="text-muted">Vous n'avez soumis aucune demande de stage pour le moment.</p>
                <a href="{{ route('stages.index') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-search me-1"></i> Voir les offres de stage
                </a>
            </div>
        @endif
    </div>
</section>
@endsection