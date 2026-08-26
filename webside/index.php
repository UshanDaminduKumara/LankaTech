

<?php

require_once 'classes/Database.php';
require_once 'classes/Course.php';

$database = new Database();
$db = $database->getConnection();

$courseObj = new Course($db);
$stmt = $courseObj->getActiveCourses();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Helper array to assign an icon based on course ID for the UI
$icons = ['1' => 'fa-code', '2' => 'fa-shield-alt', '3' => 'fa-database', '4' => 'fa-cloud'];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section id="home" class="position-relative">
        <div id="mainCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators mb-4">
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active" data-bs-interval="5000">
                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1920&q=80" class="d-block w-100" alt="Coding" style="height: 85vh; object-fit: cover; filter: brightness(0.35);">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100" style="top: 0; bottom: 0;">
                        <span class="badge bg-primary bg-opacity-75 px-3 py-2 rounded-pill mb-3 border border-primary text-uppercase tracking-wide shadow-sm">
                            <i class="fas fa-award text-warning me-1"></i> Sri Lanka's Premier IT Hub
                        </span>
                        <h1 class="display-3 fw-bolder text-white mb-3" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">
                            Shape Your <span class="text-brand-blue" style="color: #009dff !important;">Tech Future</span>
                        </h1>
                        <p class="lead text-light w-100 w-md-75 w-lg-50 mx-auto mb-4 fs-5" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.8);">
                            Equip yourself with industry-ready skills. Join our immersive, hands-on programs designed by tech leaders to accelerate your career.
                        </p>
                        <div class="d-flex gap-3 mt-2 flex-wrap justify-content-center">
                            <a href="#courses" class="btn btn-primary btn-lg rounded-pill px-4 shadow-lg fw-semibold"><i class="fas fa-rocket me-2"></i>Explore Courses</a>
                            <a href="#about" class="btn btn-outline-light btn-lg rounded-pill px-4 shadow-lg fw-semibold">Discover More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-item" data-bs-interval="5000">
                    <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1920&q=80" class="d-block w-100" alt="Cyber Security" style="height: 85vh; object-fit: cover; filter: brightness(0.35);">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100" style="top: 0; bottom: 0;">
                        <span class="badge bg-danger bg-opacity-75 px-3 py-2 rounded-pill mb-3 border border-danger text-uppercase tracking-wide shadow-sm">
                            <i class="fas fa-shield-alt text-white me-1"></i> High-Demand Skill
                        </span>
                        <h1 class="display-3 fw-bolder text-white mb-3" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">
                            Master <span class="text-danger">Cyber Security</span>
                        </h1>
                        <p class="lead text-light w-100 w-md-75 w-lg-50 mx-auto mb-4 fs-5" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.8);">
                            Protect the digital landscape. Gain hands-on ethical hacking experience and defend enterprise networks against modern global threats.
                        </p>
                        <div class="d-flex gap-3 mt-2 flex-wrap justify-content-center">
                            <a href="#register" class="btn btn-danger btn-lg rounded-pill px-4 shadow-lg fw-semibold"><i class="fas fa-user-plus me-2"></i>Enroll Now</a>
                            <a href="#courses" class="btn btn-outline-light btn-lg rounded-pill px-4 shadow-lg fw-semibold">View Syllabus</a>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="carousel-item" data-bs-interval="5000">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1920&q=80" class="d-block w-100" alt="Data Science" style="height: 85vh; object-fit: cover; filter: brightness(0.35);">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100" style="top: 0; bottom: 0;">
                        <span class="badge bg-success bg-opacity-75 px-3 py-2 rounded-pill mb-3 border border-success text-uppercase tracking-wide shadow-sm">
                            <i class="fas fa-chart-line text-white me-1"></i> AI & Analytics
                        </span>
                        <h1 class="display-3 fw-bolder text-white mb-3" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">
                            Drive Decisions with <span class="text-success">Data</span>
                        </h1>
                        <p class="lead text-light w-100 w-md-75 w-lg-50 mx-auto mb-4 fs-5" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.8);">
                            Master Python, Machine Learning, and Big Data architectures. Learn to transform complex datasets into actionable business intelligence.
                        </p>
                        <div class="d-flex gap-3 mt-2 flex-wrap justify-content-center">
                            <a href="#register" class="btn btn-success btn-lg rounded-pill px-4 shadow-lg fw-semibold"><i class="fas fa-laptop-code me-2"></i>Start Learning</a>
                            <a href="#contact" class="btn btn-outline-light btn-lg rounded-pill px-4 shadow-lg fw-semibold">Talk to an Advisor</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Custom Styled Navigation Buttons -->
            <button class="carousel-control-prev w-auto px-4" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon p-3 bg-dark bg-opacity-50 rounded-circle border border-secondary" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next w-auto px-4" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon p-3 bg-dark bg-opacity-50 rounded-circle border border-secondary" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>

    <section id="about" class="section-padding bg-white-section">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-lg-5 mb-5 mb-lg-0 pe-lg-4">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow-lg" alt="LankaTech Campus">
                        <div class="position-absolute bottom-0 end-0 bg-white p-3 rounded-4 shadow-lg mb-4 me-4 d-flex align-items-center border-start border-4 border-primary">
                            <h2 class="text-brand-blue fw-bold mb-0 me-2">10+</h2>
                            <span class="small text-muted fw-bold lh-1">Years of<br>Excellence</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 ps-lg-5">
                    <h6 class="text-brand-blue fw-bold text-uppercase tracking-wide mb-2">About LankaTech</h6>
                    <h2 class="fw-bold mb-4 display-6">Pioneering IT Education in Sri Lanka.</h2>
                    <p class="text-muted mb-4 lh-lg">Established in 2016, LankaTech Institute of IT has grown into a premier technology education hub in Colombo. We are committed to transforming passionate learners into industry-ready tech professionals. Our curriculum is constantly updated by industry leaders to meet the dynamic demands of the global tech landscape.</p>
                    
                    <div class="row g-4 mt-2">
                        <div class="col-sm-6">
                            <div class="p-3 achievement-card rounded-3 shadow-sm border-start border-4 border-primary h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-user-graduate text-brand-blue fs-4 me-3"></i>
                                    <h3 class="fw-bold mb-0">5000+</h3>
                                </div>
                                <p class="text-muted small mb-0 fw-semibold">Graduates Worldwide</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 achievement-card rounded-3 shadow-sm border-start border-4 border-success h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-briefcase text-success fs-4 me-3"></i>
                                    <h3 class="fw-bold mb-0">98%</h3>
                                </div>
                                <p class="text-muted small mb-0 fw-semibold">Job Placement Rate</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 achievement-card rounded-3 shadow-sm border-start border-4 border-warning h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-handshake text-warning fs-4 me-3"></i>
                                    <h3 class="fw-bold mb-0">45+</h3>
                                </div>
                                <p class="text-muted small mb-0 fw-semibold">Corporate Partners</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 achievement-card rounded-3 shadow-sm border-start border-4 border-info h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-award text-info fs-4 me-3"></i>
                                    <h3 class="fw-bold mb-0">15</h3>
                                </div>
                                <p class="text-muted small mb-0 fw-semibold">National IT Awards</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DYNAMIC COURSES SECTION -->
    <section id="courses" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-brand-blue fw-bold text-uppercase mb-2">Our Programs</h6>
                <h2 class="fw-bold display-6">Featured Courses</h2>
            </div>
            
            <div class="row g-4">
                <?php foreach ($courses as $course): ?>
                    <?php $icon = isset($icons[$course['course_id']]) ? $icons[$course['course_id']] : 'fa-laptop'; ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 course-card p-2 shadow-sm">
                            <div class="card-body text-center p-4">
                                <i class="fas <?= $icon ?> fa-3x text-brand-blue mb-4 course-icon"></i>
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($course['title']) ?></h5>
                                <p class="card-text text-muted small mt-3"><?= htmlspecialchars($course['description']) ?></p>
                            </div>
                            <div class="card-footer bg-transparent border-0 text-center pb-4">
                                <span class="badge bg-light text-dark border mb-3 px-3 py-2"><?= htmlspecialchars($course['duration_months']) ?> Months</span><br>
                                <a href="#register" class="btn btn-outline-primary rounded-pill w-100">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- DYNAMIC REGISTRATION FORM -->
    <section id="register" class="section-padding bg-white-section">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-5 mb-5 mb-lg-0 text-center text-lg-start">
                    <h2 class="display-6 fw-bold mb-4">Start Your Journey Today</h2>
                    <p class="text-muted mb-4">Fill out the registration form and our student success team will get back to you within 24 hours with course details, batch timings, and fee structures.</p>
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Registration Illustration" class="img-fluid w-50 d-none d-lg-block opacity-75">
                </div>
                
                <div class="col-lg-6 offset-lg-1">
                    <div class="registration-card">
                        <div class="bg-brand-blue text-white text-center py-4">
                            <h3 class="mb-0 fw-bold"><i class="fas fa-user-plus me-2"></i> Student Registration</h3>
                        </div>
                        <div class="p-4 p-md-5 bg-white">
                            <form id="registrationForm">
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label for="firstName" class="form-label fw-semibold">First Name</label>
                                        <input type="text" class="form-control" id="firstName" name="firstName" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="lastName" class="form-label fw-semibold">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" name="lastName" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="mobile" class="form-label fw-semibold">Mobile Number</label>
                                    <input type="tel" class="form-control" id="mobile" name="mobile" required>
                                </div>
                                <div class="mb-4">
                                    <label for="courseSelect" class="form-label fw-semibold">Select Course</label>
                                    <select class="form-select" id="courseSelect" name="courseId" required>
                                        <option value="" selected disabled>Choose your path...</option>
                                        <?php foreach ($courses as $course): ?>
                                            <option value="<?= $course['course_id'] ?>"><?= htmlspecialchars($course['title']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">Submit Application <i class="fas fa-paper-plane ms-2"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>