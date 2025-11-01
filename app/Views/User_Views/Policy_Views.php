<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Privacy Policy | Triovista Real Estate</title>

  <!-- Fonts and Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+SC&family=Figtree&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="<?= base_url('assets/bootstrap-icons/font/bootstrap-icons.css') ?>" rel="stylesheet" />

  <!-- Custom CSS -->
  <link href="<?= base_url('assets/css/user_css/style.css') ?>" rel="stylesheet" />
  <link href="<?= base_url('assets/css/policy.css') ?>" rel="stylesheet" />
</head>
<body>

  <!-- Navbar -->
  <?= $this->include('User_Views/Navbar_Views') ?>

  <!-- Main Content -->
  <section class="section py-5" style="min-height: 70vh;">
    <div class="container">
      <h1 class="mb-4">Privacy Policy</h1>

   <section id="privacy-policy" style="max-width: 700px; margin: auto; padding: 20px; font-family: Arial, sans-serif; color: #333;">
  <h2>Privacy Policy</h2>
  <p>Your privacy is important to us. This policy explains how we collect, use, and protect your information.</p>

  <h3>Information We Collect</h3>
  <p>We collect data necessary to provide our services, including your booking details, contact number, email address, and other relevant information needed to process your requests efficiently and securely.</p>

  <h3>How We Use Your Information</h3>
  <p>We use the information you provide to process bookings, communicate important updates, improve our services, and ensure a personalized experience. Your data is handled with strict confidentiality and used only for legitimate business purposes.</p>

  <h3>Your Rights</h3>
  <p>
    In accordance with the Data Privacy Act of 2012 (Republic Act No. 10173) of the Philippines, you have the right to access, correct, and delete your personal data that we hold. Under Article III – Rights of Data Subjects, you may:
  </p>
  <ul>
    <li>Be informed whether your personal data is being processed;</li>
    <li>Access your personal data;</li>
    <li>Request the correction of inaccurate or incomplete data;</li>
    <li>Withdraw consent to the processing of your personal data;</li>
    <li>File a complaint for any violation of your rights under the law.</li>
  </ul>
  <p>
    We are committed to respecting your privacy choices. You can request access, correction, or deletion of your personal data at any time by contacting our support team. Additionally, you have the right to withdraw consent for data processing where applicable.
  </p>

  <button onclick="window.location.href='/Triovista/index'" 
          style="background-color:#1b651b; color:white; border:none; padding: 10px 20px; font-size: 16px; cursor: pointer; border-radius: 5px; margin-top: 20px;">
    Return to Dashboard
  </button>
</section>

  

        <div class="col-12 col-md-6 col-lg-4 mb-4">
          <h3>Quick Links.</h3>
          <p>
            <a href="<?= base_url('#location') ?>" class="footer-link">Home</a><br>
            <a href="<?= base_url('#about') ?>" class="footer-link">About Us</a><br>
            <a href="<?= base_url('#amenities') ?>" class="footer-link">Amenities</a><br>
            <a href="<?= base_url('#contact') ?>" class="footer-link">Contact Us</a><br>
            <a href="<?= base_url('policy') ?>" class="footer-link">Privacy and Terms</a>
          </p>
        </div>

      </div>
    </div>
  </section>

  <footer class="footer-wrapper">
    <div class="container d-flex justify-content-between align-items-center py-3">
      <div class="social-icons">
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-pinterest"></i></a>
        <a href="#"><i class="bi bi-envelope"></i></a>
        <a href="#"><i class="bi bi-linkedin"></i></a>
      </div>
      <div class="footer-container text-end">
        <h5>© TRIOVISTA HEIGHTS | All Rights Reserved 2025</h5>
        <small>Materials like Images/Photos used here are for marketing purposes only.</small>
        <small>No copyright infringement intended.
          <strong>T R I O V I S T A . P H</strong> is the official website.
        </small>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/jscript/script.js') ?>"></script>

</body>
</html>
