 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Floating Chat</title>
<link href="<?= base_url('assets/bootstrap/dist/css/bootstrap.min.css') ?>" rel="stylesheet" />
  <style>
    .chat-box {
      position: fixed;
      bottom: 90px;
      right: 20px;
      width: 300px;
      max-height: 400px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      display: none;
      z-index: 1050;
    }

    .chat-messages {
      height: 250px;
      overflow-y: auto;
      padding: 15px;
      background: #f8f9fa;
    }

    .chat-input {
      padding: 10px;
      background: #fff;
    }

    .floating-btn {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 1060;
      border-radius: 50%;
      width: 60px;
      height: 60px;
    }.agent-message {
  background-color: #f1f1f1;
  padding: 8px 12px;
  margin: 6px 0;
  border-radius: 12px;
  text-align: left;
  max-width: 75%;
}

.user-message {
  background-color: #d0e8ff;
  padding: 8px 12px;
  margin: 6px 0;
  border-radius: 12px;
  text-align: right;
  align-self: flex-end;
  max-width: 75%;
  margin-left: auto;
}

.chat-messages {
  display: flex;
  flex-direction: column;
}

  </style>
</head>
<body>

<!-- Chat Floating Button -->
<button class="btn btn-primary floating-btn" id="chatToggle">
  <i class="bi bi-chat-dots-fill"></i>
</button>

<!-- Chat Box -->
<div class="card chat-box" id="chatBox">
  <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
    <span>Support Chat</span>
    <button type="button" class="btn-close btn-close-white btn-sm" id="chatClose"></button>
  </div>
  <div class="chat-messages" id="chatMessages">
    <div><strong>Support:</strong> Hello! How can I help you?</div>
  </div>
  <div class="chat-input">
    <div class="input-group">
      <input type="text" id="chatInput" class="form-control" placeholder="Type a message...">
      <button class="btn btn-primary" id="sendBtn">Send</button>
    </div>
  </div>
</div>

<script>
  const chatToggle = document.getElementById('chatToggle');
  const chatBox = document.getElementById('chatBox');
  const chatClose = document.getElementById('chatClose');
  const chatMessages = document.getElementById('chatMessages');
  const chatInput = document.getElementById('chatInput');
  const sendBtn = document.getElementById('sendBtn');

  const badWords = ['fuck you', 'fuck', 'shit', 'bitch', 'asshole'];

  const responses = [
    {
      keywords: ['hi', 'hello', 'hey', 'good morning', 'good afternoon', 'good evening'],
      reply: 'Hello! 👋 How can I assist you today?'
    },
    {
      keywords: ['price', 'cost', 'how much'],
      reply: `Prices may vary depending on the location and unit type. Let us know what you're interested in so we can assist better.`
    },
    {
      keywords: ['location', 'where', 'located'],
      reply: `Our condo is located in a prime area with easy access to amenities and transport.`
    },
    {
      keywords: ['amenities', 'facilities', 'features'],
      reply: `We offer several amenities including a gym, pool, and 24/7 security. Learn more on our <a href="/Triovista/index#amenities" target="_blank">Amenities Page</a>.`
    },
    {
      keywords: ['contact', 'email', 'phone'],
      reply: `Feel free to contact us anytime at 📞 0917-123-4567 or email <a href="mailto:info@example.com">info@example.com</a>.`
    },
    {
      keywords: ['payment', 'financing', 'installment'],
      reply: `We have flexible payment options available. Please reach out to our sales team for personalized assistance.`
    },
    {
      keywords: ['pets', 'pet policy', 'animals'],
      reply: `Pets are welcome under certain conditions. Please see our <a href="/Triovista/index#amenities" target="_blank">Pet Policy</a> for details.`
    },
    {
      keywords: ['parking', 'car', 'garage'],
      reply: `Parking availability depends on the unit. For specific info, please contact our sales team.`
    },
    {
      keywords: ['visit', 'tour', 'schedule'],
      reply: `Pick the nearest location from you. You can schedule a visit with us! Book a tour here: <a href="/Triovista/index#location" target="_blank">Book a Tour</a>.`
    }
  ];

  chatToggle.addEventListener('click', () => {
    chatBox.style.display = chatBox.style.display === 'none' ? 'block' : 'none';
  });

  chatClose.addEventListener('click', () => {
    chatBox.style.display = 'none';
  });

  sendBtn.addEventListener('click', () => {
    const msg = chatInput.value.trim();
    if (!msg) return;

    const userMsg = document.createElement('div');
    userMsg.classList.add('user-message');
    userMsg.innerHTML = `<strong>You:</strong> ${msg}`;
    chatMessages.appendChild(userMsg);
    chatInput.value = '';
    chatMessages.scrollTop = chatMessages.scrollHeight;

    const lowerMsg = msg.toLowerCase();
    const containsBadWord = badWords.some(word => lowerMsg.includes(word));
    
    if (containsBadWord) {
      const botMsg = document.createElement('div');
      botMsg.classList.add('agent-message');
      botMsg.innerHTML = `<strong>Agent:</strong> 🚫 Please avoid using inappropriate language.`;
      chatMessages.appendChild(botMsg);
      chatMessages.scrollTop = chatMessages.scrollHeight;
      return;
    }

    let replied = false;
    for (const res of responses) {
      if (res.keywords.some(keyword => lowerMsg.includes(keyword))) {
        const botMsg = document.createElement('div');
        botMsg.classList.add('agent-message');
        botMsg.innerHTML = `<strong>Agent:</strong> ${res.reply}`;
        chatMessages.appendChild(botMsg);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        replied = true;
        break;
      }
    }

    if (!replied) {
      const defaultMsg = document.createElement('div');
      defaultMsg.classList.add('agent-message');
      defaultMsg.innerHTML = `<strong>Agent:</strong> Thank you for your inquiry! We'll get back to you shortly.`;
      chatMessages.appendChild(defaultMsg);
      chatMessages.scrollTop = chatMessages.scrollHeight;
    }
  });
</script>

