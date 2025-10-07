<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Offers & Events</title>
  <style>
  
.faq-item {
margin-bottom: 10px;
border: 1px solid #ccc;
border-radius: 4px;
}
.faq-question {
padding: 10px;
background: #eee;
cursor:pointer;
}

.faq-answer {
display: none;
padding: 10px;
background: #f9f9f9;
}
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f2f2f2;
    }
    nav {
      background-color: #333;
      padding: 10px;
      text-align: center;
        position: sticky;
      top: 0;
      z-index: 1000;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
    }

    nav a:hover {
      text-decoration: underline;
    }

    header {
      background-color: #262626;
      color: #fff;
      padding: 20px;
      text-align: center;
    }

    main {
      max-width: 1000px;
      margin: 30px auto;
      padding: 0 20px;
    }

    h2 {
      text-align: center;
      color: #222;
      margin-bottom: 30px;
    }

    .offers, .events {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .card {
      background: white;
      border-left: 6px solid #000000;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      transition: 0.3s ease;
    }

    .card:hover {
      border-left-color: #2ecc71;
      background: #e9fced;
    }

    .card h3 {
      margin-top: 0;
      color: #333;
    }

    .card p {
      color: #555;
      font-size: 14px;
    }

    .date {
      font-size: 13px;
      color: #999;
      margin-top: 10px;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: #333;
      color: white;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <header>
    <h1>Special Offers & Gaming Events</h1>
  </header>
  <nav>
    <a href="category.php">Categories</a>
    <a href="about.php">About</a>
     <a href="website.php">Home</a>
    <a href="contact.php">Contact</a>
    <a href="login.php">Login/Sign Up</a>
    <a href="pclist.php">PC Games</a>
    <a href="mobilelist.php">Mobile Games</a>
  
  </nav>

  <main>
    <h2>What's Happening</h2>
    <div id="faq-container"></div>
  </main>

  <footer>
    &copy; 2025 Game Store – Offers & Events Page
  </footer>
  <script>
      document.addEventListener("DOMContentLoaded", () => {
const faqData = [
  {
    question: "Current Offers",
    answer: `
      <div class="offers">
        <div class="card">
          <h3>Summer Sale - Up to 70% Off</h3>
          <p>Grab your favorite titles on PC, console, and mobile with huge discounts until July 31st.</p>
          <div class="date">Ends: July 31, 2025</div>
        </div>
        <div class="card">
          <h3>Buy 2 Get 1 Free</h3>
          <p>Available on select RPGs and Adventure games. Limited time bundle offer.</p>
          <div class="date">Valid: July 5 – July 20, 2025</div>
        </div>
        <div class="card">
          <h3>Free Weekend: Call of Duty</h3>
          <p>Play CoD Multiplayer for free this weekend on PC and console platforms.</p>
          <div class="date">July 12–14, 2025</div>
        </div>
      </div>
    `
  },
  {
    question: "Upcoming Events",
    answer: `
      <div class="events">
        <div class="card">
          <h3>Online Game Launch Party – "Nightfall"</h3>
          <p>Join our stream with exclusive giveaways and dev Q&A for the launch of Nightfall.</p>
          <div class="date">July 18, 2025</div>
        </div>
        <div class="card">
          <h3>Esports Tournament – Arena Masters</h3>
          <p>Watch teams battle in the final round of Arena Masters 2025, live on Twitch & YouTube.</p>
          <div class="date">July 21, 2025</div>
        </div>
        <div class="card">
          <h3>Indie Game Showcase</h3>
          <p>Discover upcoming indie games and chat with developers in this virtual expo event.</p>
          <div class="date">July 25, 2025</div>
        </div>
      </div>
    `
  }
];

const faqContainer = document.getElementById("faq-container");
faqData.forEach((item) => {
const faqItem = document.createElement("div");
faqItem.classList.add("faq-item");
const question = document.createElement("div");
question.classList.add("faq-question");
question.textContent = item.question;
const answer = document.createElement("div");
answer.classList.add("faq-answer");
answer.innerHTML = item.answer;

question.addEventListener("click", () => {
answer.style.display = answer.style.display === "block" ? "none" : "block";
});
faqItem.appendChild(question);
faqItem.appendChild(answer);
faqContainer.appendChild(faqItem);
});
});
  </script>

</body>
</html>
