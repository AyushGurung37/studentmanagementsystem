@extends('layout.main')

@section('container')

<!-- Page Header -->
<section class="page-header py-5 bg-light">
    <div class="container">
        <h1 class="text-center fw-bold text-primary">ABOUT SMS</h1>
        <p class="text-center text-muted">Learn more about our Student Management System</p>
    </div>
</section>

<!-- Main Content -->
<div class="container about-container my-5">
    <div class="row">

        <!-- Left Column -->
        <div class="col-lg-8">
            <div class="about-sms-section">
                <h2 class="section-heading mb-4">ABOUT SMS</h2>

                <p>Welcome to the <strong>Student Management System (SMS)</strong>, a comprehensive digital solution designed to revolutionize how educational institutions manage student data, academic records, and administrative processes.</p>

                <p>Founded with the vision of streamlining educational administration, SMS has evolved into a robust platform that serves schools, colleges, and universities of all sizes.</p>

                <div class="mission-statement p-4 bg-primary text-white rounded my-4">
                    <h5><i class="bi bi-bullseye me-2"></i>Our Mission</h5>
                    <p class="mb-0">
                        To empower educational institutions with intuitive, efficient, and secure technology solutions that enhance administrative productivity and improve communication.
                    </p>
                </div>

                <p>Our system integrates enrollment, attendance tracking, grade management, and performance analytics into a single interface.</p>

                <p>We are committed to continuous improvement and innovation in educational technology.</p>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="mb-3">
                        <i class="bi bi-info-circle me-2"></i>About SMS
                    </h4>

                    <ul class="list-unstyled">

                        <li class="mb-3">
                            <strong>Student Management</strong>
                            <div>Track profiles and academic records easily.</div>
                        </li>

                        <li class="mb-3">
                            <strong>Course Management</strong>
                            <div>Organize courses and schedules efficiently.</div>
                        </li>

                        <li class="mb-3">
                            <strong>Attendance Tracking</strong>
                            <div>Monitor student attendance in real-time.</div>
                        </li>

                        <li class="mb-3">
                            <strong>Performance Analytics</strong>
                            <div>Generate detailed academic reports.</div>
                        </li>

                        <li class="mb-3">
                            <strong>Secure Platform</strong>
                            <div>Protect student data with advanced security.</div>
                        </li>

                        <li>
                            <strong>Accessible Anywhere</strong>
                            <div>Use from any device with internet access.</div>
                        </li>

                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
