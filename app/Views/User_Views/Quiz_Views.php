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
        <?= $this->include('User_Views/Navbar_Views.php') ?>

<section class="container my-5" id="flashcardQuiz" style="max-width: 900px; font-family: 'Figtree', sans-serif;">
  <h2 class="mb-4 text-center" style="font-family: 'Cormorant SC', serif; font-size: 2.5rem;">Test Your Real Estate Knowledge</h2>
  <div id="quizCard" class="border rounded p-5 shadow-sm" style="background: #f9f9f9;">
    <div id="questionText" class="mb-4" style="font-family: 'Cormorant SC', serif; font-size: 1.6rem; font-weight: 600; color: #333;"></div>
    <div id="answers" class="mb-4" style="font-size: 1.2rem; line-height: 1.6;"></div>
    <button id="nextBtn" class="btn btn-primary btn-lg" disabled style="font-size: 1.1rem; padding: 0.6rem 1.8rem;">Next</button>
  </div>

  <div id="result" class="text-center mt-5" style="display:none; font-family: 'Cormorant SC', serif;">
    <h3 style="font-size: 2rem; font-weight: 700; color: #2c3e50;">Your Score: <span id="score"></span> / 10</h3>
    <p style="font-size: 1.1rem; margin-top: 1rem;">
      Want to expand your knowledge? <a href="path/to/your-file.pdf" download style="text-decoration: underline; color: #007bff;">Download our Real Estate Guide (PDF)</a>
    </p>
  </div>
</section>


<script>
  const quizData = [
    {
      question: "What is the minimum downpayment required for a condominium under Pag-IBIG financing?",
      options: ["10%", "20%", "30%"],
      correct: 1
    },
    {
      question: "Which government agency regulates property developers in the Philippines?",
      options: ["HLURB", "PAG-IBIG", "BIR"],
      correct: 0
    },
    {
      question: "Which document proves ownership of a property?",
      options: ["Contract to Sell", "Title", "Deed of Sale"],
      correct: 1
    },
    {
      question: "What is amortization in real estate?",
      options: ["Monthly loan payments", "Property tax", "Downpayment"],
      correct: 0
    },
    {
      question: "Which is a benefit of buying a pre-selling condominium?",
      options: ["Lower price", "Immediate occupancy", "Ready amenities"],
      correct: 0
    },
    {
      question: "What does 'location, location, location' mean in real estate?",
      options: ["Price matters most", "Property location is key", "Amenities are important"],
      correct: 1
    },
    {
      question: "Which of these is NOT a common condominium fee?",
      options: ["Association dues", "Real estate tax", "Parking fee"],
      correct: 1
    },
    {
      question: "In the Philippines, what is the typical term for a home loan?",
      options: ["5-10 years", "10-30 years", "1-5 years"],
      correct: 1
    },
    {
      question: "What does 'turnover' mean in a condo purchase?",
      options: ["When buyer gets keys", "Loan approval", "Downpayment"],
      correct: 0
    },
    {
      question: "What should you check before buying a property?",
      options: ["Title status", "Color of walls", "Owner’s age"],
      correct: 0
    },
  ];

  let currentQuestion = 0;
  let score = 0;

  const questionText = document.getElementById('questionText');
  const answersDiv = document.getElementById('answers');
  const nextBtn = document.getElementById('nextBtn');
  const resultDiv = document.getElementById('result');
  const scoreSpan = document.getElementById('score');

  function loadQuestion() {
    nextBtn.disabled = true;
    answersDiv.innerHTML = '';
    const q = quizData[currentQuestion];
    questionText.textContent = `${currentQuestion + 1}. ${q.question}`;

    q.options.forEach((option, index) => {
      const label = document.createElement('label');
      label.classList.add('d-block', 'mb-3');
      label.style.cursor = 'pointer';
      label.innerHTML = `
        <input type="radio" name="answer" value="${index}" style="margin-right: 10px; transform: scale(1.2);" /> ${option}
      `;
      answersDiv.appendChild(label);
    });

    answersDiv.querySelectorAll('input[name="answer"]').forEach(radio => {
      radio.addEventListener('change', () => {
        nextBtn.disabled = false;
      });
    });
  }

  nextBtn.addEventListener('click', () => {
    const selected = document.querySelector('input[name="answer"]:checked');
    if (!selected) return;

    if (parseInt(selected.value) === quizData[currentQuestion].correct) {
      score++;
    }

    currentQuestion++;

    if (currentQuestion < quizData.length) {
      loadQuestion();
    } else {
      showResult();
    }
  });

  function showResult() {
  document.getElementById('quizCard').style.display = 'none';
  resultDiv.style.display = 'block';
  scoreSpan.textContent = score;

  let feedback = '';

  if (score === 10) {
    feedback = "🎉 Perfect score! You're basically a real estate guru! Ready to buy or sell yet?";
  } else if (score >= 7) {
    feedback = "👍 Great job! You know your stuff — just a few things left to master.";
  } else if (score >= 4) {
    feedback = "🤔 Not bad! A little more study and you'll be closing deals in no time.";
  } else {
    feedback = "😅 Looks like real estate is a bit tricky. Time to hit the books (or our guide)!";
  }

  // Create a paragraph to display feedback below the score
  const feedbackPara = document.createElement('p');
  feedbackPara.style.fontSize = '1.2rem';
  feedbackPara.style.marginTop = '1rem';
  feedbackPara.textContent = feedback;

  resultDiv.appendChild(feedbackPara);
}

  loadQuestion();
</script>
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
          <a href="urbanvista1.php" class="footer-link">UrbanVista Tower 1</a><br>
          <a href="urbanvista2.php" class="footer-link">UrbanVista Residences</a><br> 
          <a href="urbanvista3.php" class="footer-link">UrbanVista Heights</a><br>
          <a href="urbanvista4.php" class="footer-link">UrbanVista Green</a><br>
          <a href="urbanvista5.php" class="footer-link">UrbanVista Prime</a><br>
          <a href="urbanvista6.php" class="footer-link">UrbanVista Oasis</a><br>
          <a href="urbanvista7.php" class="footer-link">UrbanVista Skyline</a><br>
          <a href="urbanvista8.php" class="footer-link">UrbanVista Parklane</a><br>
          <a href="urbanvista9.php" class="footer-link">UrbanVista Central</a><br>
          <a href="urbanvista10.php" class="footer-link">UrbanVista Ridge</a><br>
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

        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="jscript/script.js"></script>
</body>
</html>