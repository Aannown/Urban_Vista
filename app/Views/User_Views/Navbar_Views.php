<?php
$buildingModel = new \App\Models\UnitsModel(); // adjust if your model is in another namespace
$buildings = $buildingModel->findAll();
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand text-logo" href="<?= base_url('/Triovista/index') ?>">
      <img src="<?= base_url('assets/images/NAVLOGO.png') ?>" alt="Triovista Logo"/>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item me-3">
          <a class="nav-link" href="<?= base_url('/Triovista/index#about') ?>">About Us</a>
        </li>

        <!-- Location Dropdown -->
        <li class="nav-item dropdown me-3">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownLocation" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Location
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdownLocation">
            <?php foreach ($buildings as $building): ?>
              <li>
                <a class="dropdown-item" href="<?= site_url('Triovista/units/view/' . esc($building['slug'])) ?>">
                  <?= esc($building['building_name']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </li>

        <li class="nav-item me-3">
          <a class="nav-link" href="<?= base_url('/Triovista/index#amenities') ?>">Amenities</a>
        </li>
        <li class="nav-item me-3">
          <a class="nav-link" href="<?= base_url('/Triovista/index#Blog') ?>">Blog</a>
        </li>
        <li class="nav-item me-3">
          <a class="nav-link" href="<?= base_url('/Triovista/index#contact') ?>">Contact Us</a>
        </li>
      </ul>
    </div>
  </div>
</nav>