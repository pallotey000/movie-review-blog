@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="fw-bold mb-4 text-center">Contact Us 📩</h1>
    <p class="text-center text-muted mb-5">We’d love to hear from you! Fill out the form below to get in touch.</p>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
    <form action="{{ route('contacts.store') }}" method="POST">

    @csrf
    <div class="mb-3">
        <label for="name" class="form-label fw-bold">Your Name</label>
        <input type="text" name="name" class="form-control" id="name" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label fw-bold">Your Email</label>
        <input type="email" name="email" class="form-control" id="email" required>
    </div>

    <div class="mb-3">
        <label for="message" class="form-label fw-bold">Message</label>
        <textarea name="message" class="form-control" id="message" rows="5" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Send Message</button>
</form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
