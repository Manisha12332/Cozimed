<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>cozimed</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="assets/images/icon.png" type="image/png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" media="all">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <div class="header-wrap">
    <!-- Topbar -->
    <div class="topbar">
      <div class="topbar-inner">
        <div class="topnavOne">
          <p><i class="bi bi-envelope-paper"></i>info@cozimed.com</p>
        </div>
        <div class="topnavtwo">
          <div class="searchInput">
            <input type="text" placeholder="Search product here...">
            <div class="resultBox"></div>
            <button class="btng"><i class="fa-solid fa-magnifying-glass"></i></button>
          </div>
        </div>
        <div class="topnavbthree">
          <div class="login-register-box">
            <i class="fa-regular fa-user"></i>
            <a href="login.php">Login</a> / <a href="register.php">Register</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Navbar -->
    <div class="navbarr">
      <div class="navone">
        <a href="index.php"><img src="assets/images/logo.png" alt="logo"></a>
      </div>

      <div class="navtwo">
        <div class="navlinks">
          <a href="index.php">Home</a>
          <a href="section.php">Laboratory Equipment</a>
          <a href="catalog.php">All Catalogs</a>
          <a href="aboutus.php">About Us</a>
          <a href="contactus.php">Contact Us</a>
        </div>
      </div>

      <div class="navthree d-flex align-items-center gap-2">
        <!-- Show on desktop only -->
        <button class=" quotebtn d-none d-lg-block" data-bs-toggle="modal" data-bs-target="#exampleModal">Request Quote</button>

        <!-- Show on mobile only -->
        <button class=" hamgbtn d-block d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileOffcanvasMenu" aria-controls="mobileOffcanvasMenu">
          <i class="fa fa-bars"></i>
        </button>
      </div>
      


    </div>
    <section class="page-title">
<div class="container">
<ul class="list-group">
<li class="list-item">
<a href="index.php"><i class="fa-solid fa-house"></i></a>
</li>
<li class="list-item">
<i class="fa-solid fa-angle-right"></i>
</li>
<li class="list-item">
                Medical Equipment
</li>
</ul>
</div>
</section>
  </div>
  <!-- Offcanvas Mobile Menu -->
  <div class="offcanvas offcanvas-start  popupw" tabindex="-1" id="mobileOffcanvasMenu" aria-labelledby="mobileOffcanvasMenuLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="mobileOffcanvasMenuLabel">Menu</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body menuu">
      <a href="index.php" class="d-block mb-2">Home</a>
      <a href="section.php" class="d-block mb-2">Laboratory Equipment</a>
      <a href="catalog.php" class="d-block mb-2">All Catalogs</a>
      <a href="aboutus.php" class="d-block mb-2">About Us</a>
      <a href="contactus.php" class="d-block mb-2">Contact Us</a>
      <a href="login.php" class="d-block mb-2">Login</a>
      <a href="register.php" class="d-block mb-2">Register</a>
    </div>
  </div>
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Request Quote Form</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <form>
            <div class="row">
              <div class="col-6 mb-3">
                <input type="text" class="form-control" placeholder="Name">
              </div>
              <div class="col-6 mb-3">
                <input type="email" class="form-control" placeholder="Email">
              </div>
              <div class="col-6 mb-3">
                <input type="text" class="form-control" placeholder="Company Name">
              </div>
              <div class="col-6 mb-3">
                <input type="text" class="form-control" placeholder="Product">
              </div>
              <div class="col-12 mb-3">
                <textarea class="form-control" rows="3" placeholder="Message"></textarea>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2 mb-3">
              <div class="captcha-box">PI5</div>
              <input type="text" class="form-control captcha-input" placeholder="Enter Captcha">
              <button type="button" class="refresh-btn"><i class="fa fa-refresh"></i></button>
            </div>
          </form>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary close" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary submitt">Submit</button>
        </div>

      </div>
    </div>
  </div>

  <script src="assets/js/js.js"></script>
  <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Modal -->
</body>

</html>