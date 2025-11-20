@extends('layouts.app')

@section('title', 'Contact Us - CMS Blog')

@section('description', 'Get in touch with CMS Blog team. We would love to hear from you.')

@section('keywords', 'contact, get in touch, email, support')

@section('content')
    <article class="card shadow-sm border-0">
        <div class="card-body">
            <h1 class="card-title mb-4 display-5 fw-bold text-dark">Contact Us</h1>

            <div class="page-content">
                <p class="lead">We'd love to hear from you! Get in touch with us using the information below.</p>

                <div class="row">
                    <div class="col-md-6">
                        <h3>Contact Information</h3>
                        <div class="mb-4">
                            <p>
                                <i class="fas fa-envelope me-2 text-primary"></i>
                                <strong>Email:</strong> info@cmsblog.com
                            </p>
                            <p>
                                <i class="fas fa-phone me-2 text-primary"></i>
                                <strong>Phone:</strong> +1 (555) 123-4567
                            </p>
                            <p>
                                <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                <strong>Address:</strong> 123 Blog Street, Content City
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h3>Send us a Message</h3>
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>

                <h3 class="mt-5">Follow Us</h3>
                <div class="social-links">
                    <a href="#" class="btn btn-outline-primary me-2">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="#" class="btn btn-outline-info me-2">
                        <i class="fab fa-twitter"></i> Twitter
                    </a>
                    <a href="#" class="btn btn-outline-primary">
                        <i class="fab fa-linkedin-in"></i> LinkedIn
                    </a>
                </div>
            </div>
        </div>
    </article>

    <div class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Home
        </a>
    </div>
@endsection
