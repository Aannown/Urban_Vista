<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Triovista Real Estate</title>
<link href="<?= base_url('assets/bootstrap-icons/font/bootstrap-icons.css') ?>" rel="stylesheet" /> 
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+SC&family=Figtree&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" rel= "stylesheet"/>
<link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css') ?>" rel="stylesheet" />
  <script src="<?= base_url('assets/bootstrap/dist/js/bootstrap.bundle.min.js')?>"></script>
    <link href="<?= base_url('assets/css/user_css/style.css') ?>" rel="stylesheet" />
</head>
<body>
      

  <!-- Fixed Navbar -->
       <?= $this->include('User_Views/Navbar_Views') ?>
       <?= $this->include('User_Views/Chatbot_Views/Chatbot_Views_Button.php') ?>


  <a id="top"></a>
  <!-- Hero Cover Section -->
  <section class="hero-cover">
    <div class="container-fluid p-0">
      <section style="margin-top: -80px;">
        
      <img src="<?= base_url('assets/images/cover5.jpg')?>" alt="Cover Image" class="img-fluid w-100" style="max-height: 500px; object-fit: cover;">
    </section>
    </div>
  </section>

  <!-- About Us -->
  <section class="section" id="about">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
          <img src="<?= base_url('assets/images/aboutus1.jpg')?>" class="section-img" alt="About Image" />
        </div>
        <div class="col-md-6" style="text-align: justify;">
          <h2>About Us</h2>
          <p class="py-3">At Triovista, we believe your home should offer comfort, style, and convenience.
            As a trusted name in modern condominium living, we build thoughtfully designed communities 
            in prime city locations—blending elegant architecture, quality amenities, and smart planning. 
            <blockquote>
              Whether you’re starting fresh or investing for the future, Triovista is here to bring you home—where everything begins.
            </blockquote>
          </p>
        </div>
      </div>
    </div>
  </section>


<div class="top-barrier"></div>

<!-- Location -->
<section class="section bg-light" id="location">
  <div class="container">
    <div class="row align-items-center flex-row-reverse">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <img src="<?= base_url('assets/images/locationImage.jpg')?>" class="section-img" alt="Location Image" />
      </div>
      <div class="col-md-6" style="text-align: justify;">
        <h2>Triovista’s Prime Locations</h2> 
        <p class="py-3">
          Live where it matters most. Triovista condominiums are perfectly positioned in the heart of 
          the city—offering unmatched access to workplaces, schools, lifestyle hubs, and transport terminals.
          Enjoy modern living with the convenience of everything just steps away.
        </p>

        <!-- Dropdown for Locations -->
     <div class="mt-4 mb-3">
 <select class="form-select" id="locationSelect">
  <option value="default" selected disabled>Choose a Location</option>
  <?php foreach ($buildings as $building): ?>
  <option value="<?= esc($building['slug']) ?>">
    <?= esc($building['building_name']) ?>
</option>
  <?php endforeach; ?>
</select>
<div class="text-danger small mt-1" id="locationError" style="display: none;">
  Please choose a location.
</div>

<button class="btn btn-outline-theme" onclick="goToSelectedCondo()">View</button>

      </div>
    </div>
  </div>
</section>


<div class="top-barrier"></div>

<!-- Amenities -->
<section class="section" id="amenities">
  <div class="container">
    <div class="row align-items-center">
      
      <div class="col-md-6 mb-4 mb-lg-0">
        <div id="carouselExampleIndicators" style=" border-radius: 15px;" class="carousel slide carousel-fade" data-bs-ride="carousel">
          
          <div class="carousel-indicators" style=" border-radius: 15px;">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
          </div>

          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="<?=base_url('assets/images/Amenities/amenities01.jpg')?>" class="d-block" alt="amenities1">
              <div class="carousel-caption d-none d-md-block">
                <h5>Outdoor terrace or rooftop garden</h5>
                <p>Enjoy breathtaking views and fresh air in our lush rooftop garden.</p>
              </div>
            </div>
            <div class="carousel-item">
              <img src="<?=base_url('assets/images/Amenities/amenities2.jpg')?>" class="d-block" alt="amenities2">
              <div class="carousel-caption d-none d-md-block">
                <h5>Water feature or decorative pond</h5>
                <p>Relax by a serene water feature that enhances the beauty of your surroundings.</p>
              </div>
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('assets/images/Amenities/amenities3.jpg')?>" class="d-block" alt="amenities3">
              <div class="carousel-caption d-none d-md-block">
                <h5>Game room (BILLIARDS)</h5>
                <p>Challenge friends and unwind in our modern game room with billiards.</p>
              </div>
            </div>
            <div class="carousel-item">
