@extends('layouts.app')

@section('title', 'Demande de Stage')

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
    
    .form-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 2.5rem;
        border-radius: 0.5rem 0.5rem 0 0;
    }
    
    .form-card {
        border: none;
        box-shadow: var(--shadow);
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    .form-body {
        padding: 2.5rem;
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.75rem;
    }
    
    .section-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--secondary-color);
    }
    
    .form-floating>label {
        padding: 1rem 1.25rem;
        color: #7f8c8d;
    }
    
    .form-control, .form-select {
        padding: 1rem 1.25rem;
        border-radius: 0.5rem;
        border: 1px solid #e0e0e0;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.15);
    }
    
    .file-upload {
        cursor: pointer;
        transition: all 0.3s;
        background-color: #f8f9fa;
        border: 2px dashed #dee2e6;
        padding: 1.5rem;
        text-align: center;
        border-radius: 0.5rem;
    }
    
    .file-upload:hover {
        border-color: var(--primary-color) !important;
        background-color: #e9f0ff;
    }
    
    .file-upload input[type="file"] {
        display: none;
    }
    
    .file-name {
        font-size: 0.875rem;
        margin-top: 0.5rem;
        color: #6c757d;
    }
    
    .btn-submit {
        background-color: var(--secondary-color);
        border: none;
        color: white;
        padding: 1rem 2rem;
        font-size: 1.1rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        font-weight: 600;
        box-shadow: var(--shadow);
    }
    
    .btn-submit:hover {
        background-color: #27ae60;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .form-check-input:checked {
        background-color: var(--secondary-color);
        border-color: var(--secondary-color);
    }
    
    .form-check-label {
        color: var(--text-color);
    }
    
    .iti {
        width: 100%;
    }
    
    .invalid-feedback {
        color: var(--accent-color);
    }
</style>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="card form-card">
        <div class="form-header text-center">
          <h2 class="mb-3">Formulaire de Candidature</h2>
          <p class="mb-0">Veuillez remplir le formulaire pour soumettre votre candidature</p>
        </div>
        
        <div class="form-body">
          <form id="candidature-form" action="{{ route('demande.stage.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Section Informations Personnelles -->
            <div class="mb-5">
              <h4 class="section-title">Informations personnelles</h4>
              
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
                    <input type="email" class="form-control" id="confirm-email" placeholder=" " required>
                    <label for="confirm-email">Confirmez votre e-mail*</label>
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
                    <div class="invalid-feedback" id="phone-error">Veuillez fournir un numéro de téléphone valide</div>
                  </div>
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

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" name="poste" class="form-control" />
                    <label for="domaine">Poste de stage*</label>
                  </div>
                </div>
              </div>
            </div>

            <!-- Section Documents -->
            <div class="mb-5">
              <h4 class="section-title">Documents requis</h4>
              
              <div class="row g-4">
                <div class="col-md-6">
                  <label class="form-label">CV*</label>
                  <div class="file-upload">
                    <label for="cv-upload" class="d-block fw-medium mb-2">
                      <i class="fas fa-cloud-upload-alt fs-3" style="color: var(--primary-color);"></i><br>
                      Choisissez un fichier ou déposez-le ici
                    </label>
                    <input type="file" id="cv-upload" name="cv" accept=".pdf,.doc,.docx,.txt" required>
                    <div class="file-name small mt-2 text-muted" id="cv-file-name">Aucun fichier sélectionné</div>
                  </div>
                  <small class="text-muted">Formats acceptés: PDF, DOC, DOCX (max 10MB)</small>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Lettre de motivation*</label>
                  <div class="file-upload">
                    <label for="lettre-upload" class="d-block fw-medium mb-2">
                      <i class="fas fa-cloud-upload-alt fs-3" style="color: var(--primary-color);"></i><br>
                      Choisissez un fichier ou déposez-le ici
                    </label>
                    <input type="file" id="lettre-upload" name="lettre" accept=".pdf,.doc,.docx,.txt" required>
                    <div class="file-name small mt-2 text-muted" id="lettre-file-name">Aucun fichier sélectionné</div>
                  </div>
                  <small class="text-muted">Formats acceptés: PDF, DOC, DOCX (max 10MB)</small>
                </div>
              </div>
            </div>

            <!-- Section Message -->
            <div class="mb-4">
              <h4 class="section-title">Message complémentaire</h4>
              
              <div class="form-floating">
                <textarea class="form-control" id="message" name="message" style="height: 120px" placeholder=" "></textarea>
                <label for="message">Message pour l'équipe de recrutement</label>
              </div>
            </div>

            <!-- Validation -->
            <div class="form-check my-4">
              <input class="form-check-input" type="checkbox" id="privacy-policy" required>
              <label class="form-check-label" for="privacy-policy">
                J'accepte le traitement de mes données pour ma candidature de stage
              </label>
            </div>

            <!-- Bouton de soumission -->
            <div class="d-grid mt-4">
              <button type="submit" class="btn btn-submit">
                <i class="fas fa-paper-plane me-2"></i>Envoyer ma candidature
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