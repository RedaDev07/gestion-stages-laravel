@extends('layouts.app')

@section('content')
<style>
    .services-container {
        background-color: #f8f9fa;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .services-title {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.5rem;
    }
    
    .services-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: #2ecc71;
    }
    
    .services-table {
        background-color: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    
    .services-table thead {
        background: linear-gradient(135deg, #3498db 0%, #2ecc71 100%);
        color: white;
    }
    
    .services-table th {
        padding: 1rem;
        font-weight: 600;
    }
    
    .services-table td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #eaecef;
    }
    
    .services-table tr:last-child td {
        border-bottom: none;
    }
    
    .services-table tr:hover {
        background-color: #f8f9fa;
    }
    
    .btn-add-service {
        background-color: #2ecc71;
        border: none;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        border-radius: 50px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .btn-add-service:hover {
        background-color: #27ae60;
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }
</style>

<div class="container py-4">
    <div class="services-container">
        <a href="{{ route('services.create') }}" class="btn btn-add-service mb-4">
            <i class="fas fa-plus-circle me-1"></i> Ajouter un nouveau service
        </a>
        
        <h1 class="services-title">Liste des Services</h1>

        <table class="table services-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Encadrant</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                    <tr>
                        <td>{{ $service->id }}</td>
                        <td>{{ $service->nom_service }}</td>
                        <td>{{ $service->responsable }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection