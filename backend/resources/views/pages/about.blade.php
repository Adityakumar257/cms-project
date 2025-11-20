@extends('layouts.app')

@section('title', 'About Us - CMS Blog')

@section('description', 'Learn more about our company, mission, and values at CMS Blog.')

@section('keywords', 'about, company, mission, values, team')

@section('content')
    <article class="card shadow-sm border-0">
        <div class="card-body">
            <h1 class="card-title mb-4 display-5 fw-bold text-dark">About Us</h1>

            <div class="page-content">
                <p class="lead">Welcome to CMS Blog - your trusted source for quality content and insightful articles.</p>

                <h2>Our Mission</h2>
                <p>We are committed to sharing knowledge, insights, and valuable information with our readers. Our mission is to create a platform where people can learn, grow, and stay informed about various topics.</p>

                <h2>What We Do</h2>
                <p>At CMS Blog, we publish articles on a wide range of topics including technology, lifestyle, education, and more. Our team of writers and editors work tirelessly to bring you well-researched and engaging content.</p>

                <h2>Our Values</h2>
                <ul>
                    <li><strong>Quality:</strong> We prioritize quality content that adds value to our readers</li>
                    <li><strong>Integrity:</strong> We maintain honesty and transparency in everything we do</li>
                    <li><strong>Innovation:</strong> We continuously improve and adapt to serve you better</li>
                    <li><strong>Community:</strong> We believe in building a strong community of readers and writers</li>
                </ul>

                <h2>Get in Touch</h2>
                <p>We'd love to hear from you! Whether you have suggestions, feedback, or just want to say hello, feel free to <a href="{{ url('/contact') }}">contact us</a>.</p>
            </div>
        </div>
    </article>

    <div class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Home
        </a>
    </div>
@endsection
