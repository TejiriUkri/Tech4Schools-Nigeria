<?php
// PHP Form Handling for Booking/Contact
$form_status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_booking'])) {
    $school_name = htmlspecialchars($_POST['school_name']);
    $principal_name = htmlspecialchars($_POST['principal_name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    
    // In a production environment, you would insert this into a database or send an email via mail() or PHPMailer.
    // mail("admin@tech4schools.com", "New Booking from $school_name", "Details...");
    
    $form_status = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
        <strong>Success!</strong> Thank you, $school_name. We have received your booking request and will contact you shortly.
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech4Schools Nigeria | School Digital Innovation Partner</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; scroll-behavior: smooth; }
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0, 32, 96, 0.8), rgba(0, 32, 96, 0.9)), url('https://images.unsplash.com/photo-1509062522246-3755977927d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
            color: white;
            padding: 150px 0 100px;
        }
        .hero-title { font-weight: 700; font-size: 3rem; }
        .section-title { font-weight: 700; color: #002060; margin-bottom: 30px; position: relative; padding-bottom: 15px; }
        .section-title::after {
            content: ""; position: absolute; bottom: 0; left: 0; width: 60px; height: 4px; background-color: #ff9900;
        }
        .text-center .section-title::after { left: 50%; transform: translateX(-50%); }
        
        /* Cards */
        .program-card { transition: transform 0.3s; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .program-card:hover { transform: translateY(-10px); }
        .icon-box { font-size: 2.5rem; color: #ff9900; margin-bottom: 15px; }
        
        /* Gallery Styles */
        .gallery-card { transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer; }
        .gallery-card:hover { transform: scale(1.03); box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important; }
        .gallery-img { height: 250px; object-fit: cover; transition: opacity 0.3s ease; }
        .gallery-card:hover .gallery-img { opacity: 0.9; }

        /* Footer */
        footer { background-color: #001540; color: #fff; }
        footer a { color: #aaa; text-decoration: none; }
        footer a:hover { color: #ff9900; }
        .method-step { text-align: center; padding: 20px; }
        .method-step .circle {
            width: 80px; height: 80px; background: #002060; color: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold;
            margin: 0 auto 15px; border: 3px solid #ff9900;
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-root-margin="0px 0px -40%" data-bs-smooth-scroll="true">

    <!-- Navigation -->
    <nav id="mainNav" class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#" style="color: #002060 !important;">
                <i class="fas fa-laptop-code text-warning"></i> Tech4Schools <span class="text-dark">Nigeria</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="programsDropdown" role="button" data-bs-toggle="dropdown">
                            Programs
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#programs">Web Development</a></li>
                            <li><a class="dropdown-item" href="#programs">Mobile App Dev</a></li>
                            <li><a class="dropdown-item" href="#programs">Robotics & AI</a></li>
                            <li><a class="dropdown-item" href="#programs">Graphic Design</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="#benefits">Why Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="#partnership">Partnership</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Portals</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#login"><i class="fas fa-user-graduate"></i> Student Portal</a></li>
                            <li><a class="dropdown-item" href="#login"><i class="fas fa-users"></i> Parent Portal</a></li>
                            <li><a class="dropdown-item" href="#login"><i class="fas fa-school"></i> School Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#login"><i class="fas fa-cogs"></i> Admin Panel</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-warning fw-bold px-4" href="#book">Book a Demo</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section text-center text-md-start">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark mb-3 px-3 py-2 fs-6 rounded-pill">Your School Digital Innovation Partner</span>
                    <h1 class="hero-title mb-4">Empowering the Next Generation with Future-Ready Digital Skills.</h1>
                    <p class="lead mb-5">We partner with schools to teach learners practical technology skills that prepare them for university, entrepreneurship, and the future workplace.</p>
                    <div class="d-grid gap-3 d-sm-flex justify-content-md-start">
                        <a href="#book" class="btn btn-warning btn-lg px-4 fw-bold">Book a Free School Presentation</a>
                        <a href="#partnership" class="btn btn-outline-light btn-lg px-4 fw-bold">Become a Partner School</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us -->
    <section id="about" class="py-5 bg-light">
        <div class="container py-4">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title">About Us</h2>
                    <p>We are a team of experienced technology educators passionate about equipping young people with practical digital skills. As your <strong>School Digital Innovation Partner</strong>, we do more than just teach tech—we help schools strengthen their ICT programs, expose students to emerging technologies, and build practical skills aligned with today’s digital economy.</p>
                    
                    <h5 class="mt-4 fw-bold"><i class="fas fa-bullseye text-warning"></i> Our Mission</h5>
                    <p>To equip every learner with practical technology skills.</p>
                    
                    <h5 class="mt-4 fw-bold"><i class="fas fa-eye text-warning"></i> Our Vision</h5>
                    <p>To raise a generation of creators, innovators, and problem-solvers.</p>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4">Our Core Values</h4>
                            <div class="row g-3">
                                <div class="col-sm-6"><i class="fas fa-check-circle text-success me-2"></i> Excellence</div>
                                <div class="col-sm-6"><i class="fas fa-lightbulb text-warning me-2"></i> Innovation</div>
                                <div class="col-sm-6"><i class="fas fa-shield-alt text-primary me-2"></i> Integrity</div>
                                <div class="col-sm-6"><i class="fas fa-paint-brush text-danger me-2"></i> Creativity</div>
                                <div class="col-sm-6"><i class="fas fa-users text-info me-2"></i> Teamwork</div>
                                <div class="col-sm-6"><i class="fas fa-laptop-code text-secondary me-2"></i> Practical Learning</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Programs</h2>
                <p class="text-muted">Comprehensive, future-focused curriculum for students of all ages.</p>
            </div>
            <div class="row g-4">
                <!-- Program Cards (1-6) -->
                <div class="col-lg-4 col-md-6">
                    <div class="card program-card h-100 p-3">
                        <div class="card-body">
                            <div class="icon-box"><i class="fas fa-code"></i></div>
                            <h4 class="card-title fw-bold">Web Development</h4>
                            <p class="card-text text-muted">HTML, CSS, JavaScript, Responsive Websites, and Portfolio Projects.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card program-card h-100 p-3">
                        <div class="card-body">
                            <div class="icon-box"><i class="fas fa-mobile-alt"></i></div>
                            <h4 class="card-title fw-bold">Mobile App Dev</h4>
                            <p class="card-text text-muted">App Design, Flutter, Firebase, and Publishing Apps to stores.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card program-card h-100 p-3">
                        <div class="card-body">
                            <div class="icon-box"><i class="fas fa-robot"></i></div>
                            <h4 class="card-title fw-bold">Robotics</h4>
                            <p class="card-text text-muted">Robot Building, Sensors, Arduino, Programming, and Electronics.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card program-card h-100 p-3">
                        <div class="card-body">
                            <div class="icon-box"><i class="fas fa-brain"></i></div>
                            <h4 class="card-title fw-bold">Artificial Intelligence</h4>
                            <p class="card-text text-muted">AI Tools, ChatGPT, Prompt Engineering, Image/Video Gen, Productivity.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card program-card h-100 p-3">
                        <div class="card-body">
                            <div class="icon-box"><i class="fas fa-bezier-curve"></i></div>
                            <h4 class="card-title fw-bold">Graphic Design</h4>
                            <p class="card-text text-muted">Canva, Photoshop, Logo Design, Branding, and Social Media Graphics.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card program-card h-100 p-3">
                        <div class="card-body">
                            <div class="icon-box"><i class="fas fa-video"></i></div>
                            <h4 class="card-title fw-bold">Video Production</h4>
                            <p class="card-text text-muted">Camera Basics, Editing, Animation, AI Video Creation, YouTube Content.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Teaching Method -->
            <div class="mt-5 pt-5 border-top">
                <h3 class="text-center fw-bold mb-4">Our Teaching Method</h3>
                <div class="row text-center g-3">
                    <div class="col-4 col-md-2 method-step"><div class="circle">1</div><b>Learn</b></div>
                    <div class="col-4 col-md-2 method-step"><div class="circle">2</div><b>Practice</b></div>
                    <div class="col-4 col-md-2 method-step"><div class="circle">3</div><b>Build</b></div>
                    <div class="col-4 col-md-2 method-step"><div class="circle">4</div><b>Present</b></div>
                    <div class="col-4 col-md-2 method-step"><div class="circle">5</div><b>Feedback</b></div>
                    <div class="col-4 col-md-2 method-step"><div class="circle">6</div><b>Certify</b></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="py-5 bg-light">
        <div class="container py-4">
            <div class="row g-5">
                <!-- Why Choose Us -->
                <div class="col-lg-4">
                    <h2 class="section-title">Why Choose Us?</h2>
                    <ul class="list-group list-group-flush shadow-sm">
                        <li class="list-group-item"><i class="fas fa-chalkboard-teacher text-primary me-2"></i> Experienced Trainers</li>
                        <li class="list-group-item"><i class="fas fa-tools text-primary me-2"></i> Practical Hands-on Learning</li>
                        <li class="list-group-item"><i class="fas fa-book-open text-primary me-2"></i> Modern Curriculum</li>
                        <li class="list-group-item"><i class="fas fa-project-diagram text-primary me-2"></i> Industry-Based Projects</li>
                        <li class="list-group-item"><i class="fas fa-clock text-primary me-2"></i> Flexible Timetable</li>
                        <li class="list-group-item"><i class="fas fa-trophy text-primary me-2"></i> Competitions & Exhibitions</li>
                    </ul>
                </div>
                <!-- Benefits to School -->
                <div class="col-lg-4">
                    <h2 class="section-title">Benefits to School</h2>
                    <div class="bg-white p-4 rounded shadow-sm h-100">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i> Enhances the school's reputation</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i> Makes the school stand out</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i> Improves learners' digital literacy</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i> Creates competition opportunities</li>
                            <li class="mb-2"><i class="fas fa-star text-warning me-2"></i> International-standard curriculum</li>
                        </ul>
                    </div>
                </div>
                <!-- Benefits to Students -->
                <div class="col-lg-4">
                    <h2 class="section-title">Benefits to Students</h2>
                    <div class="bg-white p-4 rounded shadow-sm h-100">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="fas fa-user-graduate text-success me-2"></i> Build apps & websites</li>
                            <li class="mb-2"><i class="fas fa-user-graduate text-success me-2"></i> Develop logical thinking</li>
                            <li class="mb-2"><i class="fas fa-user-graduate text-success me-2"></i> Solve real-life problems</li>
                            <li class="mb-2"><i class="fas fa-user-graduate text-success me-2"></i> Build professional portfolios</li>
                            <li class="mb-2"><i class="fas fa-user-graduate text-success me-2"></i> Prepare for future careers</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW: Gallery Section -->
    <section id="gallery" class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Gallery</h2>
                <p class="text-muted">A glimpse into our interactive and hands-on learning environments.</p>
            </div>
            <div class="row g-4">
                <!-- Gallery Item 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm gallery-card overflow-hidden">
                        <!-- High quality Unsplash placeholder images representing the categories -->
                        <img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=600&q=80" class="card-img-top gallery-img" alt="Coding Classes">
                        <div class="card-body text-center bg-light">
                            <h5 class="fw-bold mb-0"><i class="fas fa-laptop-code text-primary me-2"></i> Coding Classes</h5>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm gallery-card overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&w=600&q=80" class="card-img-top gallery-img" alt="Robotics">
                        <div class="card-body text-center bg-light">
                            <h5 class="fw-bold mb-0"><i class="fas fa-robot text-primary me-2"></i> Robotics</h5>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm gallery-card overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&w=600&q=80" class="card-img-top gallery-img" alt="Students Presenting Projects">
                        <div class="card-body text-center bg-light">
                            <h5 class="fw-bold mb-0"><i class="fas fa-chalkboard-teacher text-primary me-2"></i> Student Presentations</h5>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm gallery-card overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=600&q=80" class="card-img-top gallery-img" alt="Certificates">
                        <div class="card-body text-center bg-light">
                            <h5 class="fw-bold mb-0"><i class="fas fa-award text-primary me-2"></i> Certificates</h5>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm gallery-card overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&w=600&q=80" class="card-img-top gallery-img" alt="Workshops">
                        <div class="card-body text-center bg-light">
                            <h5 class="fw-bold mb-0"><i class="fas fa-users-cog text-primary me-2"></i> Workshops</h5>
                        </div>
                    </div>
                </div>
                <!-- Gallery Item 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm gallery-card overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=600&q=80" class="card-img-top gallery-img" alt="AI Projects">
                        <div class="card-body text-center bg-light">
                            <h5 class="fw-bold mb-0"><i class="fas fa-brain text-primary me-2"></i> AI Projects</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partnership & Certification -->
    <section id="partnership" class="py-5 text-white" style="background-color: #002060;">
        <div class="container py-4">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4">School Partnership Models</h2>
                    <p class="lead">We integrate seamlessly with your school's structure. Choose a model that works for you:</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <span class="badge bg-light text-dark p-3 fs-6 rounded-pill">Weekly Classes</span>
                        <span class="badge bg-light text-dark p-3 fs-6 rounded-pill">Holiday Bootcamp</span>
                        <span class="badge bg-light text-dark p-3 fs-6 rounded-pill">Weekend Academy</span>
                        <span class="badge bg-light text-dark p-3 fs-6 rounded-pill">After-school Club</span>
                        <span class="badge bg-light text-dark p-3 fs-6 rounded-pill">Full ICT Curriculum Support</span>
                        <span class="badge bg-light text-dark p-3 fs-6 rounded-pill">Teacher Training</span>
                    </div>
                    
                    <div class="mt-5">
                        <h4 class="fw-bold text-warning">Pricing</h4>
                        <p class="fs-5 border-start border-4 border-warning ps-3"><em>Contact us for a customized quotation based on your school's unique needs and student population.</em></p>
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <div class="bg-white text-dark p-5 rounded shadow">
                        <h3 class="fw-bold mb-3"><i class="fas fa-certificate text-warning"></i> Certification</h3>
                        <p>Learners receive verifiable certificates after completing each level of our program:</p>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item bg-transparent"><strong>Level 1:</strong> Beginner</li>
                            <li class="list-group-item bg-transparent"><strong>Level 2:</strong> Intermediate</li>
                            <li class="list-group-item bg-transparent"><strong>Level 3:</strong> Advanced</li>
                        </ul>
                        <p class="text-muted small">Our certificate verification portal is available for parents and schools to track student progress.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ & Booking Section -->
    <section id="book" class="py-5">
        <div class="container py-4">
            <div class="row g-5">
                <!-- FAQ -->
                <div class="col-lg-6">
                    <h2 class="section-title">Frequently Asked Questions</h2>
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">How many students can participate?</button></h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Our programs are scalable. We can handle entire classrooms, selected clubs, or specific grade levels depending on the school's preference.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Do you provide computers?</button></h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">We primarily utilize the school's existing ICT lab. However, we can discuss hardware provisioning or mobile robotics kits depending on the partnership model.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Can classes be held during school hours?</button></h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Yes. We can integrate our curriculum directly into your standard timetable as the main ICT subject, or offer it as an extracurricular activity.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">Do you organize competitions?</button></h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Absolutely! We host inter-school Coding Challenges, Robotics Exhibitions, and Tech Summits to allow students to showcase their talents.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Form -->
                <div class="col-lg-6">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                            <h3 class="fw-bold mb-4">Book a Free Demonstration</h3>
                            <p class="text-muted mb-4">Request a free presentation at your school. Let us show your administration the impact of practical tech education.</p>
                            
                            <?= $form_status; // Display success message if form is submitted ?>
                            
                            <form action="#book" method="POST">
                                <div class="mb-3">
                                    <label class="form-label">School Name</label>
                                    <input type="text" name="school_name" class="form-control" required>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Principal's Name</label>
                                        <input type="text" name="principal_name" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Contact Number</label>
                                        <input type="tel" name="phone" class="form-control" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Estimated Students</label>
                                        <input type="number" name="students" class="form-control">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Preferred Date for Presentation</label>
                                    <input type="date" name="pref_date" class="form-control" required>
                                </div>
                                <button type="submit" name="submit_booking" class="btn btn-warning w-100 fw-bold py-2">Submit Request</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer / Contact -->
    <footer class="pt-5 pb-3">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6">
                    <h4 class="fw-bold text-white mb-3"><i class="fas fa-laptop-code text-warning"></i> Tech4Schools</h4>
                    <p>Your School Digital Innovation Partner, preparing learners for the digital world.</p>
                    <div class="mt-3">
                        <a href="#" class="me-3 fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold text-white mb-3">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-map-marker-alt text-warning me-2"></i> 123 Education Way, Lagos, Nigeria</li>
                        <li class="mb-2"><i class="fas fa-phone-alt text-warning me-2"></i> +234 800 000 0000</li>
                        <li class="mb-2"><i class="fab fa-whatsapp text-warning me-2"></i> +234 800 000 0001</li>
                        <li class="mb-2"><i class="fas fa-envelope text-warning me-2"></i> info@tech4schools.ng</li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="fw-bold text-white mb-3">Portals & Links</h5>
                    <div class="row">
                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="#">Student Portal</a></li>
                                <li class="mb-2"><a href="#">Parent Portal</a></li>
                                <li class="mb-2"><a href="#">School Dashboard</a></li>
                                <li class="mb-2"><a href="#">Blog</a></li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="#">Verify Certificate</a></li>
                                <li class="mb-2"><a href="#">Event Registration</a></li>
                                <li class="mb-2"><a href="#gallery">Gallery</a></li>
                                <li class="mb-2"><a href="#">Admin Login</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="mt-4 mb-3 border-secondary">
            <div class="text-center text-muted small">
                &copy; <?= date("Y"); ?> Tech4Schools Nigeria. All Rights Reserved. Designed for Future Innovators.
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
