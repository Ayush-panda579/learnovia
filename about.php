<?php
// Include the header
include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="section-div">
                <h2 class="section-title">About Us</h2>
                <div class="about-container">
                    <p>Welcome to <strong>LearnOvia</strong>, your premier destination for online learning. We are committed to helping millions of learners unlock their potential by offering expertly crafted courses, interactive modules, and personalized learning paths tailored to meet individual needs.</p>
                    <p><strong>Our Mission:</strong> To make high-quality education accessible to everyone, everywhere. Whether you're a student, a professional, or a lifelong learner, LearnOvia provides a platform that supports your goals at every step of the way.</p>
                    <p><strong>Our Vision:</strong> Empowering the global community through transformative learning experiences, one course at a time.</p>
                    <p>Founded by a group of passionate educators and technologists, LearnOvia blends technology with teaching excellence to bring learning closer to your fingertips.</p>
                    <p><strong>Why Choose LearnOvia?</strong></p>
                    <ul>
                        <li><i class="fas fa-chalkboard-teacher me-2"></i>Expert instructors from top institutions</li>
                        <li><i class="fas fa-tasks me-2"></i>Interactive assignments and quizzes</li>
                        <li><i class="fas fa-tachometer-alt me-2"></i>Track your progress with dashboards</li>
                        <li><i class="fas fa-certificate me-2"></i>Certification upon course completion</li>
                        <li><i class="fas fa-mobile-alt me-2"></i>Mobile-friendly and 24/7 access</li>
                    </ul>
                    <div class="about-image text-center">
                        <img src="image/photo.png" alt="About LearnOvia" class="img-fluid rounded">
                    </div>
                </div>
            </div>

            <div class="section-div">
                <h3 class="section-title">Our Highlights</h3>
                <div class="about-highlights row g-4">
                    <div class="col-md-6">
                        <div class="highlight-card p-4 text-center rounded shadow-sm h-100">
                            <span class="feature-icon display-4 mb-3"><i class="fas fa-rocket"></i></span>
                            <h4 class="fw-bold">Our Mission</h4>
                            <p>To make high-quality education available to every learner across the globe, using technology to bridge the gap.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="highlight-card p-4 text-center rounded shadow-sm h-100">
                            <span class="feature-icon display-4 mb-3"><i class="fas fa-lightbulb"></i></span>
                            <h4 class="fw-bold">Our Vision</h4>
                            <p>To empower learners with skills for the future, foster curiosity, and nurture a lifelong love for learning.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-div about-quote text-center">
                <blockquote class="blockquote">
                    <p>“Education is the most powerful weapon which you can use to change the world.” – Nelson Mandela</p>
                </blockquote>
            </div>
        </div>
    </div>
</div>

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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .section-title {
        color: #6b46c1;
        font-weight: bold;
        margin-bottom: 20px;
        margin-top: 30px;
        text-align: center;
    }
    .section-div {
        margin-bottom: 30px;
        padding: 20px;
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .about-container {
        max-width: 800px;
        margin: 0 auto;
        text-align: left;
    }
    .about-container p {
        margin-bottom: 15px;
        line-height: 1.6;
    }
    .about-container ul {
        list-style: none;
        padding-left: 0;
        margin-bottom: 20px;
    }
    .about-container ul li {
        margin-bottom: 10px;
        font-size: 1.1rem;
        color: #333;
    }
    .about-container ul li i {
        color: #6b46c1;
    }
    .about-image {
        margin-top: 20px;
    }
    .about-image img {
        max-width: 100%;
        height: auto;
    }
    .about-highlights {
        margin-top: 20px;
    }
    .highlight-card {
        background: white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .highlight-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .feature-icon {
        color: #6b46c1;
    }
    .about-quote {
        background-color: #e9f7ef;
        padding: 30px;
        border-radius: 5px;
        margin-top: 20px;
    }
    .about-quote p {
        font-size: 1.2rem;
        font-style: italic;
        color: #333;
    }
    .footer {
        background-color: #f0f5ff;
        padding: 20px 0;
        text-align: center;
        color: #333;
    }
    @media (max-width: 768px) {
        .about-container {
            padding: 0 15px;
        }
        .about-quote p {
            font-size: 1rem;
        }
    }
</style>
</body>
</html>