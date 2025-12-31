<?php
session_start();
$_SESSION["name"]="hero";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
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
<body>
    <header>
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
   
    </header>
    <main>
    <?php
    require_once("main.php");
  
    $stm="SELECT * FROM `trip`.`webdatabase`";
    $ee = $con->query($stm);
    // echo mysqli_num_rows($ee);
    while($row = mysqli_fetch_array($ee)){

    echo $con->display($row['image_url'],$row['description'],$row['price'],$row['name'],$row['fish_id']);
    }
     mysqli_close($con->con);
    ?>
   
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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