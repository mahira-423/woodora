@extends('layouts.app')

@section('content')
    <section class="py-5">
        <div class="container">
            <h2 class="text-center section-title mb-5">Get In Touch</h2>
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h4 class="card-title mb-4">Send us a Message</h4>
                            <form id="contactForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name *</label>
                                        <input type="text" class="form-control" id="firstName" required>
                                        <div class="invalid-feedback">Please enter your first name.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="lastName" required>
                                        <div class="invalid-feedback">Please enter your last name.</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="email" required>
                                        <div class="invalid-feedback">Please enter a valid email address.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">Subject *</label>
                                    <select class="form-select" id="subject" required>
                                        <option value="">Choose a subject</option>
                                        <option value="general">General Inquiry</option>
                                        <option value="product">Product Information</option>
                                        <option value="order">Order Status</option>
                                        <option value="warranty">Warranty Claim</option>
                                        <option value="custom">Custom Furniture</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a subject.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">Message *</label>
                                    <textarea class="form-control" id="message" rows="6" placeholder="Tell us about your inquiry..." required></textarea>
                                    <div class="invalid-feedback">Please enter your message.</div>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="newsletter">
                                    <label class="form-check-label" for="newsletter">
                                        Subscribe to our newsletter for updates and offers
                                    </label>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="contact-info">
                        <div class="card bg-primary text-white mb-4">
                            <div class="card-body text-center">
                                <i class="fas fa-map-marker-alt fa-2x mb-3"></i>
                                <h5>Visit Our Showroom</h5>
                                <p class="mb-0">123 Furniture Street<br>Woodville, WC 12345</p>
                            </div>
                        </div>
                        
                        <div class="card bg-success text-white mb-4">
                            <div class="card-body text-center">
                                <i class="fas fa-phone fa-2x mb-3"></i>
                                <h5>Call Us</h5>
                                <p class="mb-0">(123) 456-7890<br>(123) 456-7891</p>
                            </div>
                        </div>
                        
                        <div class="card bg-warning text-dark mb-4">
                            <div class="card-body text-center">
                                <i class="fas fa-envelope fa-2x mb-3"></i>
                                <h5>Email Us</h5>
                                <p class="mb-0">info@woodora.com<br>support@woodora.com</p>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Store Hours</h5>
                                <div class="store-hours">
                                    <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span>Monday - Friday</span>
                                        <span>9:00 AM - 6:00 PM</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span>Saturday</span>
                                        <span>10:00 AM - 4:00 PM</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-2">
                                        <span>Sunday</span>
                                        <span class="text-muted">Closed</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-body text-center">
                                <h5 class="card-title mb-3">Follow Us</h5>
                                <div class="social-links">
                                    <a href="#" class="btn btn-outline-primary btn-sm me-2 mb-2">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#" class="btn btn-outline-info btn-sm me-2 mb-2">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a href="#" class="btn btn-outline-danger btn-sm me-2 mb-2">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                    <a href="#" class="btn btn-outline-dark btn-sm me-2 mb-2">
                                        <i class="fab fa-pinterest"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3 class="text-center section-title mb-4">Find Our Showroom</h3>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <div class="map-placeholder bg-secondary text-white text-center py-5">
                                <i class="fas fa-map fa-3x mb-3"></i>
                                <h4>Interactive Map</h4>
                                <p class="mb-0">123 Furniture Street, Woodville</p>
                                <small>Map integration can be added here</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const contactForm = document.getElementById('contactForm');
        
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simple form validation
            let isValid = true;
            const inputs = contactForm.querySelectorAll('input[required], select[required], textarea[required]');
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            
            if (isValid) {
                // Simulate form submission
                const submitBtn = contactForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
                submitBtn.disabled = true;
                
                setTimeout(() => {
                    alert('Thank you for your message! We will get back to you soon.');
                    contactForm.reset();
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 2000);
            }
        });
        
        // Remove invalid class when user starts typing
        contactForm.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('is-invalid');
                }
            });
        });
    });
</script>
@endsection