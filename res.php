  <?php

// Include your database connection
require_once("main.php");

// Get the fish_id from URL
if (isset($_GET['fish_id'])) {
    $fish_id = $_GET['fish_id'];

    // Escape to prevent basic SQL injection
    $fish_id = mysqli_real_escape_string($con->con, $fish_id);

    // Query the database
    $query = "SELECT * FROM `trip`.`webdatabase` WHERE fish_id = $fish_id";
    $result = mysqli_query($con->con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Assign variables
        $name             = $row['name'];
        $species          = $row['species'];
        $category         = $row['category'];
        $origin           = $row['origin'];
        $color            = $row['color'];
        $rarity           = $row['rarity'];
        $description      = $row['description'];
        $price            = $row['price'];
        $size_cm          = $row['size_cm'];
        $lifespan_years   = $row['lifespan_years'];
        $temperature_min  = $row['temperature_min'];
        $temperature_max  = $row['temperature_max'];
        $ph_min           = $row['ph_min'];
        $ph_max           = $row['ph_max'];
        $tank_size_liters = $row['tank_size_liters'];
        $care_level       = $row['care_level'];
        $temperament      = $row['temperament'];
        $diet             = $row['diet'];
        $image_url        = $row['image_url'];
        $stock_quantity   = $row['stock_quantity'];
        $status           = $row['status'];
        $added_on         = $row['added_on'];
        $is_featured      = $row['is_featured'];
    } else {
        echo "Fish not found!";
        exit;
    }
} else {
    echo "No fish selected!";
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <!-- <link rel="stylesheet" href="styles.css"> -->
   
</head>
 <style>
    .container {
	border-radius: 5px;
  background-color:rgba(var(--bs-dark-rgb),var(--bs-bg-opacity)) !important;
	padding: 0;
}
body {
    padding-top: 52px; /* adjust to navbar height */
  }
    .nim {
      margin: 7vh;
      position: fixed;
      height: 100%;
      width: 100%;
      background: #e3f2fd;
    }
   
    button {
      font-size: 18px;
      font-weight: 400;
      color: #fff;
      padding: 14px 22px;
      border: none;
      background: #4070f4;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background-color: #265df2;
    }
    button.show-modal,
    .modal-box {
      position: fixed;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
      box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    }
    section.active .show-modal {
      display: none;
    }
    section.active .overlay {
      opacity: 1;
      pointer-events: auto;
      visibility:visible;
    } 
    .modal-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      max-width: 380px;
      width: 100%;
      padding: 30px 20px;
      border-radius: 24px;
      background-color: antiquewhite;
      border:3px solid black;
      opacity: 0;
      pointer-events: none;
      transition: all 0.3s ease;
      transform: translate(-50%, -50%) scale(1.2);
    }
    section.active .modal-box {
      opacity: 1;
      pointer-events: auto;
      transform: translate(-50%, -50%) scale(1);
    }
    .modal-box i {
      font-size: 70px;
      color: #4070f4;
    }
    .modal-box h2 {
      margin-top: 20px;
      font-size: 25px;
      font-weight: 500;
      color: #333;
    } 
     .modal-box h3 {
      font-size: 16px;
      font-weight: 400;
      color: #333;
      text-align: center;
    }
    .modal-box .buttons {
      margin-top: 25px;
    }
     .modal-box button {
      font-size: 14px;
      padding: 6px 12px;
      margin: 0 10px;  }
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

