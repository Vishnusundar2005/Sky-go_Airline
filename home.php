<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SkyGo — Home</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0d6efd;
      --secondary: #6c757d;
      --success: #198754;
      --light: #f8f9fa;
      --dark: #212529;
      --sky-blue: #87CEEB;
      --deep-blue: #1E40AF;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom, var(--sky-blue), var(--light));
      min-height: 100vh;
    }
    
    .navbar {
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      background: rgba(13, 110, 253, 0.95) !important;
    }
    
    .hero-section {
      background: url('./assets/home\ flight.avif') no-repeat center center;
      background-size: cover;
      padding: 100px 0;
      position: relative;
    }
    
    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
    }
    
    .hero-content {
      position: relative;
      z-index: 1;
    }
    
    .card-hover {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .feature-icon {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 1rem;
    }
    
    .flight-path {
      position: relative;
      overflow: hidden;
      height: 100px;
    }
    
    .airplane {
      position: absolute;
      font-size: 2rem;
      color: var(--primary);
      animation: fly 15s linear infinite;
    }
    
    .airplane {
  display: inline-block;
  transform: rotate(90deg); /* rotate 90 degree horizontal */
  }
    @keyframes fly {
      0% { left: -50px; }
      100% { left: 100%; }
    }
    
    .btn-primary, .btn-success {
      padding: 12px 30px;
      border-radius: 50px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover, .btn-success:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .testimonial-card {
      border-left: 4px solid var(--primary);
    }
    
    .footer {
      background: var(--dark);
      color: white;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .hero-section {
        padding: 60px 0;
      }
      
      .display-4 {
        font-size: 2.5rem;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="home.php">
      <i class="bi bi-airplane-fill me-2"></i>SkyGo
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="btn btn-outline-light mx-2" href="display.php">User Login</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light mx-2" href="admin.php">Admin Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero-section text-white">
  <div class="container hero-content">
    <div class="row align-items-center">
      <div class="col-lg-8 mx-auto text-center">
        <h1 class="display-4 fw-bold mb-4">Travel The World With SkyGo</h1>
        <p class="lead mb-5">Experience the joy of flying with our premium services, competitive prices, and unmatched comfort.</p>
        <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
          <a href="display.php" class="btn btn-primary btn-lg">User Login</a>
          <a href="admin.php" class="btn btn-success btn-lg">Admin Login</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Flight Path Animation -->
<div class="flight-path bg-light py-4 d-none d-md-block">
  <i class="bi bi-airplane-fill airplane"></i>
</div>

<!-- Features Section -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Why Choose SkyGo?</h2>
      <p class="text-muted">We offer the best flying experience with these amazing features</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 card-hover border-0 shadow-sm">
          <div class="card-body text-center p-4">
            <i class="bi bi-speedometer2 feature-icon"></i>
            <h5 class="card-title">Fast Booking</h5>
            <p class="card-text">Book your flights in less than 2 minutes with our streamlined process.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 card-hover border-0 shadow-sm">
          <div class="card-body text-center p-4">
            <i class="bi bi-currency-dollar feature-icon"></i>
            <h5 class="card-title">Best Prices</h5>
            <p class="card-text">Get the most competitive prices with our price match guarantee.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 card-hover border-0 shadow-sm">
          <div class="card-body text-center p-4">
            <i class="bi bi-headset feature-icon"></i>
            <h5 class="card-title">24/7 Support</h5>
            <p class="card-text">Our customer support team is available round the clock to assist you.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- Testimonials -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">What Our Customers Say</h2>
      <p class="text-muted">Hear from travelers who have experienced SkyGo</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card card-hover border-0 shadow-sm testimonial-card">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <img src="assets/sarah.jpg" alt="Customer" class="rounded-circle me-3" width="60">
              <div>
                <h5 class="card-title mb-0">Sarah Johnson</h5>
                <p class="text-muted mb-0">Frequent Traveler</p>
              </div>
            </div>
            <p class="card-text">"SkyGo made my business trips so much easier. The booking process is seamless and their customer service is exceptional!"</p>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card card-hover border-0 shadow-sm testimonial-card">
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
              <img src="assets/michel.jpg" alt="Customer" class="rounded-circle me-3" width="60">
              <div>
                <h5 class="card-title mb-0">Michael Chen</h5>
                <p class="text-muted mb-0">Adventure Seeker</p>
              </div>
            </div>
            <p class="card-text">"I've traveled to 15 countries with SkyGo and every experience has been fantastic. Great prices and even better service!"</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 mb-4 mb-lg-0">
        <h3 class="fw-bold">Ready to Explore the World?</h3>
        <p class="mb-0">Join thousands of satisfied travelers and book your next flight with SkyGo</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <a href="display.php" class="btn btn-light btn-lg">Get Started</a>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer py-4">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h5><i class="bi bi-airplane-fill me-2"></i>SkyGo</h5>
        <p>Making air travel accessible and enjoyable for everyone.</p>
      </div>
      <div class="col-md-6 text-md-end">
        <p class="mb-0">&copy; 2025 SkyGo. All rights reserved.</p>
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>