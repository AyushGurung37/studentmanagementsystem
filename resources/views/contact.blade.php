@extends('layout.main')

@section('container')

<!-- Page Header -->
<section class="page-header py-5 bg-light">
    <div class="container">
        <h1 class="text-center fw-bold text-primary">CONTACT US</h1>
        <p class="text-center text-muted">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
    </div>
</section>

<!-- Main Contact Content -->
<div class="container my-5">
    <div class="row g-4">
        <!-- Contact Form Section -->
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h4 class="mb-4">
                        <i class="bi bi-envelope me-2"></i>Send us a Message
                    </h4>
                    
                    <!-- Form with autocomplete turned off -->
                    <form id="contactForm" autocomplete="off" action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">NAME</label>
                            <input type="text" id="name" name="contact_name" class="form-control" 
                                   placeholder="Enter your full name" required autocomplete="off">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">PHONE NUMBER</label>
                            <input type="tel" id="phone" name="contact_phone" class="form-control" 
                                   placeholder="Enter your phone number" required autocomplete="off">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">EMAIL</label>
                            <input type="email" id="email" name="contact_email" class="form-control" 
                                   placeholder="Enter your email address" required autocomplete="off">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">MESSAGE</label>
                            <textarea id="message" name="contact_message" class="form-control" 
                                      placeholder="Type your message here..." required autocomplete="off" rows="5"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                            SEND MESSAGE
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Information Section -->
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h4 class="mb-4">
                        <i class="bi bi-info-circle me-2"></i>Contact Information
                    </h4>
                    
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-telephone-fill text-primary me-3 mt-1"></i>
                                <div>
                                    <strong>Phone</strong>
                                    <div class="text-muted">+977 9819106222</div>
                                </div>
                            </div>
                        </li>
                        
                        <li class="mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-envelope-fill text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Email</strong>
                                    <div class="text-muted">info@sms.edu.np</div>
                                </div>
                            </div>
                        </li>
                        
                        <li class="mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-geo-alt-fill text-warning me-3 mt-1"></i>
                                <div>
                                    <strong>Address</strong>
                                    <div class="text-muted">POKHARA, NEPAL</div>
                                </div>
                            </div>
                        </li>

                        <li>
                            <div class="d-flex align-items-start">
                                <i class="bi bi-clock-fill text-info me-3 mt-1"></i>
                                <div>
                                    <strong>Business Hours</strong>
                                    <div class="text-muted">Mon-Fri: 10:00 AM - 5:00 PM</div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* Heroicon styling for headers and contact info only */
.heroicon {
    width: 20px;
    height: 20px;
    display: inline-block;
    vertical-align: middle;
}

/* Contact info icons */
.list-unstyled .heroicon {
    width: 24px;
    height: 24px;
    flex-shrink: 0;
}

/* Fix validation tooltip positioning */
.card-body {
    position: relative;
    overflow: visible;
}

/* Ensure form container has proper stacking context */
#contactForm {
    position: relative;
    z-index: 1;
}

/* Fix validation bubble positioning */
.form-control:invalid {
    position: relative;
}

/* Ensure proper spacing for validation messages */
.mb-3 {
    position: relative;
    margin-bottom: 1.5rem !important;
}

/* Add extra space at top of form to accommodate validation tooltips */
.card-body form {
    padding-top: 10px;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form elements
            const submitBtn = document.getElementById('submitBtn');
            const formData = new FormData(this);
            
            // Clear previous validation errors
            clearValidationErrors();
            
            // Add loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'SENDING...';
            
            // Submit form via AJAX
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    showAlert('success', 'Thank you for your message! We will get back to you soon.');
                    
                    // Reset form
                    contactForm.reset();
                } else {
                    // Show validation errors only
                    if (data.errors) {
                        showValidationErrors(data.errors);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Fail silently - no user notification
            })
            .finally(() => {
                // Remove loading state
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'SEND MESSAGE';
            });
        });
    }
    
    function clearValidationErrors() {
        const inputs = contactForm.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.classList.remove('is-invalid');
            const feedback = input.nextElementSibling;
            if (feedback && feedback.classList.contains('invalid-feedback')) {
                feedback.textContent = '';
            }
        });
    }
    
    function showValidationErrors(errors) {
        Object.keys(errors).forEach(field => {
            const input = contactForm.querySelector(`[name="${field}"]`);
            if (input) {
                input.classList.add('is-invalid');
                const feedback = input.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.textContent = errors[field][0];
                }
            }
        });
    }
    
    function showAlert(type, message) {
        // Create alert element
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Insert alert at the top of the form
        const formContainer = contactForm.parentElement;
        formContainer.insertBefore(alertDiv, contactForm);
        
        // Auto-remove alert after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.remove();
            }
        }, 5000);
    }
});
</script>
@endpush