@extends('layouts.app')

@section('title', 'Toutes les offres de stage')

@section('content')
<style>
    .stage-container {
        background-color: #f8f9fa;
        padding: 2rem;
        border-radius: 10px;
    }
    
    .stage-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #eaecef;
    }
    
    .stage-title {
        color: #2c3e50;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
    }
    
    .stage-title i {
        margin-right: 0.75rem;
        color: #3498db;
    }
    
    .btn-add-stage {
        background-color: #2ecc71;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }
    
    .btn-add-stage:hover {
        background-color: #27ae60;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .btn-add-stage i {
        margin-right: 0.5rem;
    }
    
    .stage-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    
    .stage-table {
        margin-bottom: 0;
    }
    
    .stage-table thead {
        background: linear-gradient(135deg, #3498db 0%, #2ecc71 100%);
        color: white;
    }
    
    .stage-table th {
        padding: 1rem;
        font-weight: 600;
        border: none;
    }
    
    .stage-table td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #eaecef;
    }
    
    .stage-table tr:last-child td {
        border-bottom: none;
    }
    
    .stage-table tr:hover {
        background-color: rgba(52, 152, 219, 0.05);
    }
    
    .action-btns {
        display: flex;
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
    
    .no-data {
        color: #7f8c8d;
        font-style: italic;
        padding: 2rem;
        text-align: center;
    }
    
    .pagination {
        justify-content: center;
    }
    
    .page-item.active .page-link {
        background-color: #3498db;
        border-color: #3498db;
    }
    
    .page-link {
        color: #3498db;
    }
    
    @media (max-width: 768px) {
        .stage-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .action-btns {
            flex-wrap: wrap;
        }
    }
</style>

<div class="container py-4">
    <div class="stage-container">
        <div class="stage-header">
            <h2 class="stage-title"><i class="fas fa-table"></i>Toutes les offres de stage</h2>
            <a href="{{ route('admin.stages.create') }}" class="btn btn-add-stage">
                <i class="fas fa-plus-circle"></i> Ajouter un nouveau stage
            </a>
        </div>

        <div class="card stage-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table stage-table">
                        <thead>
                            <tr>
                                <th>Poste</th>
                                <th>Localisation</th>
                                <th>Date Annonce</th>
                                <th>Comp. Techniques</th>
                                <th>Comp. Comportementales</th>
                                <th>Conditions</th>
                                <th>Date Début</th>
                                <th>Date Fin</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stages as $stage)
                                <tr>
                                    <td>{{ $stage->Poste }}</td>
                                    <td>{{ $stage->Localisation }}</td>
                                    <td>{{ $stage->Date_Annonce ? \Carbon\Carbon::parse($stage->Date_Annonce)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ Str::limit($stage->Compétences_Techniques, 30) }}</td>
                                    <td>{{ Str::limit($stage->Compétences_Comportementales, 30) }}</td>
                                    <td>{{ Str::limit($stage->Conditions, 30) }}</td>
                                    <td>{{ $stage->Date_Début ? \Carbon\Carbon::parse($stage->Date_Début)->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $stage->Date_Fin ? \Carbon\Carbon::parse($stage->Date_Fin)->format('d/m/Y') : '-' }}</td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="{{ route('admin.stages.show', $stage->id) }}" class="btn btn-action btn-outline-primary" title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.stages.edit', $stage->id) }}" class="btn btn-action btn-outline-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.stages.destroy', $stage->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-action btn-outline-danger delete-btn" title="Supprimer">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="no-data">Aucune offre de stage disponible</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4 px-4 pb-3">
                    {{ $stages->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation avant suppression
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette offre de stage ?')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection