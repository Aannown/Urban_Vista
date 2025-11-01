<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Real Estate Quiz - Philippines</title>
  <style>
   body {
      font-family: Arial, sans-serif;
      background: #f7f7f7;
      padding: 20px;
      max-width: 600px;
      margin: auto;
  }

  h1 {
      text-align: center;
      color: #2c3e50;
  }

  .quiz-container {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  }

  .question {
      font-weight: bold;
  }

  .options button {
      display: block;
      margin: 10px 0;
      width: 100%;
      padding: 10px;
      border: none;
      background: #3498db;
      color: white;
      border-radius: 5px;
      cursor: pointer;
  }

  .options button:hover {
      background: #2980b9;
  }

  .result {
      font-size: 1.2em;
      font-weight: bold;
      text-align: center;
  }
  </style>
</head>
<body>

  <h1>Real Estate Quiz - Philippines</h1>
  <div class="quiz-container" id="quiz">
    <div id="question" class="question"></div>
    <div id="options" class="options"></div>
    <div id="result" class="result"></div>
  </div>

  <script>
    const quizData = [
      {
        question: "What government agency regulates condominium sales?",
        options: ["DTI", "HLURB", "BIR", "DPWH"],
        answer: "HLURB"
      },
      {
        question: "What does a Certificate of Title prove?",
        options: [
          "Tax declaration",
          "Proof of ownership",
          "Construction material",
          "Payment receipt"
        ],
        answer: "Proof of ownership"
      },
      {
        question: "Which is NOT typically included in the Total Contract Price?",
        options: [
          "Reservation fee",
          "Monthly Association Dues",
          "VAT",
          "Registration fees"
        ],
        answer: "Monthly Association Dues"
      },
      {
        question: "What is 'Pre-selling' in real estate?",
        options: [
          "Completed unit for sale",
          "Rented property",
          "Property sold before completion",
          "Property sold without documents"
        ],
        answer: "Property sold before completion"
      },
      {
        question: "What document finalizes a property sale?",
        options: ["Contract to Sell", "Deed of Sale", "LOI", "Tax Receipt"],
        answer: "Deed of Sale"
      },
      {
        question: "What is a typical condo down payment in PH?",
        options: ["1%", "5%", "10% to 20%", "50%"],
        answer: "10% to 20%"
      },
      {
        question: "Can foreigners buy condos in PH?",
        options: [
          "No, never",
          "Yes, any number of units",
          "Yes, up to 40% of the project",
          "Only with a local partner"
        ],
        answer: "Yes, up to 40% of the project"
      }
    ];

    let shuffledQuestions = [...quizData].sort(() => 0.5 - Math.random());
    let currentQuestion = 0;
    let score = 0;

    const questionEl = document.getElementById("question");
    const optionsEl = document.getElementById("options");
    const resultEl = document.getElementById("result");

    function loadQuestion() {
      if (currentQuestion >= shuffledQuestions.length) {
        showResult();
        return;
      }

      const q = shuffledQuestions[currentQuestion];
      questionEl.textContent = `Q${currentQuestion + 1}: ${q.question}`;
      optionsEl.innerHTML = "";

      q.options
        .sort(() => 0.5 - Math.random())
        .forEach(option => {
          const btn = document.createElement("button");
          btn.textContent = option;
          btn.onclick = () => checkAnswer(option, q.answer);
          optionsEl.appendChild(btn);
        });
    }

    function checkAnswer(selected, correct) {
      if (selected === correct) {
        score++;
      }
      currentQuestion++;
      loadQuestion();
    }

    function showResult() {
      questionEl.style.display = "none";
      optionsEl.style.display = "none";
      let message = "";

      if (score >= 6) {
        message = `🏆 Excellent! You got ${score} out of ${quizData.length} correct.`;
      } else if (score >= 4) {
        message = `👍 Good job! You scored ${score}.`;
      } else {
        message = `📘 You scored ${score}. Review our blog to learn more about real estate!`;
      }

      resultEl.textContent = message;
    }

    loadQuestion();
  </script>

</body>
</html>