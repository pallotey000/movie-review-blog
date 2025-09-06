@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow border-0">
        <!-- Card Header -->
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📩 Message Details</h5>
            <span class="badge bg-info">{{ $contact->created_at->format('d M Y, H:i A') }}</span>
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <h4 class="fw-bold">{{ $contact->subject }}</h4>
            <p>
                <strong>From:</strong> {{ $contact->name }}  
                (<a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>)
            </p>
            <hr>
            <p>{{ $contact->message }}</p>
        </div>

        <!-- Card Footer -->
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
                ⬅ Back to Messages
            </a>

            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" onclick="return confirm('Delete this message?')">
                    🗑 Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
