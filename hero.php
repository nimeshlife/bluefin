<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DMarket - Aquarium Fish Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* General styling */
    body { font-family: 'Segoe UI', sans-serif; }
    
    /* Hero section */
    .hero {
      background: url('hero-image.jpg') center/cover no-repeat;
      color: #fff;
      height: 80vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.4);
    }
    .hero-content {
      position: relative;
      z-index: 1;
    }
    .hero h1 { font-size: 3rem; font-weight: 700; }
    .hero p { font-size: 1.25rem; margin-bottom: 1.5rem; }
    
    /* Featured fish cards */
    .fish-card img { height: 200px; object-fit: cover; border-radius: 10px; }
    .fish-card { transition: transform 0.3s, box-shadow 0.3s; }
    .fish-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
    .fish-card .card-title { font-weight: 600; font-size: 1.1rem; }
    .fish-card .card-price { color: #0d6efd; font-weight: 700; }
    
    /* Categories */
    .category-btn { border-radius: 50px; margin: 0.25rem; }
    
    /* Why choose us */
    .feature-box { text-align: center; padding: 1rem; }
    .feature-box i { font-size: 2rem; color: #0d6efd; margin-bottom: 0.5rem; }
    
    /* Footer */
    footer { background: #f8f9fa; padding: 2rem 0; }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">DMarket</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="#">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <h1>Exotic Aquarium Fish</h1>
    <p>Premium quality fish delivered to your doorstep</p>
    <a href="#featured-fish" class="btn btn-primary btn-lg">Shop Now</a>
  </div>
</section>

<!-- FEATURED FISH -->
<section id="featured-fish" class="py-5">
  <div class="container">
    <h2 class="mb-4">Featured Fish</h2>
    <div class="row g-4">
      <?php 
      // Example loop; replace with real DB query
      $featuredFish = [
        ['name'=>'Neon Tetra','image'=>'neon.jpg','price'=>150],
        ['name'=>'Goldfish','image'=>'goldfish.jpg','price'=>300],
        ['name'=>'Betta','image'=>'betta.jpg','price'=>250],
        ['name'=>'Angelfish','image'=>'angelfish.jpg','price'=>400],
      ];
      foreach($featuredFish as $fish): ?>
        <div class="col-md-6 col-lg-3">
          <div class="card fish-card h-100">
            <img src="<?php echo $fish['image']; ?>" class="card-img-top" alt="<?php echo $fish['name']; ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?php echo $fish['name']; ?></h5>
              <p class="card-price">Rs. <?php echo $fish['price']; ?></p>
              <a href="res.php?fish=<?php echo $fish['name']; ?>" class="btn btn-primary mt-auto">View</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="mb-4">Browse by Category</h2>
    <div class="d-flex flex-wrap justify-content-center">
      <button class="btn btn-outline-primary category-btn">Goldfish</button>
      <button class="btn btn-outline-primary category-btn">Neon Tetra</button>
      <button class="btn btn-outline-primary category-btn">Betta</button>
      <button class="btn btn-outline-primary category-btn">Angelfish</button>
      <button class="btn btn-outline-primary category-btn">Guppies</button>
    </div>
  </div>
</section>

<!-- WHY CHOOSE US -->
<section class="py-5">
  <div class="container">
    <h2 class="mb-4 text-center">Why Choose DMarket?</h2>
    <div class="row g-4">
      <div class="col-md-3 feature-box">
        <i class="bi bi-heart-fill"></i>
        <p>Healthy Fish</p>
      </div>
      <div class="col-md-3 feature-box">
        <i class="bi bi-truck"></i>
        <p>Fast Delivery</p>
      </div>
      <div class="col-md-3 feature-box">
        <i class="bi bi-patch-check-fill"></i>
        <p>Quality Guarantee</p>
      </div>
      <div class="col-md-3 feature-box">
        <i class="bi bi-info-circle-fill"></i>
        <p>Expert Advice</p>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container text-center">
    <p>&copy; 2026 DMarket. All Rights Reserved.</p>
    <div>
      <a href="#" class="me-2">Facebook</a>
      <a href="#" class="me-2">Instagram</a>
      <a href="#">Twitter</a>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</body>
</html>
