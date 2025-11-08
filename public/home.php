<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Modern Ordering System</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
     <a class="navbar-brand d-flex align-items-center" href="#hero">
      <img src="assets/img/logo.png" alt="Logo" width="40" height="40" class="d-inline-block align-text-top me-2">
      <span class="fw-bold">Burp<span style = "color: orange;">Ger</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
            aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="#howitworks">How It Works</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Order</a></li>
        <li class="nav-item">
  <button class="btn btn-navbar-login ms-2" data-bs-toggle="modal" data-bs-target="#loginModal">
    Login
  </button>
</li>

    </ul>
    </div>
  </div>
</nav>

<!-- HERO SECTION -->
<!-- <section id="hero" class="hero-section d-flex align-items-center">
  <div class="container">
    <div class="row align-items-center justify-content-center text-center text-lg-start"> -->
      <!-- Text Column -->
      <!-- <div class="col-lg-6 reveal">
        <h1 class="display-5 fw-bold">Order Your Favorite Meals Instantly</h1>
        <p class="lead mt-3">Fast, modern, and secure ordering system.</p>
        <a href="#menu" class="btn btn-hero btn-lg mt-3">See Menu</a>
      </div> -->

      <!-- Image Column -->
      <!-- <div class="col-lg-6 reveal">
        <img src="assets/icons/heroc.png" alt="Hero Product" class="img-fluid hero-img">
      </div>
    </div>
   
  </div>
</section> -->
<section id="hero" class="hero-section d-flex align-items-center">
  <div class="container text-center text-lg-start">
    <div class="row align-items-center justify-content-center">
      <!-- Text Column -->
      <div class="col-lg-6 reveal">
        <h1 class="display-5 fw-bold">Order Your Favorite Meals Instantly</h1>
        <p class="lead mt-3">Fast, modern, and secure ordering system.</p>
        <a href="#menu" class="btn btn-hero btn-lg mt-3 " data-bs-toggle="modal" data-bs-target="#loginModal">Order Now</a>

        <!-- Hero Image Selector Cards -->
       

      </div>

      <!-- Image Column -->
      <div class="col-lg-6 reveal">
       <img src="assets/icons/heroc.png" alt="Hero Product" class="img-fluid hero-img">
      </div>
    </div>
  </div>
</section>



<!-- MENU SECTION -->
<section id="menu" class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-4 text-center reveal">Our Menu</h2>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal stagger">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Pizza">
          <div class="card-body">
            <h5 class="card-title">Pizza</h5>
            <p class="card-text">$12.99</p>
            <a href="#contact" class="btn btn-outline-primary btn-sm">Order Now</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal stagger">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Burger">
          <div class="card-body">
            <h5 class="card-title">Burger</h5>
            <p class="card-text">$8.99</p>
            <a href="#contact" class="btn btn-outline-primary btn-sm">Order Now</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 reveal stagger">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Sushi">
          <div class="card-body">
            <h5 class="card-title">Sushi</h5>
            <p class="card-text">$14.99</p>
            <a href="#contact" class="btn btn-outline-primary btn-sm">Order Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS SECTION -->
<section id="howitworks" class="py-5">
  <div class="container">
    <h2 class="mb-4 text-center reveal">How It Works</h2>
    <div class="row g-4">
      <div class="col-md-4 reveal stagger">
        <div class="text-center p-4 bg-white shadow-sm rounded">
          <h5>1. Choose</h5>
          <p>Select your favorite meals from our menu.</p>
        </div>
      </div>
      <div class="col-md-4 reveal stagger">
        <div class="text-center p-4 bg-white shadow-sm rounded">
          <h5>2. Order</h5>
          <p>Add items to your cart and checkout securely.</p>
        </div>
      </div>
      <div class="col-md-4 reveal stagger">
        <div class="text-center p-4 bg-white shadow-sm rounded">
          <h5>3. Enjoy</h5>
          <p>Receive your order fast and hot at your doorstep.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT / ORDER SECTION -->
<section id="contact" class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-4 text-center reveal">Place Your Order</h2>
    <form class="reveal" id="orderForm">
      <div class="row g-3">
        <div class="col-md-6">
          <input type="text" class="form-control" placeholder="Name" required>
        </div>
        <div class="col-md-6">
          <input type="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="col-12">
          <textarea class="form-control" placeholder="Your Order Details" rows="4" required></textarea>
        </div>
        <div class="col-12 text-center">
          <button type="submit" class="btn btn-primary">Submit Order</button>
        </div>
      </div>
      <div id="formMsg" class="mt-3 text-center"></div>
    </form>
  </div>
</section>

<!-- FOOTER -->
<footer class="py-3 bg-dark text-white text-center">
  &copy; <span id="year"></span> OrderNow
</footer>
<!-- Bottom Navigation for Mobile -->
<!-- Bottom Navigation for Mobile -->
<nav id="bottomNav" class="navbar navbar-dark bg-dark fixed-bottom d-flex justify-content-around d-lg-none">
  <a class="nav-link text-center text-white" href="#hero">
    <i class="bi bi-house-door-fill"></i><br>Home
  </a>
  <a class="nav-link text-center text-white" href="#menu">
    <i class="bi bi-card-list"></i><br>Menu
  </a>
  <a class="nav-link text-center text-white" href="#howitworks">
    <i class="bi bi-gear-fill"></i><br>How It Works
  </a>
  <a class="nav-link text-center text-white" href="#contact">
    <i class="bi bi-basket-fill"></i><br>Order
  </a>
</nav>
<!-- Login Modal -->
<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="loginModalLabel">Login to Your Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="loginForm">
          
          <!-- Name Field -->
          <!-- <div class="input-group mb-3">
            <span class="input-group-text bg-orange text-white">
              <i class="bi bi-person-fill"></i>
            </span>
            <input type="text" class="form-control" id="loginName" placeholder="Full Name" required>
          </div> -->

          <!-- Email Field -->
          <div class="input-group mb-3">
            <span class="input-group-text bg-orange text-white">
              <i class="bi bi-envelope-fill"></i>
            </span>
            <input type="email" class="form-control" id="loginEmail" placeholder="Email" required>
          </div>

          <!-- Password Field -->
          <div class="input-group mb-3">
            <span class="input-group-text bg-orange text-white">
              <i class="bi bi-lock-fill"></i>
            </span>
            <input type="password" class="form-control" id="loginPassword" placeholder="Password" required>
          </div>

          <!-- Remember Me -->
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="rememberMe">
            <label class="form-check-label" for="rememberMe">Remember me</label>
          </div>

          <button type="submit" class="btn btn-orange w-100">Login</button>
        </form>

        <p class="mt-3 text-center">
          Don't have an account? <a href="#register" class="text-orange">Register</a>
        </p>
      </div>
    </div>
  </div>
</div>




<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>
</body>
</html>
