@extends('layouts.app')

@section('content')
<h1>{{ isset($pokedex) ? 'Edit' : 'Create' }} Pokemon</h1>

<form action="{{ isset($pokedex) ? route('pokedex.update', $pokedex->id) : route('pokedex.store') }}" method="POST">
    @csrf
    @if(isset($pokedex))
        @method('PUT')
    @endif
    
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="name" class="form-label">Name *</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="{{ old('name', $pokedex->name ?? '') }}" required>
            </div>
            
            <div class="mb-3">
                <label for="type" class="form-label">Type *</label>
                <input type="text" class="form-control" id="type" name="type" 
                       value="{{ old('type', $pokedex->type ?? '') }}" required>
                <small class="text-muted">e.g., Fire, Water, Grass, Electric</small>
            </div>
            
            <div class="mb-3">
                <label for="species" class="form-label">Species *</label>
                <input type="text" class="form-control" id="species" name="species" 
                       value="{{ old('species', $pokedex->species ?? '') }}" required>
            </div>
            
            <div class="mb-3">
                <label for="height" class="form-label">Height (cm) *</label>
                <input type="number" class="form-control" id="height" name="height" 
                       value="{{ old('height', $pokedex->height ?? '') }}" min="1" required>
            </div>
            
            <div class="mb-3">
                <label for="weight" class="form-label">Weight (kg) *</label>
                <input type="number" class="form-control" id="weight" name="weight" 
                       value="{{ old('weight', $pokedex->weight ?? '') }}" min="1" required>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="mb-3">
                <label for="hp" class="form-label">HP *</label>
                <input type="number" step="0.1" class="form-control" id="hp" name="hp" 
                       value="{{ old('hp', $pokedex->hp ?? '') }}" min="0" required>
            </div>
            
            <div class="mb-3">
                <label for="attack" class="form-label">Attack *</label>
                <input type="number" step="0.1" class="form-control" id="attack" name="attack" 
                       value="{{ old('attack', $pokedex->attack ?? '') }}" min="0" required>
            </div>
            
            <div class="mb-3">
                <label for="defense" class="form-label">Defense *</label>
                <input type="number" step="0.1" class="form-control" id="defense" name="defense" 
                       value="{{ old('defense', $pokedex->defense ?? '') }}" min="0" required>
            </div>
            
            <div class="mb-3">
                <label for="image_url" class="form-label">Image URL *</label>
                <input type="url" class="form-control" id="image_url" name="image_url" 
                       value="{{ old('image_url', $pokedex->image_url ?? '') }}" required>
                <small class="text-muted">Enter a valid URL to the Pokemon image</small>
            </div>
            
            @if(isset($pokedex) && $pokedex->image_url)
            <div class="mb-3">
                <label class="form-label">Current Image:</label><br>
                <img src="{{ $pokedex->image_url }}" alt="{{ $pokedex->name }}" 
                     class="img-thumbnail" style="max-height: 150px;">
            </div>
            @endif
        </div>
    </div>
    
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">
            {{ isset($pokedex) ? 'Update' : 'Create' }} Pokemon
        </button>
        <a href="{{ route('pokedex.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection