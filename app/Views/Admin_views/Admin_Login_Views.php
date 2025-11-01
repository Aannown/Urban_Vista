<?php helper('url'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Fading Background</title>
<link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css') ?>" rel="stylesheet" />
  <link href="<?= base_url('assets/css/admin_css/adminlogin.css') ?>" rel="stylesheet" />
<style>

  .bg-slideshow div:nth-child(1) {
    background-image: url('<?= base_url('assets/images/cover/cover1.jpg') ?>');
    animation-delay: 0s;
  }

  .bg-slideshow div:nth-child(2) {
    background-image: url('<?= base_url('assets/images/cover/cover2.jpg') ?>');
    animation-delay: 4s;
  }

  .bg-slideshow div:nth-child(3) {
    background-image: url('<?= base_url('assets/images/cover/cover3.jpg') ?>');
    animation-delay: 8s;
  }
  </style>
 
</head>
<body>

  <!-- Background slideshow -->
  <div class="bg-slideshow">
    <div></div>
    <div></div>
    <div></div>
  </div>

  <!-- Navbar with logo only -->
  <nav class="navbar navbar-dark shadow">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="<?= base_url('assets/images/NAVLOGO.png')?>" alt="Logo" style="height: 40px;" />
      </a>
    </div>
  </nav>

  <!-- Login form -->
  <div class="login-form-container">
    <h3 class="text-center">Login</h3>
  <form action="<?= site_url('/Triovista/authlogin') ?>" method="POST">
      <div class="mb-3">
        <label for="email" class="form-label">Email address</label>
        <input type="email" class="form-control" name="email" id="email" required />
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" id="password" required />
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>

</body>
</html>