<img src="<?= base_url('assets/images/Amenities/amenities4.jpg') ?>" class="d-block" alt="amenities4">
              <div class="carousel-caption d-none d-md-block">
                <h5>Party room</h5>
                <p>Celebrate special moments or sing your heart out in our fun-filled party space</p>
              </div>
            </div>
            <div class="carousel-item">
              <img src="<?= base_url('assets/images/Amenities/amenities05.jpg')?>" class="d-block" alt="amenities5">
              <div class="carousel-caption d-none d-md-block">
                <h5>Daycare or childcare center</h5>
                <p> A safe and engaging space for children while parents enjoy peace of mind.</p>
              </div>
            </div>
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>

        </div>
      </div>

      <div class="col-md-6 mb-4 mb-lg-0" style="text-align: justify;">
        <h2>Exceptional Amenities for Elevated Living</h2>
          <p class="py-3">Experience a lifestyle of comfort and convenience with our world-class amenities.
            From a refreshing pool and fully-equipped gym to serene gardens and entertainment spaces, everything you need is right at your doorstep. 
            Live, relax, and thrive in a community designed with you in mind.
          </p>
      </div>

    </div>
  </div>
</section>


<div class="top-barrier"></div>

<section id="blog" class="bg-light py-5">
        <?= $this->include('User_Views/Blog_Views.php') ?>

</section>


<div class="top-barrier"></div>

<!-- Contact Us Section -->
<section class="section" id="contact">
  <h2 class="text-center pb-3">Have Questions? Let’s Talk!</h2>
  <div class="container">
    <div class="row justify-content-center gx-5">
      <div class="contact-info col-12 col-md-6  px-4 px-sm-5 my-3">
        <h2>Your Perfect Home Awaits — Find It With Ease!</h2>
        <p>Please fill-up our inquiry form for:</p>
        <ul class="inquiry-list">
          <li>☑ Your Inquiries</li>
          <li>☑ Schedule Showroom Visit</li>
          <li>☑ Quote Requests</li>
          <li>☑ Comments & Suggestions</li>
        </ul>
      </div>
      <div class="col-12 col-md-6 my-3">
        <div class="inquiry-box p-4">
          <h2>Send Inquiry</h2>
   <!-- Inquiry Form -->