<body>

    <div class="nab">
    <nav id="nimscus" class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="ecomm.php">MyWebsite</a>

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
     </div>

    <div class="moh"><h1></h1></div>
    <section class="dm-section">
  <div class="container dm-section__container d-flex flex-wrap align-items-start gap-4">
    
    <!-- Image Box (Bootstrap carousel placeholder) -->
    <div class="dm-section__image col-lg-6 col-md-12 mb-3">
    <?php
          

          // Fetch all images for this fish
          $stm = "SELECT image_url, added_on FROM `trip`.`fish_images` WHERE fish_id=$fish_id";
          $ee = $con->query($stm);

          // Prepare images array including the main image $pic
          $images = [$image_url];
          while($row = mysqli_fetch_array($ee)){
              $images[] = $row['image_url'];
          }
          mysqli_close($con->con);
          ?>

          <div id="fishCarousel" class="carousel slide dm-section__image" data-bs-ride="carousel" data-bs-wrap="true">

            <!-- Indicators -->
            <div class="carousel-indicators">
              <?php foreach($images as $index => $img): ?>
                <button type="button" data-bs-target="#fishCarousel" data-bs-slide-to="<?php echo $index; ?>"
                        class="<?php echo $index === 0 ? 'active' : ''; ?>"
                        aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                        aria-label="Slide <?php echo $index + 1; ?>"></button>
              <?php endforeach; ?>
            </div>

            <!-- Slides -->
            <div class="carousel-inner">
              <?php foreach($images as $index => $img): ?>
                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                  <img src="<?php echo $img; ?>" class="d-block w-100" alt="Fish <?php echo $index + 1; ?>">
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Navigation -->
            <button class="carousel-control-prev" type="button" data-bs-target="#fishCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#fishCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>

          </div>

    </div>

    <!-- Content Box -->
    <div class="dm-section__content col-lg-6 col-md-12">
  <div class="dm-product-card p-4 border rounded shadow-sm h-100 d-flex flex-column justify-content-between">

    <!-- Top Section -->
    <div>
      <p class="dm-product-card__subtitle text-uppercase text-muted mb-2">DMarket Exclusive</p>
      <h1 class="dm-product-card__title mb-3"><?php echo $name; ?> Fish</h1>

      <!-- Tags / Quick Info -->
      <div class="dm-product-card__tags mb-3 d-flex flex-wrap gap-2">
        <span class="tag">Species: <?php echo $species; ?></span>
        <span class="tag">Color: <?php echo $color; ?></span>
        <span class="tag">rarity: <?php echo $rarity; ?></span>
      </div>

      <!-- Description -->
      <p class="dm-product-card__description mb-4"><?php echo $description; ?></p>
    </div>

    <!-- Bottom Section: Price + Buy Button -->
    <div class="dm-product-card__footer d-flex justify-content-between align-items-center mt-3">
      <div class="dm-product-card__price h4 mb-0 text-primary">Rs. <?php echo $price; ?></div>
      <a href="#divOne" class="btn btn-primary btn-lg">Buy It</a>
    </div>

  </div>
</div>




  </div>
