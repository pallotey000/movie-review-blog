@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Edit Movie</h2>

    {{-- Show validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Edit Form --}}
    <form action="{{ route('movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Movie Title</label>
            <input type="text" name="title" id="title" 
                   class="form-control" value="{{ old('title', $movie->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="4" class="form-control" required>{{ old('description', $movie->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="release_year" class="form-label">Release Year</label>
            <input type="number" name="release_year" id="release_year" 
                   class="form-control" value="{{ old('release_year', $movie->release_year) }}" required>
        </div>

        <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <input type="text" name="genre" id="genre" 
                   class="form-control" value="{{ old('genre', $movie->genre) }}" required>
        </div>

        <div class="mb-3">
            <label for="rating" class="form-label">Rating (0 - 10)</label>
            <input type="number" step="0.1" min="0" max="10" name="rating" id="rating" 
                   class="form-control" value="{{ old('rating', $movie->rating) }}" required>
        </div>

        {{-- Poster --}}
        <div class="mb-3">
            <label for="poster" class="form-label">Poster</label>
            <input type="file" name="poster" id="poster" class="form-control">

            @if($movie->poster)
                <div class="mt-3">
                    <p>Current Poster:</p>
                    <img src="{{ asset('storage/posters/' . $movie->poster) }}" 
                         alt="{{ $movie->title }}" 
                         class="img-thumbnail" style="max-width: 200px;">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update Movie</button>
        <a href="{{ route('movies.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