<!-- Flash messages -->
<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger">
    <ul>
      <?php foreach (session()->getFlashdata('errors') as $error): ?>
        <li><?= esc($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<!-- Inquiry Form -->
<form action="<?= base_url('/Triovista/index/submit-inquiry') ?>" method="post">
  <?= csrf_field() ?>
  
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" required value="<?= old('name') ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required value="<?= old('email') ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Message</label>
    <textarea name="message" class="form-control" required><?= old('message') ?></textarea>
  </div>

  <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" id="consentCheckbox" required>
    <label class="form-check-label" for="consentCheckbox">
      I agree to the terms and conditions. <a href="/Triovista/privacy-policy" target="_blank">Privacy Policy</a>
    </label>
  </div>

  <button type="submit" class="btn btn-primary">Submit Inquiry</button>
</form>

        </div>
      </div>
    </div>
  </div>
</section>


<!-- Footer Top Section -->
<section class="footer-top">
  <div class="container">
    <div class="row justify-content-center text-start text-md-start">

      <!-- Column 1 -->
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <h3>Contact Info.</h3>
        <p>
          TrioVista Consultants<br>
          In-House Property Consultant<br>
          Sales Group: Division 3<br>
          In-House ID Number: 38421<br>
          Mobile: (+63) 926-555-7843 (Globe/Viber/WhatsApp)<br>
          Business Hours: 9:00 AM – 6:00 PM<br><br>
          Office: Triovista Heights Sales Lounge<br>
          888 Skyline Avenue<br>
          New Metro City, Philippines.
        </p>
      </div>

      <!-- Column 2 -->
      <div class="col-12 col-md-6 col-lg-4 mb-4">
  <h3>Browse by Location.</h3>
  <p>
    <?php foreach ($buildings as $building): ?>
      <a href="<?= site_url('Triovista/units/view/' . esc($building['slug'])) ?>" class="footer-link">
        <?= esc($building['building_name']) ?>
      </a><br>
    <?php endforeach; ?>
  </p>
</div>

      <!-- Column 3 -->
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <h3>Quick Links.</h3>
        <p>
          <a href="#location" class="footer-link">Home</a><br>
          <a href="#about" class="footer-link">About Us</a><br>
          <a href="#amenities" class="footer-link">Amenities</a><br>
          <a href="#contact" class="footer-link">Contact Us</a><br>
          <a href="policy.php" class="footer-link">Privacy and Terms</a>
        </p>
      </div>

    </div>
  </div>
</section>


  <!-- Footer -->
<footer class="footer-wrapper">
  <div class="container">
    <!-- LEFT: Social Icons in a row -->
    <div class="social-icons">
      <a href="#"><i class="bi bi-instagram"></i></a>
      <a href="#"><i class="bi bi-facebook"></i></a>
      <a href="#"><i class="bi bi-pinterest"></i></a>
      <a href="#"><i class="bi bi-envelope"></i></a>
      <a href="#"><i class="bi bi-linkedin"></i></a>
    </div>
    <!-- RIGHT: Footer Text -->
    <div class="footer-container">
      <h5>© TRIOVISTA HEIGHTS | All Right Reserved 2025</h5>
      <small>Materials like Images/Photos used here are for marketing purposes only.</small>
      <small>No copyright infringement intended.
        <strong>T R I O V I S T A . P H</strong> is the official website.
      </small>
    </div>
  </div>
</footer>









<script>
  function goToSelectedCondo() {
    const select = document.getElementById('locationSelect');
    const selectedSlug = select.value;
    const errorDiv = document.getElementById('locationError');

    if (!selectedSlug || selectedSlug === "default") {
      errorDiv.style.display = "block";
    } else {
      errorDiv.style.display = "none";
      window.location.href = `/Triovista/units/view/${selectedSlug}`;
    }
  }


let formDataToSubmit = null;

  document.getElementById('inquiryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    formDataToSubmit = new FormData(this);
    document.getElementById('consentError').style.display = 'none';
    const modal = new bootstrap.Modal(document.getElementById('inquiryConsentModal'));
    modal.show();
  });

  document.getElementById('confirmConsentBtn').addEventListener('click', function () {
    const checkbox = document.getElementById('consentCheckbox');
    const errorDiv = document.getElementById('consentError');

    if (!checkbox.checked) {
      errorDiv.style.display = 'block';
      return;
    }

    const modalInstance = bootstrap.Modal.getInstance(document.getElementById('inquiryConsentModal'));
    modalInstance.hide();

    fetch('<?= base_url('/Triovista/index/submit-inquiry') ?>', {
      method: 'POST',
      body: formDataToSubmit,
    })
    .then(response => response.ok ? response.text() : Promise.reject(response))
    .then(data => {
      alert('Inquiry submitted successfully!');
      document.getElementById('inquiryForm').reset();
      document.getElementById('consentCheckbox').checked = false;
    })
    .catch(error => {
      alert('There was an error submitting the inquiry.');
      console.error(error);
    });
  });
</script>


<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="jscript/script.js"></script>
</body>
</html>
