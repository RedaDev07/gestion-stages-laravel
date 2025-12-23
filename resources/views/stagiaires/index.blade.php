@extends('layouts.app')

@section('title', 'Liste des Stagiaires')

@section('content')
<style>
    .stagiaires-container {
        background-color: #f8f9fa;
        padding: 2rem;
        border-radius: 10px;
    }
    
    .card-header-custom {
        background: linear-gradient(135deg, #3498db 0%, #2ecc71 100%);
        color: white;
        padding: 1.25rem 1.5rem;
        border-radius: 10px 10px 0 0 !important;
    }
    
    .card-title {
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
    }
    
    .card-title i {
        margin-right: 0.75rem;
    }
    
    .btn-add-stagiaire {
        background-color: #2ecc71;
        border: none;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .btn-add-stagiaire:hover {
        background-color: #27ae60;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .btn-add-stagiaire i {
        margin-right: 0.5rem;
    }
    
    .table-custom {
        background-color: white;
        border-radius: 0 0 10px 10px;
        overflow: hidden;
    }
    
    .table-custom thead {
        background-color: #2c3e50;
        color: white;
    }
    
    .table-custom th {
        padding: 1rem;
        font-weight: 500;
        vertical-align: middle;
    }
    
    .table-custom td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #eaecef;
    }
    
    .table-custom tr:last-child td {
        border-bottom: none;
    }
    
    .table-custom tr:hover {
        background-color: rgba(52, 152, 219, 0.05);
    }
    
    .badge-affecte {
        background-color: #2ecc71;
        color: white;
        padding: 0.35rem 0.65rem;
        border-radius: 50px;
        font-size: 0.85rem;
    }
    
    .badge-na {
        background-color: #95a5a6;
        color: white;
        padding: 0.35rem 0.65rem;
        border-radius: 50px;
        font-size: 0.85rem;
    }
    
    .action-form {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-action {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    
    .btn-action:hover {
        transform: scale(1.1);
    }
    
    .form-select-custom {
        min-width: 180px;
        border-radius: 6px;
        border: 1px solid #eaecef;
        padding: 0.375rem 0.75rem;
    }
    
    .no-data {
        color: #7f8c8d;
        font-style: italic;
        padding: 2rem;
        text-align: center;
    }
    
    @media (max-width: 768px) {
        .table-custom {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }
        
        .action-form {
            flex-wrap: wrap;
        }
        
        .form-select-custom {
            min-width: 100%;
        }
    }
</style>

<div class="container py-4">
    <div class="stagiaires-container">
        <a href="{{ route('stagiaires.create') }}" class="btn btn-add-stagiaire">
            <i class="fas fa-plus me-1"></i> Ajouter un stagiaire
        </a>
        
        <div class="card shadow-sm">
            <div class="card-header card-header-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><i class="fas fa-users"></i> Liste des Stagiaires</h4>
                </div>
            </div>
            
            <div class="card-body p-0">
                @if(session('success'))
                    <div class="alert alert-success m-3">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    </div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Nom Complet</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Date Soumission</th>
                                <th>Stage</th>
                                <th>Service</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stagiaires as $stagiaire)
                                <tr>
                                    <td>{{ $stagiaire->first_name }} {{ $stagiaire->last_name }}</td>
                                    <td>{{ $stagiaire->email }}</td>
                                    <td>{{ $stagiaire->telephone }}</td>
                                    
                                    <td>{{ $stagiaire->date_soumission }}</td>
                                    <td>
                                        @if($stagiaire->stage)
                                            {{ $stagiaire->stage->Poste }}
                                        @else
                                            <span class="badge-na">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($stagiaire->service)
                                            <div class="d-flex align-items-center">
                                                <span class="badge-affecte">{{ $stagiaire->service->nom_service }}</span>
                                                <form action="{{ route('stagiaires.desaffecter', $stagiaire->id) }}" method="POST" class="ms-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn-action btn-outline-warning" title="Désaffecter">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <form action="{{ route('stagiaires.affecter', $stagiaire->id) }}" method="POST" class="action-form">
                                                @csrf
                                                <select name="service_id" class="form-select-custom" required>
                                                    <option value="">Choisir service</option>
                                                    @foreach($services as $service)
                                                        <option value="{{ $service->id }}">{{ $service->nom_service }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn-action btn-outline-success" title="Affecter">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="no-data">
                                        <i class="fas fa-info-circle me-2"></i> Aucun stagiaire trouvé
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection