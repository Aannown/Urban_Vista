<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <!-- External CSS & Fonts -->
  <link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/font/bootstrap-icons.css') ?>" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+SC&family=Figtree&display=swap" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
  <link rel="stylesheet" href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css') ?>" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="<?= base_url('css/urbanvista.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/css/user_css/style.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/css/user_css/urbanvista.css') ?>" />

  <!-- Bootstrap JS -->
  <script src="<?= base_url('assets/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>

  <title><?= esc($unit['building_name']) ?></title>
</head>

<body>
  <!-- Navbar -->
  <?= $this->include('User_Views/Navbar_Views.php') ?>
       <?= $this->include('User_Views/Chatbot_Views/Chatbot_Views_Button.php') ?>

  <!-- Main Container -->
  <div class="container border rounded shadow-sm px-0">
    <div class="row">
      <!-- Left Column (Gallery) -->
      <div class="col-lg-8 mb-4">
        <div class="heading1 mb-2 px-2">
          <h1><?= esc($unit['building_name']) ?></h1>
          <p><i class="bi bi-geo-alt-fill me-1"></i><?= esc($unit['location']) ?></h1></p>
        </div>

        <h3 class="section-heading mt-5">Image Gallery</h3>
        <div class="heading-underline"></div>

        <div class="position-relative d-flex justify-content-center align-items-center mt-0 mb-3">
          <button class="btn btn-sm position-absolute start-0 top-50 translate-middle-y ms-4" onclick="prevImage()">‹</button>
          <div class="image-frame">
<img id="mainImage"
     src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic.jpg') ?>"
     style="width: 400px; height: 350px; object-fit: cover; cursor: pointer;"
     onclick="openModal(this.src)" />          </div>
          <button class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-4" onclick="nextImage()">›</button>
        </div>

        <div class="d-flex justify-content-center gap-2 flex-wrap mb-3 mt-3" id="thumbnails">
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic1.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic2.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic3.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic4.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic5.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic6.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic7.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic8.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
          <img src="<?= base_url('assets/images/building/' . esc($unit['slug']) . '/pic9.jpg')?>" class="thumbnail-img active" onclick="changeImage(this)" />
        </div>
      </div>

      <!-- Right Column -->
      <div class="col-lg-4">
        <!-- Description -->
        <div class="condo-card">
          <h3 class="section-heading">Description</h3>
          <div class="heading-underline"></div>
          <h5>Easy Terms Available</h5>
          <ul class="condo-info">
            <li><i class="fa-solid fa-door-open"></i>  <?= esc($unit['unit_type']) ?></li>
            <li><i class="fa-solid fa-peso-sign"></i> <?= number_format($unit['price']) ?>(Unit)</li>
            <li><i class="fa-solid fa-peso-sign"></i> <?= number_format($unit['monthly_rent']) ?>(Rent/Monthly)</li>
          </ul>
        </div>

        <!-- Mortgage Calculator -->
         <?= $this->include('User_Views/Mortgage_Calculator_Views.php') ?>


        <!-- Appointment Booking -->
        <div class="container mt-4">
                   <?= $this->include('User_Views/Booking_Views.php') ?>

        </div>
      </div>
    </div> <!-- End Row -->
  </div> <!-- End Container -->

  <!-- Footer -->
  <footer class="footer-wrapper mt-4">
    <div class="container text-center">
      <div class="social-icons mb-2">
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-pinterest"></i></a>
        <a href="#"><i class="bi bi-envelope"></i></a>
        <a href="#"><i class="bi bi-linkedin"></i></a>
      </div>
      <div class="footer-container">
        <h5>© TRIOVISTA HEIGHTS | All Rights Reserved 2025</h5>
        <small>Images used are for marketing purposes only. No copyright infringement intended.</small>
        <small><strong>T R I O V I S T A . P H</strong> is the official website.</small>
      </div>
    </div>
  </footer>

<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content gradient-bg text-light">
      <div class="modal-header border-0">
        <h5 class="modal-title"><?= esc($unit['building_name']) ?>- <?= esc($unit['location']) ?></h5>
        <button type="button" class="btn-close btn-close-dark" aria-label="Close" onclick="closeModal()"></button>
      </div>
      <div class="modal-body">
        <div class="modal-body">
          <div class="row g-4">
            <!-- LEFT: Text Content -->
            <div class="col-lg-7 pt-0">
              <p class="text-justify">
                <?= esc($unit['unit_description']) ?>
              </p>
              <hr class="my-4" />
              <!-- Amenities -->
              <h6 class="fw-semibold mb-3">Amenities</h6>
              <div class="row gy-2">
                <div class="col-6"><i class="bi bi-dot me-4"></i><?= esc($unit['amenity_1']) ?></div>
                <div class="col-6"><i class="bi bi-dot me-4"></i><?= esc($unit['amenity_2']) ?></div>
                <div class="col-6"><i class="bi bi-dot me-4"></i><?= esc($unit['amenity_3']) ?></div>
                <div class="col-6"><i class="bi bi-dot me-4"></i><?= esc($unit['amenity_4']) ?></div>
                <div class="col-6"><i class="bi bi-dot me-4"></i><?= esc($unit['amenity_5']) ?></div>
                <div class="col-6"><i class="bi bi-dot me-4"></i><?= esc($unit['amenity_6']) ?></div>
              </div>
              <!-- Nearby Locations -->
              <h6 class="fw-semibold mt-4 mb-3">Nearby Landmarks</h6>
              <div class="row gy-2">
               
  <ul>
    <li><?= esc($unit['nearby_1']) ?></li>
    <li><?= esc($unit['nearby_2']) ?></li>
    <li><?= esc($unit['nearby_3']) ?></li>
    <li><?= esc($unit['nearby_4']) ?></li>
    <li><?= esc($unit['nearby_5']) ?></li>
  </ul>

              </div>
              <!-- Location -->
              <h6 class="fw-semibold mt-4 mb-2">Location</h6>
              <p class="text-justify mb-0">
                <strong> <?= esc($unit['building_name']) ?> </strong><br />
                       <?= esc($unit['location']) ?>
              </p>
            </div>
            <!-- RIGHT: Image -->
              <div class="col-lg-5 text-center">
              <img id="modalImage" src="" class="img-fluid rounded shadow" alt="Urban Vista Tower 1" />
            </div>
          </div>
        </div>
    </div>
  </div>
</div>

  <!-- Include your JS script for image gallery functionality here -->
<script src="<?=base_url('assets/js/user_js/urbanvista.js')?>"></script>
<script>
  const config = {
    unitPrice: <?= $unit['price'] ?>,
    interestRate: 6.5,
    monthlyTax: 1500
  };

  const el = id => document.getElementById(id);

  el('downPaymentAmount').oninput = e => {
    el('dpDisplay').innerText = '₱' + parseInt(e.target.value).toLocaleString();
  };

  function handleMortgage(e) {
    e.preventDefault();

    const downPayment = parseFloat(el('downPaymentAmount').value);
    const termYears = parseInt(el('termYears').value);
    const loanAmount = config.unitPrice - downPayment;
    const r = config.interestRate / 100 / 12;
    const n = termYears * 12;

    const monthlyPI = loanAmount * r / (1 - Math.pow(1 + r, -n));
    const totalMonthly = monthlyPI + config.monthlyTax;

    el('unitPriceText').innerText = config.unitPrice.toLocaleString();
    el('downPaymentText').innerText = downPayment.toLocaleString();
    el('downPercentText').innerText = ((downPayment / config.unitPrice) * 100).toFixed(2);
    el('loanAmountText').innerText = loanAmount.toLocaleString();
    el('monthlyPrincipalText').innerText = monthlyPI.toFixed(2);
    el('totalMonthlyText').innerText = totalMonthly.toFixed(2);

    el('resultSection').classList.remove('d-none');
  }

  function resetCalculator() {
    el('mortgageForm').reset();
    el('dpDisplay').innerText = '₱500,000';
    el('resultSection').classList.add('d-none');
  }
</script>
</body>
</html>