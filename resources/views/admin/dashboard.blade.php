@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm rounded-4 border-0 bg-light p-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <h2 class="fw-bold mb-0 fs-3">
                <span class="me-2">📊</span> Admin Dashboard
            </h2>
            <small class="text-muted">Welcome {{ Auth::user()->name }}!</small>
        </div>
    </div>
</div>

<div class="row g-4 justify-content-center">
  <div class="container mt-5">
    <div class="row g-4 justify-content-center">
        <!-- Total Movies -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card text-center shadow border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h5 class="card-title text-muted">Total Movies</h5>
                    <h2 class="fw-bold">{{ $totalMovies }}</h2>
                    <a href="{{ route('movies.index') }}" class="btn btn-primary btn-sm mt-3">View Movies</a>
                </div>
            </div>
        </div>

        <!-- Total Messages -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card text-center shadow border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h5 class="card-title text-muted">Messages</h5>
                    <h2 class="fw-bold">{{ $totalMessages }}</h2>
                    <a href="{{ route('contacts.index') }}" class="btn btn-warning btn-sm mt-3">View Messages</a>
                </div>
            </div>
        </div>

        <!-- Add Movie -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card text-center shadow border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h5 class="card-title text-muted">Add Movie</h5>
                    <p class="fw-bold">Quickly post a new movie</p>
                    <a href="{{ route('movies.create') }}" class="btn btn-success btn-sm mt-3">Add New Movie</a>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Recent Movies -->
    <div class="card shadow border-0 mt-5">
        <div class="card-header bg-dark text-white">🎬 Latest Movies</div>
        <div class="card-body">
            <ul class="list-group">
                @foreach(\App\Models\Movie::latest()->take(5)->get() as $movie)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $movie->title }}
                        <span class="badge bg-primary">{{ $movie->release_year }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

</div>
@endsection
