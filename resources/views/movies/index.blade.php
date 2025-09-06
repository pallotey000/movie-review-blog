@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center fw-bold">🎬 Latest Movies</h1>

    <!-- Search + Filters -->
    <form method="GET" action="{{ route('movies.index') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" 
                   class="form-control" placeholder="Search by title...">
        </div>

        <div class="col-md-3">
            <select name="genre" class="form-select">
                <option value="">All Genres</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                        {{ ucfirst($genre) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="year" class="form-select">
                <option value="">All Years</option>
                @foreach($years as $year)
                    <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <!-- Movies Grid -->
    <div class="row g-4">
        @forelse($movies as $movie)
            <div class="col-md-3 col-sm-6">
                <div class="card h-100 shadow-sm border-0">
                    @if($movie->poster)
                        <img src="{{ asset('storage/' . $movie->poster) }}" 
                             class="card-img-top" 
                             alt="{{ $movie->title }}" 
                             style="height: 250px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x250?text=No+Poster" 
                             class="card-img-top" 
                             alt="No poster available">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $movie->title }}</h5>
                        <p class="card-text text-muted small">
                            {{ Str::limit($movie->description, 100) }}
                        </p>
                        <a href="{{ route('movies.show', $movie->slug) }}" 
                           class="btn btn-primary mt-auto">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">No movies found.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $movies->links() }}
    </div>
</div>
@endsection
