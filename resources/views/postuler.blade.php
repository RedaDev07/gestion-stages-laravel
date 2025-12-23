<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulaire de Candidature</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
  <!-- intl-tel-input -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"/>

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
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: var(--text-color);
      background-color: #f8f9fa;
    }
    
    .job-header {
      background: linear-gradient(135deg, rgba(52, 152, 219, 0.1) 0%, rgba(46, 204, 113, 0.1) 100%);
      padding: 2rem;
      border-radius: 10px;
      margin-bottom: 2rem;
      box-shadow: var(--shadow);
    }
    
    .job-title {
      color: var(--dark-color);
      font-weight: 700;
      margin-bottom: 0.5rem;
    }
    
    .job-location {
      color: #7f8c8d;
      font-size: 1.1rem;
    }
    
    .form-container {
      background: white;
      padding: 2.5rem;
      border-radius: 10px;
      box-shadow: var(--shadow);
      margin-bottom: 3rem;
    }
    
    .form-title {
      color: var(--dark-color);
      font-weight: 700;
      margin-bottom: 1.5rem;
      position: relative;
      display: inline-block;
    }
    
    .form-title:after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 60px;
      height: 4px;
      background: var(--secondary-color);
    }
    
    .form-label {
      font-weight: 500;
      color: var(--dark-color);
      margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
      padding: 0.75rem 1rem;
      border: 1px solid #eaecef;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
    }
    
    .file-upload {
      border: 2px dashed #d1d7dc;
      padding: 1.5rem;
      text-align: center;
      cursor: pointer;
      border-radius: 8px;
      transition: all 0.3s ease;
      background-color: #f8f9fa;
    }
    
    .file-upload:hover {
      border-color: var(--primary-color);
      background-color: rgba(52, 152, 219, 0.05);
    }
    
    .file-upload input[type="file"] {
      display: none;
    }
    
    .file-name {
      font-size: 0.9rem;
    }
    
    .error {
      color: var(--accent-color);
      font-size: 0.875rem;
      margin-top: 0.25rem;
      display: none;
    }
    
    .country-info {
      font-size: 0.875rem;
      color: #7f8c8d;
      margin-bottom: 0.25rem;
    }
    
    .btn-submit {
      background-color: var(--secondary-color);
      border: none;
      padding: 0.75rem 1.5rem;
      font-size: 1.1rem;
      font-weight: 600;
      border-radius: 8px;
      transition: all 0.3s ease;
      width: 100%;
      margin-top: 1rem;
    }
    
    .btn-submit:hover {
      background-color: #27ae60;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .section-divider {
      border-top: 1px solid #eaecef;
      margin: 2rem 0;
    }
    
    .documents-title {
      color: var(--primary-color);
      font-weight: 600;
      margin-bottom: 1.5rem;
      position: relative;
      padding-bottom: 0.75rem;
    }
    
    .documents-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 40px;
      height: 3px;
      background: var(--primary-color);
    }
    
    .form-check-input:checked {
      background-color: var(--secondary-color);
      border-color: var(--secondary-color);
    }
    
    @media (max-width: 768px) {
      .form-container {
        padding: 1.5rem;
      }
      
      .job-header {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="job-header">
    <div class="text-end">
      <h1 class="job-title">{{ $stage->Poste }}</h1>
      <p class="job-location"><i class="bi bi-geo-alt-fill"></i> {{ $stage->Localisation }}</p>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="form-container">
        <h2 class="form-title text-center mb-4">Formulaire de Candidature</h2>
        <p class="text-center mb-4">Veuillez remplir le formulaire pour soumettre votre candidature.</p>

        <form id="candidature-form" action="{{ route('stages.postuler.store', $stage) }}" method="POST" enctype="multipart/form-data">
          @csrf

          <h5 class="mb-3">Informations personnelles</h5>
          
          <div class="row g-3">
            <div class="col-md-6">
              <label for="first-name" class="form-label">Prénom*</label>
              <input type="text" class="form-control" id="first-name" name="first_name" required>
            </div>
            <div class="col-md-6">
              <label for="last-name" class="form-label">Nom*</label>
              <input type="text" class="form-control" id="last-name" name="last_name" required>
            </div>
          </div>

          <div class="row g-3 mt-2">
            <div class="col-md-6">
              <label for="cin" class="form-label">CIN*</label>
              <input type="text" class="form-control" id="cin" name="cin" required>
            </div>
            <div class="col-md-6">
              <label for="city" class="form-label">Ville*</label>
              <input type="text" class="form-control" id="city" name="city" required>
            </div>
          </div>

          <div class="row g-3 mt-2">
            <div class="col-md-6">
              <label for="email" class="form-label">E-mail*</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="col-md-6">
              <label for="confirm-email" class="form-label">Confirmez votre e-mail*</label>
              <input type="email" class="form-control" id="confirm-email" required>
            </div>
          </div>

          <!-- Téléphone -->
          <div class="mt-3">
            <label for="phone" class="form-label">Numéro de téléphone*</label>
            <div class="country-info" id="country-name">Pays détecté</div>
            <div class="error" id="error-message">Numéro de téléphone invalide</div>
            <input id="phone" type="tel" name="phone" class="form-control" required>
          </div>

          <!-- Dates -->
          <div class="row g-3 mt-2">
            <div class="col-md-6">
              <label for="date_debut" class="form-label">Date de début*</label>
              <input type="date" class="form-control" id="date_debut" name="date_debut" required>
            </div>
            <div class="col-md-6">
              <label for="date_fin" class="form-label">Date de fin*</label>
              <input type="date" class="form-control" id="date_fin" name="date_fin" required>
            </div>
          </div>

          <div class="section-divider"></div>

          <!-- Documents -->
          <h5 class="documents-title">Documents requis</h5>
          
          <div class="row g-4">
            <div class="col-md-6">
              <label class="form-label">CV*</label>
              <div class="file-upload">
                <label for="cv-upload" class="d-block fw-medium mb-2">
                  <i class="bi bi-cloud-arrow-up fs-3 text-primary"></i><br>
                  Choisissez un fichier ou déposez-le ici
                </label>
                <input type="file" id="cv-upload" name="cv" accept=".pdf,.doc,.docx" required>
                <div class="file-name small mt-2 text-muted" id="cv-file-name">Aucun fichier sélectionné</div>
              </div>
              <small class="text-muted">Formats acceptés: PDF, DOC, DOCX (max 10MB)</small>
            </div>

            <div class="col-md-6">
              <label class="form-label">Lettre de motivation*</label>
              <div class="file-upload">
                <label for="lettre-upload" class="d-block fw-medium mb-2">
                  <i class="bi bi-cloud-arrow-up fs-3 text-primary"></i><br>
                  Choisissez un fichier ou déposez-le ici
                </label>
                <input type="file" id="lettre-upload" name="lettre" accept=".pdf,.doc,.docx" required>
                <div class="file-name small mt-2 text-muted" id="lettre-file-name">Aucun fichier sélectionné</div>
              </div>
              <small class="text-muted">Formats acceptés: PDF, DOC, DOCX (max 10MB)</small>
            </div>
          </div>

          <div class="mt-4">
            <label for="message" class="form-label">Message pour l'équipe de recrutement</label>
            <textarea class="form-control" id="message" name="message" rows="3" placeholder="Facultatif"></textarea>
          </div>

          <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" id="privacy-policy" required>
            <label class="form-check-label" for="privacy-policy">
              J'accepte le traitement de mes données pour ma candidature de stage
            </label>
          </div>

          <button type="submit" class="btn btn-submit mt-4">
            <i class="bi bi-send-fill me-2"></i> Envoyer ma candidature
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.0/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>

<script>
  // Gestion du téléphone international
  const phoneInputField = document.querySelector("#phone");
  const errorMsg = document.getElementById("error-message");
  const countryNameDisplay = document.getElementById("country-name");

  function getIp(callback) {
    fetch("https://ipinfo.io/json?token=YOUR_TOKEN_HERE")
      .then(res => res.json())
      .then(data => callback(data.country))
      .catch(() => callback("fr"));
  }

  const phoneInput = window.intlTelInput(phoneInputField, {
    initialCountry: "auto",
    geoIpLookup: getIp,
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    preferredCountries: ['fr', 'ma', 'be', 'ch', 'ca'],
    separateDialCode: true,
  });

  function updateCountryInfo() {
    const countryData = phoneInput.getSelectedCountryData();
    countryNameDisplay.textContent = countryData.name;
  }

  phoneInputField.addEventListener("countrychange", updateCountryInfo);
  window.addEventListener("load", () => setTimeout(updateCountryInfo, 500));

  // Validation du formulaire
  const form = document.getElementById("candidature-form");
  form.addEventListener("submit", function (e) {
    if (!phoneInput.isValidNumber()) {
      errorMsg.style.display = "block";
      phoneInputField.focus();
      e.preventDefault();
      return;
    }

    errorMsg.style.display = "none";
    phoneInputField.value = phoneInput.getNumber();
  });

  // Affichage des noms de fichiers
  document.getElementById('cv-upload').addEventListener('change', function(e) {
    const fileName = e.target.files[0] ? e.target.files[0].name : 'Aucun fichier sélectionné';
    document.getElementById('cv-file-name').textContent = fileName;
  });

  document.getElementById('lettre-upload').addEventListener('change', function(e) {
    const fileName = e.target.files[0] ? e.target.files[0].name : 'Aucun fichier sélectionné';
    document.getElementById('lettre-file-name').textContent = fileName;
  });

  // Validation des emails
  const email = document.getElementById('email');
  const confirmEmail = document.getElementById('confirm-email');

  function validateEmails() {
    if (email.value !== confirmEmail.value) {
      confirmEmail.setCustomValidity("Les adresses e-mail ne correspondent pas");
    } else {
      confirmEmail.setCustomValidity('');
    }
  }

  email.addEventListener('change', validateEmails);
  confirmEmail.addEventListener('keyup', validateEmails);
</script>

</body>
</html>