@extends('layouts.app')

@section('title', 'Ajouter une offre de stage')

@section('content')
<style>
    .form-container {
        background-color: #f8f9fa;
        padding: 2rem;
        border-radius: 10px;
    }
    
    .form-header {
        color: #2c3e50;
        font-weight: 700;
        padding: 1rem 0;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #3498db;
        display: flex;
        align-items: center;
    }
    
    .form-header i {
        margin-right: 0.75rem;
        color: #3498db;
    }
    
    .form-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .form-label {
        font-weight: 500;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
        padding: 0.75rem 1rem;
        border: 1px solid #eaecef;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
    }
    
    textarea.form-control {
        min-height: 120px;
    }
    
    .btn-submit {
        background-color: #2ecc71;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-submit:hover {
        background-color: #27ae60;
        transform: translateY(-2px);
    }
    
    .btn-cancel {
        background-color: #95a5a6;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-cancel:hover {
        background-color: #7f8c8d;
    }
    
    .required-field::after {
        content: " *";
        color: #e74c3c;
    }
    
    @media (max-width: 768px) {
        .form-container {
            padding: 1.5rem;
        }
        
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .btn-submit, .btn-cancel {
            width: 100%;
        }
    }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="form-container">
                <div class="form-header">
                    <i class="fas fa-plus-circle"></i>Ajouter une nouvelle offre de stage
                </div>
                
                <div class="card form-card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.stages.store') }}">
                            @csrf

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="Poste" class="form-label required-field">Poste</label>
                                    <input type="text" class="form-control" id="Poste" name="Poste" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="Localisation" class="form-label required-field">Localisation</label>
                                    <select class="form-select" id="Localisation" name="Localisation" required>
                                        <option value="" disabled selected>Sélectionnez une localisation</option>
                                        <option value="Oujda, Maroc">Oujda, Maroc</option>
                                        <option value="Casablanca, Maroc">Casablanca, Maroc</option>
                                        <option value="Paris, France">Paris, France</option>
                                        <option value="Autre">Autre (préciser)</option>
                                    </select>
                                </div>

                                <div class="col-md-12" id="customLocationField" style="display:none;">
                                    <label for="CustomLocalisation" class="form-label required-field">Précisez la localisation</label>
                                    <input type="text" class="form-control" id="CustomLocalisation" name="CustomLocalisation">
                                </div>

                                <div class="col-md-6">
                                    <label for="Date_Annonce" class="form-label">Date d'annonce</label>
                                    <input type="date" class="form-control" id="Date_Annonce" name="Date_Annonce">
                                </div>

                                <div class="col-md-6">
                                    <label for="Date_Début" class="form-label">Date de début</label>
                                    <input type="date" class="form-control" id="Date_Début" name="Date_Début">
                                </div>

                                <div class="col-md-6">
                                    <label for="Date_Fin" class="form-label">Date de fin</label>
                                    <input type="date" class="form-control" id="Date_Fin" name="Date_Fin">
                                </div>

                                <div class="col-md-12">
                                    <label for="Compétences_Techniques" class="form-label">Compétences Techniques</label>
                                    <textarea class="form-control" id="Compétences_Techniques" name="Compétences_Techniques" rows="3"></textarea>
                                </div>

                                <div class="col-md-12">
                                    <label for="Compétences_Comportementales" class="form-label">Compétences Comportementales</label>
                                    <textarea class="form-control" id="Compétences_Comportementales" name="Compétences_Comportementales" rows="3"></textarea>
                                </div>

                                <div class="col-md-12">
                                    <label for="Conditions" class="form-label">Conditions</label>
                                    <textarea class="form-control" id="Conditions" name="Conditions" rows="3"></textarea>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="d-flex gap-3 btn-group">
                                        <button type="submit" class="btn btn-submit">
                                            <i class="fas fa-save me-1"></i> Ajouter l'offre
                                        </button>
                                        <a href="{{ route('stages.index') }}" class="btn btn-cancel">
                                            <i class="fas fa-times me-1"></i> Annuler
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la localisation personnalisée
    const locationSelect = document.getElementById('Localisation');
    const customLocationField = document.getElementById('customLocationField');
    const customLocationInput = document.getElementById('CustomLocalisation');

    locationSelect.addEventListener('change', function() {
        if (this.value === 'Autre') {
            customLocationField.style.display = 'block';
            customLocationInput.setAttribute('required', 'required');
        } else {
            customLocationField.style.display = 'none';
            customLocationInput.removeAttribute('required');
        }
    });

    // Validation des dates
    const dateDebut = document.getElementById('Date_Début');
    const dateFin = document.getElementById('Date_Fin');

    if (dateDebut && dateFin) {
        dateDebut.addEventListener('change', function() {
            if (dateFin.value && new Date(this.value) > new Date(dateFin.value)) {
                alert('La date de début doit être antérieure à la date de fin');
                this.value = '';
            }
        });

        dateFin.addEventListener('change', function() {
            if (dateDebut.value && new Date(this.value) < new Date(dateDebut.value)) {
                alert('La date de fin doit être postérieure à la date de début');
                this.value = '';
            }
        });
    }
});
</script>
@endsection