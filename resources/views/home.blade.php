@extends('layout.main')

@section('container')

{{-- Page specific CSS --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush


<!-- Hero Section page -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-4 text-primary">
            Student Management System
        </h1>
        <p class="lead mb-5">
            Track student profiles, courses, performance, and attendance in real time
            with a system designed for modern schools and universities
        </p>
        <a href="#features" class="btn btn-primary btn-lg">Explore Features</a>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Everything You Need in One Place</h2>
            <p class="text-muted">
                From enrollment to graduation, manage every step of a student's journey
                with a single, intuitive platform
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card feature-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h4 class="card-title">Student Management</h4>
                        <p class="card-text">
                            Comprehensive student profile management including personal
                            details, academic history, and enrollment status.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card feature-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon">
                            <i class="bi bi-book-fill"></i>
                        </div>
                        <h4 class="card-title">Subject Management</h4>
                        <p class="card-text">
                            Create, organize, and manage academic subjects with detailed
                            syllabus, schedules, and resources.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card feature-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <h4 class="card-title">Attendance Tracking</h4>
                        <p class="card-text">
                            Automated attendance tracking with real-time monitoring and
                            detailed reports.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card feature-card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h4 class="card-title">Performance Analytics</h4>
                        <p class="card-text">
                            Advanced analytics and reporting tools to track student
                            performance and progress.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why SMS Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Student Management System?</h2>
            <p class="text-muted">
                Discover how our platform transforms educational administration
            </p>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h4 class="mb-4">Transforming Educational Management</h4>
                <p>
                    Managing student data, academic records, and administrative tasks
                    can be overwhelming. Traditional methods lead to inefficiencies
                    and data inconsistencies.
                </p>
                <p>
                    Our Student Management System provides a centralized platform
                    that digitizes and automates routine processes, allowing institutions
                    to focus on quality education and student success.
                </p>
                <p>
                    The system is flexible, secure, and scalable for institutions
                    of all sizes.
                </p>
            </div>

            <div class="col-lg-6">
                <ul class="list-unstyled why-sms-points">
                    <li>
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <h5>Simplified Administration</h5>
                        <p class="text-muted mb-0">
                            Reduce paperwork and automate routine tasks.
                        </p>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <h5>Better Communication</h5>
                        <p class="text-muted mb-0">
                            Real-time notifications and messaging.
                        </p>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <h5>Data Security</h5>
                        <p class="text-muted mb-0">
                            Role-based access control and encrypted storage.
                        </p>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <h5>Scalable Solution</h5>
                        <p class="text-muted mb-0">
                            Grows with your institution.
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection

