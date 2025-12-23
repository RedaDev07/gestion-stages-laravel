@extends('layouts.app')

@section('title', 'Modifier une offre de stage')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Modifier l'offre de stage
                    </h4>
                </div>
                
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.stages.update', $stage->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="Poste" class="form-label">Poste *</label>
                            <input type="text" class="form-control @error('Poste') is-invalid @enderror" 
                                   id="Poste" name="Poste" value="{{ old('Poste', $stage->Poste) }}" required>
                            @error('Poste')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Localisation" class="form-label">Localisation *</label>
                            <select class="form-select @error('Localisation') is-invalid @enderror" 
                                    id="Localisation" name="Localisation" required>
                                <option value="" disabled>Sélectionnez une localisation</option>
                                <option value="Oujda, Maroc" {{ old('Localisation', $stage->Localisation) == 'Oujda, Maroc' ? 'selected' : '' }}>
                                    Oujda, Maroc
                                </option>
                                <option value="Casablanca, Maroc" {{ old('Localisation', $stage->Localisation) == 'Casablanca, Maroc' ? 'selected' : '' }}>
                                    Casablanca, Maroc
                                </option>
                                <option value="Paris, France" {{ old('Localisation', $stage->Localisation) == 'Paris, France' ? 'selected' : '' }}>
                                    Paris, France
                                </option>
                                <option value="Autre" {{ $isCustomLocation ? 'selected' : '' }}>
                                    Autre (préciser)
                                </option>
                            </select>
                            @error('Localisation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3" id="customLocationField" style="{{ $isCustomLocation ? 'display:block;' : 'display:none;' }}">
                            <label for="CustomLocalisation" class="form-label">Précisez la localisation *</label>
                            <input type="text" class="form-control @error('CustomLocalisation') is-invalid @enderror" 
                                   id="CustomLocalisation" name="CustomLocalisation"
                                   value="{{ $isCustomLocation ? old('CustomLocalisation', $stage->Localisation) : '' }}">
                            @error('CustomLocalisation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Date_Annonce" class="form-label">Date d'annonce</label>
                            <input type="date" class="form-control @error('Date_Annonce') is-invalid @enderror" 
                                   id="Date_Annonce" name="Date_Annonce"
                                   value="{{ $stage->Date_Annonce }}">
                            @error('Date_Annonce')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Compétences_Techniques" class="form-label">Compétences Techniques</label>
                            <textarea class="form-control @error('Compétences_Techniques') is-invalid @enderror" 
                                      id="Compétences_Techniques" name="Compétences_Techniques" rows="3">{{ old('Compétences_Techniques', $stage->Compétences_Techniques) }}</textarea>
                            @error('Compétences_Techniques')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Compétences_Comportementales" class="form-label">Compétences Comportementales</label>
                            <textarea class="form-control @error('Compétences_Comportementales') is-invalid @enderror" 
                                      id="Compétences_Comportementales" name="Compétences_Comportementales" rows="3">{{ old('Compétences_Comportementales', $stage->Compétences_Comportementales) }}</textarea>
                            @error('Compétences_Comportementales')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Conditions" class="form-label">Conditions</label>
                            <textarea class="form-control @error('Conditions') is-invalid @enderror" 
                                      id="Conditions" name="Conditions" rows="3">{{ old('Conditions', $stage->Conditions) }}</textarea>
                            @error('Conditions')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Date_Début" class="form-label">Date de début</label>
                            <input type="date" class="form-control @error('Date_Début') is-invalid @enderror" 
                                   id="Date_Début" name="Date_Début"
                                   value="{{ $stage->Date_Début }}">
                            @error('Date_Début')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="Date_Fin" class="form-label">Date de fin</label>
                            <input type="date" class="form-control @error('Date_Fin') is-invalid @enderror" 
                                   id="Date_Fin" name="Date_Fin"
                                   value="{{ $stage->Date_Fin }}">
                            @error('Date_Fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="submit" class="btn btn-primary me-md-2">
                                <i class="fas fa-save me-1"></i> Enregistrer
                            </button>
                            <a href="{{ route('stages.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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

    // Initialisation au chargement de la page
    if (locationSelect.value === 'Autre') {
        customLocationField.style.display = 'block';
        customLocationInput.setAttribute('required', 'required');
    }
});
</script>
@endsection
@endsection