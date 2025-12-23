@extends('layouts.app')

@section('title', 'Demande de Stage')

@section('content')
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card shadow-lg border-0 rounded-lg">
        <div class="card-header bg-primary text-white">
          <h2 class="text-center mb-0">Ajouter un stagiaire</h2>
          <p class="text-center mb-0">Veuillez remplir le formulaire pour Ajouter un stagiaire</p>
        </div>
        
        <div class="card-body p-5">
          <form id="candidature-form" action="{{ route('stagiaires.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Section Informations Personnelles -->
            <div class="mb-5">
              <h4 class="text-primary mb-4 pb-2 border-bottom">Informations personnelles</h4>
              
              <div class="row g-4">
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="first-name" name="first_name" placeholder=" " required>
                    <label for="first-name">Prénom*</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="last-name" name="last_name" placeholder=" " required>
                    <label for="last-name">Nom*</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="cin" name="cin" placeholder=" " required>
                    <label for="cin">CIN*</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="email" class="form-control" id="email" name="email" placeholder=" " required>
                    <label for="email">E-mail*</label>
                  </div>
                </div>

       

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="city" name="city" placeholder=" " required>
                    <label for="city">Ville*</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="tel" id="phone" name="phone" class="form-control" required>
                    <label for="phone">Numéro de téléphone*</label>
                  </div>
                  <div class="invalid-feedback" id="phone-error">Veuillez fournir un numéro de téléphone valide</div>
                </div>

         

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="date" class="form-control" id="date_debut" name="date_debut" placeholder=" " required>
                    <label for="date_debut">Date de début*</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="date" class="form-control" id="date_fin" name="date_fin" placeholder=" " required>
                    <label for="date_fin">Date de fin*</label>
                  </div>
                </div>
              </div>
            </div>
                   
                </div>

            <!-- Section Poste et Service -->
            <div class="mb-5">
              <h4 class="text-primary mb-4 pb-2 border-bottom">Poste et Service</h4>
              
              <div class="row g-4">
                <div class="col-md-6">
                  <div class="form-floating">
                    <select class="form-select @error('stage_id') is-invalid @enderror" 
                            id="stage_id" name="stage_id" required>
                        <option value="">-- Sélectionnez un poste --</option>
                        @foreach($stages as $stage)
                            <option value="{{ $stage->id }}" {{ old('stage_id') == $stage->id ? 'selected' : '' }}>
                                {{ $stage->Poste }}
                            </option>
                        @endforeach
                    </select>
                    <label for="stage_id">Poste de stage*</label>
                    @error('stage_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <select class="form-select @error('service_id') is-invalid @enderror" 
                            id="service_id" name="service_id">
                        <option value="">-- Sélectionnez un service --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->nom_service }}
                            </option>
                        @endforeach
                    </select>
                    <label for="service_id">Service d'affectation</label>
                    @error('service_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <!-- Section Documents -->
         

            <!-- Section Message -->

            <div class="form-check my-4">
              <input class="form-check-input" type="checkbox" id="privacy-policy" required>
              <label class="form-check-label" for="privacy-policy">
                J'accepte le traitement de mes données pour ma candidature de stage
              </label>
            </div>

            <!-- Bouton de soumission -->
            <div class="d-grid mt-4">
              <button type="submit" class="btn btn-primary btn-lg py-3">
                <i class="bi bi-send-fill me-2"></i>Envoyer 
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

<style>
  .file-upload {
    cursor: pointer;
    transition: all 0.3s;
    background-color: #f8f9fa;
  }
  .file-upload:hover {
    border-color: #0d6efd !important;
    background-color: #e9f0ff;
  }
  .file-upload input[type="file"] {
    display: none;
  }
  .error {
    display: none;
  }
  .card {
    border: none;
  }
  .form-floating>label {
    padding: 1rem 1.25rem;
  }
  .form-control, .form-select {
    padding: 1rem 1.25rem;
    border-radius: 0.5rem;
  }
  .form-control:focus, .form-select:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
  }
  .iti {
    width: 100%;
  }
  .iti--allow-dropdown .iti__flag-container, .iti--separate-dial-code .iti__flag-container {
    right: auto;
    left: 0;
  }
  .iti__selected-flag {
    padding: 0 16px;
  }
  .form-floating>.iti {
    height: calc(3.5rem + 2px);
    line-height: 1.25;
  }
  .form-floating>.iti+.iti__selected-flag {
    padding-top: 1.625rem;
  }
  .form-floating>.iti~label {
    opacity: .65;
    transform: scale(.85) translateY(-0.5rem) translateX(4rem);
  }
  .iti__flag-container {
    height: 100%;
  }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>

<script>
  // Initialisation du sélecteur de pays avec drapeaux
  const phoneInput = document.querySelector("#phone");
  const errorMsg = document.getElementById("phone-error");

  const iti = window.intlTelInput(phoneInput, {
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    separateDialCode: true,
    initialCountry: "fr",
    preferredCountries: ['fr', 'us', 'gb', 'de', 'es', 'it'],
    customContainer: "form-floating",
    hiddenInput: "full_phone",
    nationalMode: false
  });

  // Validation du numéro
  phoneInput.addEventListener('blur', function() {
    if (phoneInput.value.trim()) {
      if (iti.isValidNumber()) {
        phoneInput.classList.remove('is-invalid');
        errorMsg.style.display = "none";
      } else {
        phoneInput.classList.add('is-invalid');
        errorMsg.style.display = "block";
      }
    }
  });

  // Validation avant soumission
  document.getElementById('candidature-form').addEventListener('submit', function(e) {
    if (phoneInput.value.trim() && !iti.isValidNumber()) {
      e.preventDefault();
      phoneInput.classList.add('is-invalid');
      errorMsg.style.display = "block";
      phoneInput.focus();
    } else if (iti.isValidNumber()) {
      // Stocke le numéro complet dans un champ caché si nécessaire
      const hiddenInput = document.createElement('input');
      hiddenInput.type = 'hidden';
      hiddenInput.name = 'full_phone';
      hiddenInput.value = iti.getNumber();
      this.appendChild(hiddenInput);
    }
  });

  // Gestion des fichiers
  ['cv-upload', 'lettre-upload'].forEach(id => {
    document.getElementById(id).addEventListener('change', function(e) {
      const fileName = e.target.files[0]?.name || 'Aucun fichier sélectionné';
      document.getElementById(`${id}-name`).textContent = fileName;
    });
  });

  // Drag and drop
  function setupFileDrop(containerId, inputId) {
    const container = document.querySelector(`#${containerId}`);
    const input = document.querySelector(`#${inputId}`);
    const fileName = document.querySelector(`#${inputId}-name`);

    ['dragover', 'dragenter'].forEach(event => {
      container.addEventListener(event, (e) => {
        e.preventDefault();
        container.classList.add('border-primary');
        container.style.backgroundColor = '#e9f0ff';
      });
    });

    ['dragleave', 'dragend'].forEach(event => {
      container.addEventListener(event, () => {
        container.classList.remove('border-primary');
        container.style.backgroundColor = '';
      });
    });

    container.addEventListener('drop', (e) => {
      e.preventDefault();
      container.classList.remove('border-primary');
      container.style.backgroundColor = '';
      
      if (e.dataTransfer.files.length) {
        input.files = e.dataTransfer.files;
        fileName.textContent = e.dataTransfer.files[0].name;
      }
    });
  }

  setupFileDrop('cv-upload', 'cv-upload');
  setupFileDrop('lettre-upload', 'lettre-upload');
</script>
@endpush