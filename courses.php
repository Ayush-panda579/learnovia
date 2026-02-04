<?php 
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LearnOvia - Courses</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .card:hover {
      transform: scale(1.03);
      transition: all 0.3s ease;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    .course-title {
      text-align: center;
      margin: 40px 0 20px;
      color: #6b46c1;
      font-size: 36px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container py-4">
  <h2 class="course-title">Explore Our Courses</h2>
  
  <div class="row g-4">
    
    <!-- Web Development -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card h-100">
        <img src="image/Web Development.webp" class="card-img-top" alt="Web Development">
        <div class="card-body">
          <h5 class="card-title">Web Development</h5>
          <p class="card-text">Build websites and full-stack web apps using HTML, CSS, JavaScript, PHP, and more.</p>
          <a href="courses/Web Development/web-development.php" class="btn btn-primary">Click to Read</a>
        </div>
      </div>
    </div>

    <!-- Programming -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card h-100">
        <img src="image/Programming.webp" class="card-img-top" alt="Programming">
        <div class="card-body">
          <h5 class="card-title">Programming</h5>
          <p class="card-text">Learn Python, Java, C, and core programming logic to solve real-world problems.</p>
          <a href="courses/Programming/programming.php" class="btn btn-primary">Click to Read</a>
        </div>
      </div>
    </div>

    <!-- DSA -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card h-100">
        <img src="image/dsa.webp" class="card-img-top" alt="Data Structures & Algorithms">
        <div class="card-body">
          <h5 class="card-title">Data Structures & Algorithms</h5>
          <p class="card-text">Crack coding interviews and improve logic through detailed DSA topics.</p>
          <a href="courses/DSA/intro.php" class="btn btn-primary">Click to Read</a>
        </div>
      </div>
    </div>

    <!-- Mobile App Development -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card h-100">
        <img src="image/mobile app development.jpg" class="card-img-top" alt="Mobile App Development">
        <div class="card-body">
          <h5 class="card-title">Mobile App Development</h5>
          <p class="card-text">Build Android & iOS apps using Flutter, React Native, or Kotlin with real-world projects.</p>
          <a href="courses/Mobile App Development/mobileapp.php" class="btn btn-primary">Click to Read</a>
        </div>
      </div>
    </div>

    <!-- Cybersecurity -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card h-100">
        <img src="image/cyber.webp" class="card-img-top" alt="Cybersecurity">
        <div class="card-body">
          <h5 class="card-title">Cybersecurity</h5>
          <p class="card-text">Understand cyber threats, ethical hacking basics, and protecting digital assets.</p>
          <a href="courses/Cybersecurity/cybersecurity.php" class="btn btn-primary">Click to Read</a>
        </div>
      </div>
    </div>

    <!-- Machine Learning -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card h-100">
        <img src="image/ml.png" class="card-img-top" alt="Machine Learning">
        <div class="card-body">
          <h5 class="card-title">Machine Learning</h5>
          <p class="card-text">Intro to ML algorithms, data science, and building simple AI models.</p>
          <a href="courses/Machine Learning/machine-learning.php" class="btn btn-primary">Click to Read</a>
        </div>
      </div>
    </div>

    <!-- DBMS Basic to Advance and SQL -->
    <div class="col-lg-4 col-md-6 col-sm-12">
      <div class="card h-100">
        <img src="image/dbms.jpeg" class="card-img-top" alt="DBMS and SQL">
        <div class="card-body">
          <h5 class="card-title">DBMS Basic to Advance and SQL</h5>
          <p class="card-text">Master database management systems and SQL for efficient data storage and querying.</p>
          <a href="courses/DBMS/intro.php" class="btn btn-primary">Click to Read</a>
        </div>
      </div>
    </div>

   <!-- OPERATING SYSTEM USING LINUX -->
<div class="col-lg-4 col-md-6 col-sm-12">
  <div class="card h-100">
    <img src="image/Operating System using LINUX.jpg" class="card-img-top" alt="Operating System using LINUX">
    <div class="card-body">
      <h5 class="card-title">Operating System using LINUX</h5>
      <p class="card-text">
        Learn Linux concepts, shell scripting, file systems, process management, and commands with hands-on projects.
      </p>
      <a href="courses/operating_system/intro.php" class="btn btn-primary">Click to Read</a>
    </div>
  </div>
</div>


  </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>