</section>
<!-- DETAILED CHARACTERISTICS SECTION -->
<!-- DETAILED CHARACTERISTICS INLINE STYLE -->
<!-- DETAILED CHARACTERISTICS TWO-COLUMN STYLE -->
<!-- DETAILED CHARACTERISTICS INLINE TWO-COLUMN STYLE -->
<section class="dm-details py-4">
  <div class="container">
    <h2 class="dm-details__title mb-3">Detailed Characteristics</h2>
    
    <div class="row g-3">
    <div class="col-md-6"><p class="dm-details__item"><strong>Category:</strong> <?php echo $category; ?></p></div>
      <div class="col-md-6"><p class="dm-details__item"><strong>Origin:</strong> <?php echo $origin; ?></p></div>
      
      <div class="col-md-6"><p class="dm-details__item"><strong>Color:</strong> <?php echo $color; ?></p></div>
      <div class="col-md-6"><p class="dm-details__item"><strong>Rarity:</strong> <?php echo $rarity; ?></p></div>
      
      <div class="col-md-6"><p class="dm-details__item"><strong>Size:</strong> <?php echo $size_cm; ?> cm</p></div>
      <div class="col-md-6"><p class="dm-details__item"><strong>Lifespan:</strong> <?php echo $lifespan_years; ?> years</p></div>
      
      <div class="col-md-6"><p class="dm-details__item"><strong>Temperature:</strong> <?php echo $temperature_min; ?>°C - <?php echo $temperature_max; ?>°C</p></div>
      <div class="col-md-6"><p class="dm-details__item"><strong>pH Level:</strong> <?php echo $ph_min; ?> - <?php echo $ph_max; ?></p></div>
      
      <div class="col-md-6"><p class="dm-details__item"><strong>Tank Size:</strong> <?php echo $tank_size_liters; ?> liters</p></div>
      <div class="col-md-6"><p class="dm-details__item"><strong>Care Level:</strong> <?php echo $care_level; ?></p></div>
      
      <div class="col-md-6"><p class="dm-details__item"><strong>Temperament:</strong> <?php echo $temperament; ?></p></div>
      <div class="col-md-6"><p class="dm-details__item"><strong>Diet:</strong> <?php echo $diet; ?></p></div>
      
      <div class="col-md-6"><p class="dm-details__item"><strong>Stock Quantity:</strong> <?php echo $stock_quantity; ?></p></div>
      <div class="col-md-6"><p class="dm-details__item"><strong>Status:</strong> <?php echo $status; ?></p></div>
      
      <div class="col-md-6"><p class="dm-details__item"><strong>Added On:</strong> <?php echo $added_on; ?></p></div>
      <div class="col-md-6"><p class="dm-details__item"><strong>Featured:</strong> <?php echo $is_featured ? 'Yes' : 'No'; ?></p></div>
      
      <div class="col-md-12"><p class="dm-details__item"><strong>Description:</strong> <?php echo $description; ?></p></div>
    
    </div>
  </div>
</section>








<section class="nim">
    <span class="overlay"></span>
    <div class="modal-box">
      <i class="fa-regular fa-circle-check"></i>
      <h2>order complete</h2>
      <h3>thank you for your concerns our agent will contact you very soon!</h3>
      <div class="buttons">
        <button class="close-btn">Ok, Close</button>
      </div>
    </div>
  </section>

      
  <div class="edit">
   <div class="overlay" id="divOne">
    <div class="wrapper">
  <div class="order-modal">
    <div class="order-header">
      <h2>Order Details</h2>
      <a class="order-close" href="#" style="text-decoration:none;">&times;</a>
    </div>

    <form class="order-form">

      <div class="order-grid">
        <div class="order-field">
          <label>First Name</label>
          <input type="text" name="clientFname" placeholder="Nimesh">
        </div>

        <div class="order-field">
          <label>Last Name</label>
          <input type="text" name="clientLname" placeholder="Rai">
        </div>
      </div>

      <div class="order-field">
        <label>Delivery Address</label>
        <input type="text" id="street" placeholder="New Baneshwor-10, Kathmandu">
      </div>

      <div class="order-grid">
        <div class="order-field">
          <label>District</label>
          <select id="district">
            <option value="">Select District</option>
            <option>Kathmandu</option>
            <option>Lalitpur</option>
            <option>Bhaktapur</option>
          </select>
        </div>

        <div class="order-field">
          <label>Contact Number</label>
          <input type="text" name="contact" placeholder="98XXXXXXXX">
        </div>
      </div>

      <div class="order-grid">
        <div class="order-field">
          <label>Quantity</label>
          <input type="number" id="quantity" name="quantity" min="1" max=30 value="1">
        </div>

        <div class="order-field">
          <label>Total Price</label>
          <input type="text" id="totalPrice" value="Rs <?= $price ?>" disabled>
        </div>
      </div>

      <button type="button"
        class="order-submit"
        onclick="ajaxa(<?= $price ?>, <?= $fish_id ?>)">
        Place Order
      </button>

    </form>
  </div>
</div>

  </div>
</div>

	</div> </div>
</body>
<script src="resedit.js"></script>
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
const price = <?=$price ?> 

document.getElementById("quantity").addEventListener("input", function () {
    const qty = parseInt(this.value, 10) || 0;
    document.getElementById("totalPrice").value = "Rs "+(price * qty).toFixed(2);
});

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 
</html>
