@extends('layouts.app')

@section('title', 'Créer un service')

@section('content')
<style>
    .service-form-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 2rem;
        background-color: #f8f9fa;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .service-form-title {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 3px solid #3498db;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        font-weight: 500;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .form-control {
        padding: 0.75rem 1rem;
        border: 1px solid #eaecef;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    .btn-submit {
        background-color: #3498db;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-submit:hover {
        background-color: #2980b9;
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
    
    .btn-group {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }
    
    @media (max-width: 768px) {
        .service-form-container {
            padding: 1.5rem;
        }
        
        .btn-group {
            flex-direction: column;
        }
    }
</style>

<div class="container py-4">
    <div class="service-form-container">
        <h1 class="service-form-title">Créer un nouveau service</h1>
        
        <form action="{{ route('services.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="nom_service" class="form-label">Nom du service *</label>
                <input type="text" class="form-control" id="nom_service" name="nom_service" required>
            </div>

            <div class="form-group">
                <label for="responsable" class="form-label">Responsable *</label>
                <input type="text" class="form-control" id="responsable" name="responsable" required>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-submit">Créer le service</button>
                <a href="{{ route('services.index') }}" class="btn btn-cancel">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection