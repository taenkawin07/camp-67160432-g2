@extends('layouts.app')

@section('content')
<div class="card">
    <div class="row g-0">
        <div class="col-md-4">
            <img src="{{ $pokedex->image_url }}" class="img-fluid rounded-start" alt="{{ $pokedex->name }}">
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h2 class="card-title">{{ $pokedex->name }}</h2>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <p><strong>Type:</strong> {{ $pokedex->type }}</p>
                        <p><strong>Species:</strong> {{ $pokedex->species }}</p>
                        <p><strong>Height:</strong> {{ $pokedex->height }} cm</p>
                        <p><strong>Weight:</strong> {{ $pokedex->weight }} kg</p>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <p><strong>HP:</strong> {{ $pokedex->hp }}</p>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" style="width: {{ min($pokedex->hp, 100) }}%">
                                    {{ $pokedex->hp }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <p><strong>Attack:</strong> {{ $pokedex->attack }}</p>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-danger" style="width: {{ min($pokedex->attack, 100) }}%">
                                    {{ $pokedex->attack }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <p><strong>Defense:</strong> {{ $pokedex->defense }}</p>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-info" style="width: {{ min($pokedex->defense, 100) }}%">
                                    {{ $pokedex->defense }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('pokedex.edit', $pokedex->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('pokedex.destroy', $pokedex->id) }}" method="POST" 
                          class="d-inline" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                    <a href="{{ route('pokedex.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
                
                <div class="mt-4 text-muted">
                    <small>Created: {{ $pokedex->created_at->format('d/m/Y H:i') }}</small><br>
                    <small>Last Updated: {{ $pokedex->updated_at->format('d/m/Y H:i') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection