<footer id="contact" class="bg-brand-dark text-white pt-5 pb-3">
        <div class="container">
            <div class="row mb-4">
                
                <div class="col-md-4 mb-4">
                    <h4 class="fw-bold mb-4 text-white"><i class="fas fa-laptop-code text-brand-blue me-2"></i>LankaTech</h4>
                    <p class="text-secondary" style="line-height: 1.8;">Empowering the next generation of IT professionals in Sri Lanka with world-class education, practical skills, and global opportunities.</p>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="mb-4 fw-bold">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home" class="text-secondary text-decoration-none hover-text-white transition"><i class="fas fa-angle-right me-2 text-brand-blue"></i>Home</a></li>
                        <li class="mb-2"><a href="#about" class="text-secondary text-decoration-none hover-text-white transition"><i class="fas fa-angle-right me-2 text-brand-blue"></i>About Us</a></li>
                        <li class="mb-2"><a href="#courses" class="text-secondary text-decoration-none hover-text-white transition"><i class="fas fa-angle-right me-2 text-brand-blue"></i>Courses</a></li>
                        <li class="mb-2"><a href="#register" class="text-secondary text-decoration-none hover-text-white transition"><i class="fas fa-angle-right me-2 text-brand-blue"></i>Student Registration</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="mb-4 fw-bold">Contact Us</h5>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-3 d-flex">
                            <i class="fas fa-map-marker-alt text-brand-blue mt-1 me-3"></i> 
                            <span>No. 123, Galle Road,<br>Colombo 03, Sri Lanka</span>
                        </li>
                        <li class="mb-3 d-flex">
                            <i class="fas fa-phone-alt text-brand-blue mt-1 me-3"></i> 
                            <span>+94 11 234 5678 <br>+94 77 123 4567</span>
                        </li>
                        <li class="mb-4 d-flex">
                            <i class="fas fa-envelope text-brand-blue mt-1 me-3"></i> 
                            <span>info@lankatech.lk</span>
                        </li>
                    </ul>
                    <div>
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
            </div>
            
            <hr class="border-secondary mt-2 mb-4">
            
            <div class="text-center text-secondary small">
                &copy; 2026 LankaTech Institute of IT. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        $(document).ready(function() {
            // Smooth scrolling offset for fixed navbar
            $('a.nav-link').on('click', function(e) {
                if (this.hash !== "") {
                    e.preventDefault();
                    var hash = this.hash;
                    $('html, body').animate({
                        scrollTop: $(hash).offset().top - 70
                    }, 500);
                }
            });

            // AJAX Form Submission
            $('#registrationForm').on('submit', function(e) {
                e.preventDefault(); 
                
                let formData = {
                    firstName: $('#firstName').val(),
                    lastName: $('#lastName').val(),
                    email: $('#email').val(),
                    mobile: $('#mobile').val(),
                    courseId: $('#courseSelect').val()
                };

                $.ajax({
                    type: "POST",
                    url: "ajax_register.php",
                    data: formData,
                    dataType: "json",
                    success: function(response) {
                        if(response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Registration Successful!',
                                text: `Thank you, ${formData.firstName}! Your application has been received. Our admission team will contact you shortly.`,
                                confirmButtonColor: '#0d6efd',
                                confirmButtonText: 'Continue Exploring',
                                customClass: {
                                    popup: 'rounded-4 shadow-lg'
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $('#registrationForm')[0].reset();
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Something went wrong. Please try again.',
                                confirmButtonColor: '#0d6efd'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Could not connect to the server. Please check your PHP files.',
                            confirmButtonColor: '#0d6efd'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>