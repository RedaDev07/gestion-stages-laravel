@extends('layouts.app')

@section('title', 'Modifier le service')

@section('content')
    <h1>Modifier le service</h1>

    <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="nom_service">Nom du service</label>
            <input type="text" class="form-control" id="nom_service" name="nom_service" value="{{ $service->nom_service }}" required>
        </div>

        <div class="form-group">
            <label for="responsable">Responsable</label>
            <input type="text" class="form-control" id="responsable" name="responsable" value="{{ $service->responsable }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection