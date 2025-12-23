<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes sans stage attribué</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .table td, .table th {
            vertical-align: middle;
            text-align: center;
        }
        .table td:last-child {
            white-space: nowrap;
        }
        /* Style spécifique pour la section Détails */
    .bg-light {
        background-color: #f8f9fa !important;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #3498db;
    }

    .bg-light .row {
        padding: 15px;
    }

    .bg-light strong {
        color: #2c3e50;
        font-weight: 600;
    }

    .bg-light .badge {
        font-weight: 500;
        padding: 5px 10px;
    }

    .bg-light .btn-outline-primary {
        border-radius: 20px;
        padding: 3px 12px;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }

    .bg-light .btn-outline-primary:hover {
        background-color: #3498db;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(52, 152, 219, 0.2);
    }

    .bg-light .bi {
        margin-right: 5px;
    }

    /* Style spécifique pour le message */
    .message-container {
        padding: 10px;
        background: white;
        border-radius: 5px;
        border: 1px solid #dee2e6;
        margin-top: 5px;
    }
    
    .message-content {
        max-height: 120px;
        overflow-y: auto;
        padding: 8px;
        background: #f8f9fa;
        border-radius: 4px;
        border-left: 3px solid #3498db;
        word-wrap: break-word;
        white-space: pre-wrap;
        font-size: 0.9rem;
    }
    
    .message-content::-webkit-scrollbar {
        width: 5px;
    }
    
    .message-content::-webkit-scrollbar-thumb {
        background: #3498db;
        border-radius: 3px;
    }

    /* Animation pour l'affichage des détails */
    .collapse.show {
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Amélioration du bouton Détails */
    .toggle-details {
        transition: all 0.3s ease;
    }

    .toggle-details:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Demandes sans stage attribué</h3>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour au tableau de bord
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($demandeStages->isEmpty())
            <div class="alert alert-info" role="alert">
                Aucune demande sans stage attribué trouvée.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Prénom</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Date de soumission</th>
                            <th>Détails</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($demandeStages as $demande)
                            <tr>
                                <td>{{ $demande->first_name }}</td>
                                <td>{{ $demande->last_name }}</td>
                                <td>{{ $demande->email }}</td>
                                <td>{{ $demande->telephone }}</td>
                                <td>{{ $demande->date_soumission }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary toggle-details" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#details-{{ $demande->id }}"
                                            aria-expanded="false"
                                            aria-controls="details-{{ $demande->id }}">
                                        <i class="bi bi-eye"></i> Détails
                                    </button>
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <form action="{{ route('demande-stages.accept', $demande->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-check-circle"></i> Accepter
                                            </button>
                                        </form>
                                        <form action="{{ route('demande-stages.reject', $demande->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-x-circle"></i> Rejeter
                                            </button>
                                        </form>
                                        <button class="btn btn-sm btn-info send-email-btn" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#emailModal"
                                                data-email="{{ $demande->email }}"
                                                data-name="{{ $demande->first_name }} {{ $demande->last_name }}"
                                                data-id="{{ $demande->id }}">
                                            <i class="bi bi-envelope"></i> Email
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="collapse" id="details-{{ $demande->id }}">
    <td colspan="7">
        <div class="p-3 bg-light">
            <div class="row">
                <div class="col-md-6">
                    <strong>CIN:</strong> {{ $demande->cin }}<br>
                    <strong>Ville:</strong> {{ $demande->city }}<br>
                    <strong>Domaine:</strong> {{ $demande->domaine ?? 'N/A' }}<br>
                    <strong>Statut:</strong> 
                    <span class="badge bg-warning text-dark">
                        {{ $demande->statut }}
                    </span>
                </div>
                <div class="col-md-6">
                    <strong>Message:</strong>
                    <div class="message-container">
                        <div class="message-content">
                            {{ $demande->message ?? 'Aucun message' }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <strong>Lettre de Motivation:</strong> 
                <a href="{{ asset($demande->lettre_de_motivation) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-file-earmark-text"></i> Voir
                </a>
                <strong class="ms-3">CV:</strong> 
                <a href="{{ asset($demande->CV) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-file-earmark-person"></i> Voir
                </a>
            </div>
        </div>
    </td>
</tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $demandeStages->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Email -->

    <div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
<form action="{{ route('admin.envoyer.email', ['id' => $demande->id]) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-success">
        <i class="fas fa-envelope"></i> Envoyer l'email d'information
    </button>
</form>


            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle details button text
        document.querySelectorAll('.toggle-details').forEach(button => {
            button.addEventListener('click', function() {
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                this.innerHTML = isExpanded 
                    ? '<i class="bi bi-eye"></i> Détails' 
                    : '<i class="bi bi-eye-slash"></i> Masquer';
            });
        });

        // Confirmation avant acceptation/rejet
        document.querySelectorAll('.btn-success, .btn-danger').forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm(this.classList.contains('btn-success') 
                    ? 'Êtes-vous sûr de vouloir accepter cette demande ?' 
                    : 'Êtes-vous sûr de vouloir rejeter cette demande ?')) {
                    e.preventDefault();
                }
            });
        });

        // Configuration du modal email
        document.querySelectorAll('.send-email-btn').forEach(button => {
            button.addEventListener('click', function() {
                const email = this.getAttribute('data-email');
                const name = this.getAttribute('data-name');
                const id = this.getAttribute('data-id');
                
                document.getElementById('recipient').value = `${name} <${email}>`;
                document.getElementById('demande_stage_id').value = id;
            });
        });
    </script>
</body>
</html>