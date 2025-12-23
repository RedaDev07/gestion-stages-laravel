@extends('layouts.app')

@section('title', 'Contact')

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
    
    .contact-container {
        max-width: 800px;
        margin: 2rem auto;
        padding: 2rem;
        background-color: white;
        border-radius: 10px;
        box-shadow: var(--shadow);
    }
    
    .contact-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .contact-title {
        font-size: 2.2rem;
        color: var(--dark-color);
        margin-bottom: 1rem;
        font-weight: 700;
    }
    
    .contact-subtitle {
        color: #7f8c8d;
        font-size: 1.1rem;
    }
    
    .contact-form .form-label {
        font-weight: 500;
        color: var(--dark-color);
    }
    
    .contact-form .form-control {
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #ddd;
        transition: all 0.3s ease;
    }
    
    .contact-form .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
    }
    
    .btn-submit {
        background-color: var(--primary-color);
        border: none;
        padding: 12px 30px;
        font-weight: 500;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
    
    .btn-submit:hover {
        background-color: #2980b9;
        transform: translateY(-2px);
    }
    
    .contact-info {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid #eee;
    }
    
    .info-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }
    
    .info-icon {
        background-color: rgba(52, 152, 219, 0.1);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: var(--primary-color);
        font-size: 1.2rem;
    }
    
    .info-content h4 {
        margin-bottom: 0.3rem;
        color: var(--dark-color);
    }
    
    .info-content p {
        color: var(--text-color);
        margin-bottom: 0;
    }
    
    .alert-success {
        background-color: rgba(46, 204, 113, 0.15);
        color: #27ae60;
        border-color: rgba(46, 204, 113, 0.3);
    }
    
    @media (max-width: 768px) {
        .contact-container {
            padding: 1.5rem;
        }
        
        .contact-title {
            font-size: 1.8rem;
        }
    }
</style>

<div class="contact-container">
    <div class="contact-header">
        <h1 class="contact-title">Contactez-nous</h1>
        <p class="contact-subtitle">Nous sommes à votre écoute pour répondre à toutes vos questions</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST"  class="contact-form">
        @csrf
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Adresse e-mail <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="subject" class="form-label">Sujet <span class="text-danger">*</span></label>
            <select class="form-select @error('subject') is-invalid @enderror" id="subject" name="subject" required>
                <option value="" disabled selected>Sélectionnez un sujet</option>
                <option value="Demande d'information" {{ old('subject') == "Demande d'information" ? 'selected' : '' }}>Demande d'information</option>
                <option value="Support technique" {{ old('subject') == "Support technique" ? 'selected' : '' }}>Support technique</option>
                <option value="Partenariat" {{ old('subject') == "Partenariat" ? 'selected' : '' }}>Partenariat</option>
                <option value="Autre" {{ old('subject') == "Autre" ? 'selected' : '' }}>Autre</option>
            </select>
            @error('subject')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
            <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
            @error('message')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4 form-check">
            <input type="checkbox" class="form-check-input @error('consent') is-invalid @enderror" id="consent" name="consent" required>
            <label class="form-check-label" for="consent">J'accepte que mes informations soient utilisées pour répondre à ma demande <span class="text-danger">*</span></label>
            @error('consent')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary btn-submit">
                <i class="fas fa-paper-plane me-2"></i> Envoyer le message
            </button>
        </div>
    </form>

    <div class="contact-info">
        <div class="row">
            <div class="col-md-4">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-content">
                        <h4>Adresse</h4>
                        <p>123 Rue de l'Exemple<br>75000 Paris, France</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="info-content">
                        <h4>Téléphone</h4>
                        <p>+33 1 23 45 67 89<br>Lun-Ven, 9h-18h</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p>contact@example.com<br>support@example.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection