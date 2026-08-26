<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LankaTech Institute of IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Include all your original CSS here -->
    <style>
        html { scroll-behavior: smooth; }
        body { background-color: #f4f7f9; color: #333; font-family: 'Segoe UI', sans-serif; }
        .bg-white-section { background-color: #ffffff; }
        .bg-brand-blue { background: linear-gradient(135deg, #0d6efd 0%, #009dff 100%); }
        .bg-brand-dark { background-color: #1e293b; }
        .text-brand-blue { color: #0d6efd; }
        .top-bar { font-size: 0.85rem; padding: 5px 0; border-bottom: 2px solid #0d6efd; }
        .navbar { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(10px); }
        .nav-link { position: relative; font-weight: 600; margin: 0 5px; transition: color 0.3s ease; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: 0; left: 0; background-color: #0d6efd; transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
        .carousel-item img { height: 75vh; object-fit: cover; filter: brightness(0.5); }
        .carousel-caption { bottom: 30%; animation: fadeIn 1.5s ease; }
        .achievement-card { transition: transform 0.3s ease, box-shadow 0.3s ease; background-color: #ffffff; }
        .achievement-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(13, 110, 253, 0.1); }
        .course-card { border: none; border-radius: 15px; background: #ffffff; transition: all 0.4s ease; overflow: hidden; border-top: 4px solid transparent; }
        .course-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(13, 110, 253, 0.15); border-top: 4px solid #0d6efd; }
        .course-icon { transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .course-card:hover .course-icon { transform: scale(1.2) rotate(5deg); color: #009dff !important; }
        .registration-card { background: #ffffff; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.08); border: 1px solid rgba(0,0,0,0.05); overflow: hidden; }
        .form-control, .form-select { border-radius: 8px; padding: 12px; border: 1px solid #dee2e6; transition: all 0.3s; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2); border-color: #0d6efd; }
        .section-padding { padding: 90px 0; }
        .social-icon { display: inline-block; color: #ffffff; background: rgba(255,255,255,0.1); width: 40px; height: 40px; line-height: 40px; border-radius: 50%; text-align: center; margin: 0 5px; transition: all 0.3s ease; }
        .social-icon:hover { background: #0d6efd; transform: translateY(-3px); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <div class="bg-brand-dark text-white top-bar d-none d-md-block">
    <div class="container">
        <div class="row align-items-center">

            <!-- Left -->
            <div class="col-md-6 text-start">
                <i class="fas fa-envelope text-brand-blue me-2"></i> info@lankatech.lk
            </div>

           

            <!-- Right (Phone + Social Icons) -->
            <div class="col-md-6 text-end">
                <i class="fas fa-phone-alt text-brand-blue me-2"></i> +94 11 234 5678

                <!-- Social Icons -->
                <a href="#" class="text-white ms-3">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="text-white ms-3">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="text-white ms-3">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>

        </div>
    </div>
</div>
