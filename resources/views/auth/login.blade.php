@extends('layout.main')

@section('container')
       


        <section class="login-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Access Your Portal</h2>
            <p class="text-muted">
                Choose how you want to sign in
            </p>
        </div>

        <div class="row justify-content-center g-5">
            <div class="col-lg-4 col-md-5">
                <div class="login-card">
                    <div class="login-icon text-primary">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <h3 class="login-title">Admin</h3>
                    <p class="login-description">Full system access</p>
                    <hr>
                    <a href="{{ route('login.form') }}"
                       class="btn btn-primary btn-lg w-100">
                        Login as Admin
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-5">
                <div class="login-card">
                    <div class="login-icon text-success">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <h3 class="login-title">Student</h3>
                    <p class="login-description">View courses & results</p>
                    <hr>
                    <a href="{{ route('student.login.form') }}"
                       class="btn btn-success btn-lg w-100">
                        Login as Student
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
    @endsection
