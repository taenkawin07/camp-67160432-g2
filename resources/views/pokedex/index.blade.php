@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Pokedex Management</h1>
    <a href="{{ route('pokedex.create') }}" class="btn btn-primary">Add New Pokemon</a>
</div>

<div class="row">
    @foreach($pokemons as $pokemon)
    <div class="col-md-4 mb-4">
        <div class="card pokemon-card">
            <img src="{{ $pokemon->image_url }}" class="card-img-top" alt="{{ $pokemon->name }}" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title">{{ $pokemon->name }}</h5>
                <p class="card-text">
                    <strong>Type:</strong> {{ $pokemon->type }}<br>
                    <strong>Species:</strong> {{ $pokemon->species }}<br>
                    <strong>Height:</strong> {{ $pokemon->height }} cm<br>
                    <strong>Weight:</strong> {{ $pokemon->weight }} kg
                </p>
                
                <div class="mb-3">
                    <small><strong>HP:</strong></small>
                    <div class="progress stats-bar">
                        <div class="progress-bar bg-success" style="width: {{ min($pokemon->hp, 100) }}%"></div>
                    </div>
                    <small><strong>Attack:</strong></small>
                    <div class="progress stats-bar">
                        <div class="progress-bar bg-danger" style="width: {{ min($pokemon->attack, 100) }}%"></div>
                    </div>
                    <small><strong>Defense:</strong></small>
                    <div class="progress stats-bar">
                        <div class="progress-bar bg-info" style="width: {{ min($pokemon->defense, 100) }}%"></div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('pokedex.show', $pokemon->id) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('pokedex.edit', $pokemon->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('pokedex.destroy', $pokemon->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection