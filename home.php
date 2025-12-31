<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DMarket - Aquarium Fish Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body { font-family: 'Segoe UI', sans-serif; }

    /* HERO CAROUSEL */
    .hero-carousel .carousel-item { height: 80vh; background-size: cover; background-position: center; }
    .hero-carousel .carousel-caption { background: rgba(0,0,0,0.4); padding: 2rem; border-radius: 10px; }
    .hero-carousel h1 { font-size: 3rem; font-weight: 700; }
    .hero-carousel p { font-size: 1.25rem; }

    /* Featured Fish Cards */
    .fish-card img { height: 200px; object-fit: cover; border-radius: 10px; }
    .fish-card { transition: transform 0.3s, box-shadow 0.3s; }
    .fish-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
    .fish-card .card-title { font-weight: 600; font-size: 1.1rem; }
    .fish-card .card-price { color: #0d6efd; font-weight: 700; }

    /* Categories */
    .category-btn { border-radius: 50px; margin: 0.25rem; transition: 0.3s; }
    .category-btn:hover { background: #0d6efd; color: #fff; }

    /* Feature Boxes */
    .feature-box { text-align: center; padding: 1rem; transition: transform 0.3s; }
    .feature-box i { font-size: 2rem; color: #0d6efd; margin-bottom: 0.5rem; }
    .feature-box:hover { transform: translateY(-5px); }

    /* Footer */
    footer { background: #f8f9fa; padding: 2rem 0; }
    <style>
  body {
    padding-top: 110px; /* adjust to navbar height */
  }
  main {

    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 equal columns */
    gap: 1.5rem; /* spacing between cards */
    justify-items:stretch; /* centers each card horizontally */
    align-items: start;    /* aligns cards to the top vertically in their cell */
    padding-left:67px;
   
}

  main .card {
    width: 100%;
    max-width: 400px;
    display: flex;
    flex-direction: column;
}
.card-img-top {
    width: 100%;
    height: 250px;
    object-fit: contain; /* fully visible image */
}
#nimscus {
  transition: top 0.4s ease, opacity 0.4s ease;
  top: 0;
  opacity: 1;
  position: fixed; /* keep it fixed by default */
  width: 100%;
  z-index: 1000;
}

#nimscus.hidden {
  top: -100px;   /* move navbar out of view */
  opacity: 0;    /* fade out */
}


</style>
  </style>
</head>
<body>

<!-- NAVBAR -->
<div class="nab">
    <nav id="nimscus" class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">Bluefin</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="ecomm.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="ab.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cont.php">Contact</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

    </div>

<!-- HERO CAROUSEL -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active" style="background-image: url('https://www.globalseafood.org/wp-content/uploads/2025/03/Baja-Aquafarms_bluefin-tuna_1500.jpg');">
      <div class="carousel-caption d-md-block">
        <h1>Exotic Aquarium Fish</h1>
        <p>Premium quality fish delivered to your doorstep</p>
        <a href="#featured-fish" class="btn btn-primary btn-lg">Shop Now</a>
      </div>
    </div>
    <div class="carousel-item" style="background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRhz2TEymDU2TO0THMuhKXEeZF7O-w_9_p2cQ&s');">
      <div class="carousel-caption d-md-block">
        <h1>Freshwater & Marine Fish</h1>
        <p>Carefully selected for quality and beauty</p>
        <a href="#featured-fish" class="btn btn-primary btn-lg">Explore</a>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- FEATURED FISH SLIDER -->
<!-- FEATURED FISH SLIDER -->
<section id="featured-fish" class="py-5">
  <div class="container">
    <h2 class="mb-4">Featured Fish</h2>
    <div class="row g-4">
      <?php 
      $featuredFish = [
        ['name'=>'Neon Tetra','image'=>'https://www.natureaquariums.com.au/cdn/shop/products/gold-neon-tetra-1024x569.jpg?v=1668144770&width=372','price'=>150,'id'=>1],
        ['name'=>'Goldfish','image'=>'https://cafishvet.com/wp-content/uploads/2020/10/gold-fish-1.jpg','price'=>300,'id'=>5],
        ['name'=>'Betta','image'=>'https://www.fishkeepingworld.com/wp-content/uploads/2019/06/The-Complete-Betta-Fish-Care-Guide-All-You-Need-To-Know-Cover-678x381.jpg','price'=>250,'id'=>2],
        ['name'=>'Angelfish','image'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfndytkb6MKpyOqmjyZXXAnNJTSzou8SWnq_qLd5wCtzvAc_A5fgqld3AbCVswY0WjjXopHaKHTifrz_kW8GmF8M15hgRWdcwuAtklHA&s=10','price'=>400,'id'=>4],
        
      ];
      foreach($featuredFish as $fish): ?>
        <div class="col-md-6 col-lg-3">
          <div class="card fish-card h-100">
            <img src="<?php echo $fish['image']; ?>" class="card-img-top" alt="<?php echo $fish['name']; ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?php echo $fish['name']; ?></h5>
              <p class="card-price">Rs. <?php echo $fish['price']; ?></p>
              <a href="res.php?fish_id=<?php echo $fish['id']; ?>" class="btn btn-primary mt-auto">View</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

    
     <!-- VIEW MORE CARD -->
<!-- VIEW MORE CARD -->
<div class="col-auto">
  <div class="card h-100 d-flex align-items-center justify-content-center text-center" style="border: 2px dashed #0d6efd; min-height: 300px; padding: 1rem;">
    <div class="card-body d-flex flex-column justify-content-center align-items-center p-0">
      <a href="ecomm.php" class="btn btn-outline-primary">View More</a>
    </div>
  </div>
</div>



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
</body>
<script>
 const navbar = document.getElementById("nimscus");
const stopFixAt = 200; // px — change this value

window.addEventListener("scroll", () => {
  if (window.scrollY > stopFixAt) {
    navbar.classList.add("hidden");   // hide navbar
  } else {
    navbar.classList.remove("hidden"); // show navbar
  }
});
</script>
</html>
