<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GameHub - Your Game Store</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
    }

    header {
      background-color: #1e1e2f;
      color: white;
      padding: 60px;
      text-align: center;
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

    .content {
      padding: 40px;
      max-width: 1000px;
      margin: auto;
    }

  
    .slider-container {
      position: relative;
      overflow: hidden;
      max-width: 1000px;
      margin: 40px auto;
    }

    .slides {
      display: flex;
      transition: transform 0.5s ease-in-out;
    }

    .game {
      flex: 0 0 100%;
      box-sizing: border-box;
      display: flex;
      align-items: center;
      gap: 20px;
      background-color: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    .game:hover {
      box-shadow: -10px 10px 30px rgba(4, 0, 19, 0.35);
    }

    .game img {
      width: 200px;
      height: auto;
      border-radius: 5px;
    }

    .game-details {
      flex: 1;
    }

    .game-details h3 {
      margin-top: 0;
    }

    .game-details p {
      margin: 10px 0;
      width: 90%;
    }

    .game-details a {
      display: inline-block;
      margin-top: 10px;
      background-color: #4CAF50;
      color: white;
      padding: 8px 16px;
      text-decoration: none;
      border-radius: 5px;
    }

    .game-details a:hover {
      background-color: #45a049;
    }

    
    
    .slider-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      background-color: rgba(0, 0, 0, 0.4);
      color: white;
      border: none;
      padding: 10px;
      cursor: pointer;
      font-size: 20px;
      z-index: 100;
      border-radius: 50%;
    }

    .slider-btn:hover {
      background-color: rgba(0, 0, 0, 0.6);
    }

    .prev {
      left: 10px;
    }

    .next {
      right: 10px;
    }

    footer {
      background-color: #1e1e2f;
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 0px;
    }
  </style>
</head>
<body>

  <header>
    <h1>GameHub</h1>
    <p>Your Ultimate Game Store</p>
  </header>

  <nav>
    <a href="category.php">Categories</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
    <a href="login.php">Login/Sign Up</a>
    <a href="pclist.php">PC Games</a>
    <a href="mobilelist.php">Mobile Games</a>
    <a href="events.php">Events</a>
  </nav>

  <div class="content">
    <h2>Featured Games</h2>

    <div class="slider-container">
      <div class="slides" id="slider">
        
        

        <div class="game">
          <img src="https://via.placeholder.com/200x100?text=Elden+Ring" alt="Elden Ring">
          <div class="game-details">
            <h3>Elden Ring</h3>
            <p>Explore a vast world filled with danger and mystery. One of the best action RPGs of the decade.</p>
            <a href="/buy/elden-ring">Buy Now</a>
          </div>
        </div>

        
        <div class="game">
          <img src="https://via.placeholder.com/200x100?text=FIFA+25" alt="FIFA 25">
          <div class="game-details">
            <h3>FIFA 25</h3>
            <p>The ultimate football experience with updated teams and improved graphics.</p>
            <a href="/buy/fifa-25">Buy Now</a>
          </div>
        </div>

       
        <div class="game">
          <img src="https://via.placeholder.com/200x100?text=GTA+VI" alt="GTA VI">
          <div class="game-details">
            <h3>GTA VI</h3>
            <p>Rockstar's next-generation open world crime saga. Pre-order now!</p>
            <a href="/buy/gta-vi">Pre-Order</a>
          </div>
        </div>
      </div>

     
      <button class="slider-btn prev" onclick="moveSlide(-1)">&#10094;</button>
      <button class="slider-btn next" onclick="moveSlide(1)">&#10095;</button>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 GameHub. All rights reserved.</p>
  </footer>

  <script>
    let currentIndex = 0;
    const slides = document.getElementById('slider');
    const totalSlides = 3;

    function moveSlide(step) {
      currentIndex = (currentIndex + step + totalSlides) % totalSlides;
      updateSlider();
    }

    function updateSlider() {
      slides.style.transform = `translateX(-${currentIndex * 100}%)`;
    }

   
    setInterval(() => {
      moveSlide(1);
    }, 5000); // every 5 seconds
  </script>

</body>
</html>
