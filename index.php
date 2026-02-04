<?php
// Include the header
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnOvia - HomePage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        .hero-slider .carousel-item {
            height: 80vh;
            background: #000;
        }
        .hero-slider .carousel-item img {
            object-fit: cover;
            height: 100%;
            opacity: 0.7;
        }
        .carousel-caption {
            top: 50%;
            transform: translateY(-50%);
            bottom: auto;
            text-shadow: 0 2px 4px rgba(0,0,0,0.6);
        }
        .feature-card {
            background: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .feature-icon {
            color: #6b46c1;
        }
        .btn-primary, .btn-light {
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #5a38a5;
            transform: scale(1.05);
        }
        .btn-light:hover {
            background-color: #e2e6ea;
            transform: scale(1.05);
        }
        .footer {
            background-color: #f0f5ff;
            padding: 20px 0;
            text-align: center;
            color: #333;
        }
        @media (max-width: 768px) {
            .hero-slider .carousel-item {
                height: 60vh;
            }
            .carousel-caption h1 {
                font-size: 1.8rem;
            }
            .carousel-caption p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Slider -->
    <section class="hero-slider">
        <div id="learnOviaCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#learnOviaCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#learnOviaCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#learnOviaCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="10000">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3" class="d-block w-100" alt="Structured Courses">
                    <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                        <h1 class="display-4 fw-bold text-white">Welcome to LearnOvia</h1>
                        <p class="lead text-white">Discover expertly crafted courses to master new skills.</p>
                        <div class="d-flex align-items-center gap-4 mt-3">
                            <a href="courses.php" class="btn btn-primary btn-lg rounded-pill">Get Started</a>
                            <a href="https://youtu.be/nPxCYOO1e44?si=vMsG28fqBZ97XQLH" class="glightbox d-inline-flex align-items-center gap-2 text-decoration-none">
                                <i class="bi bi-play-circle fs-3 text-white"></i>
                                <span class="text-white">Watch Video</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="10000">
                    <img src="image/handsonLearning.png" class="d-block w-100" alt="Hands-On Learning">
                    <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                        <h1 class="display-4 fw-bold text-white">Hands-On Learning</h1>
                        <p class="lead text-white">Build skills with interactive projects and exercises.</p>
                        <div class="d-flex align-items-center gap-4 mt-3">
                            <a href="courses.php" class="btn btn-primary btn-lg rounded-pill">Get Started</a>
                            <a href="https://youtu.be/nPxCYOO1e44?si=vMsG28fqBZ97XQLH" class="glightbox d-inline-flex align-items-center gap-2 text-decoration-none">
                                <i class="bi bi-play-circle fs-3 text-white"></i>
                                <span class="text-white">Watch Video</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="10000">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40" class="d-block w-100" alt="Personalized Experience">
                    <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                        <h1 class="display-4 fw-bold text-white">Personalized Experience</h1>
                        <p class="lead text-white">Track your progress with a secure, tailored platform.</p>
                        <div class="d-flex align-items-center gap-4 mt-3">
                            <a href="../courses.php" class="btn btn-primary btn-lg rounded-pill">Get Started</a>
                            <a href="https://youtu.be/nPxCYOO1e44?si=vMsG28fqBZ97XQLH" class="glightbox d-inline-flex align-items-center gap-2 text-decoration-none">
                                <i class="bi bi-play-circle fs-3 text-white"></i>
                                <span class="text-white">Watch Video</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#learnOviaCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#learnOviaCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features py-5 bg-light">
        <div class="container">
            <h2 class="mb-5 text-center fw-bold">Why Choose LearnOvia?</h2>
            <div class="row g-4">
                <div class="col-md-4 col-sm-6">
                    <div class="feature-card p-4 text-center rounded shadow-sm h-100">
                        <span class="feature-icon display-4 mb-3">📚</span>
                        <h4 class="fw-bold">Structured Courses</h4>
                        <p>Curated content for beginners and experts to accelerate learning.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="feature-card p-4 text-center rounded shadow-sm h-100">
                        <span class="feature-icon display-4 mb-3">💻</span>
                        <h4 class="fw-bold">Interactive Practice</h4>
                        <p>Real-world projects and exercises to hone your skills.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="feature-card p-4 text-center rounded shadow-sm h-100">
                        <span class="feature-icon display-4 mb-3">🔐</span>
                        <h4 class="fw-bold">Personalized & Secure</h4>
                        <p>Track progress with a secure, user-focused platform.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta text-center bg-primary text-white py-5">
        <div class="container">
            <h2 class="mb-4 fw-bold">Join the Learning Revolution</h2>
            <p class="lead mb-4">Start your journey with thousands of learners worldwide!</p>
            <a href="courses.php" class="btn btn-light btn-lg rounded-pill">Get Started</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-light py-4">
        <div class="container text-center">
            <p>© <?php echo date('Y'); ?> LearnOvia. All rights reserved.</p>
            <p>
                <a href="about.php" class="text-decoration-none text-dark">About</a> | 
                <a href="contact.php" class="text-decoration-none text-dark">Contact</a> | 
                <a href="privacy.php" class="text-decoration-none text-dark">Privacy Policy</a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>