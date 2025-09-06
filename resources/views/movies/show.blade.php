@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-4">
    <img src="{{ $movie->poster ? asset('storage/'.$movie->poster) : 'https://via.placeholder.com/400x600?text=No+Poster' }}" class="img-fluid">
  </div>
  <div class="col-md-8">
    <h1>{{ $movie->title }}</h1>
    <p><strong>Genre:</strong> {{ $movie->genre ?? 'N/A' }} • <strong>Year:</strong> {{ $movie->release_year ?? 'N/A' }}</p>
    <p><strong>Director:</strong> {{ $movie->director ?? 'N/A' }}</p>
    <p><strong>Duration:</strong> {{ $movie->duration ? $movie->duration . ' min' : 'N/A' }}</p>
    <p><strong>Avg rating:</strong> {{ $movie->rating ?? '—' }}</p>
    <hr>
    <p>{!! nl2br(e($movie->description)) !!}</p>

    @auth
    <a href="{{ route('movies.edit', $movie) }}" class="btn btn-outline-secondary">Edit</a>

    <form action="{{ route('movies.destroy', $movie) }}" method="POST" style="display:inline;">
      @csrf @method('DELETE')
      <button class="btn btn-danger" onclick="return confirm('Delete this movie?')">Delete</button>
    </form>
    @endauth
  </div>
</div>

<hr>
<h3>Reviews</h3>
@foreach($movie->comments as $comment)
  <div class="mb-3">
    <strong>{{ $comment->user?->name ?? $comment->name ?? 'Guest' }}</strong>
    <small class="text-muted"> — {{ $comment->created_at->diffForHumans() }}</small>
    <div>Rating: {{ $comment->rating ?? '—' }}</div>
    <p>{{ $comment->body }}</p>
  </div>
@endforeach

@if(auth()->check())
  <form action="{{ route('movies.comments.store', $movie->id) }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Rating (1-10)</label>
      <input type="number" name="rating" class="form-control" min="1" max="10">
    </div>
    <div class="mb-3">
      <label>Review</label>
      <textarea name="body" rows="4" class="form-control" required></textarea>
    </div>
    <button class="btn btn-primary">Post review</button>
  </form>
@else
  <p><a href="{{ route('login') }}">Login</a> to post a review.</p>
@endif

@endsection

