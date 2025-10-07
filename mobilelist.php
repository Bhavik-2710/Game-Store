<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Top Mobile Games</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 0;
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
      background: #222222;
      color: #fff;
      padding: 20px 0;
      text-align: center;
    }

    main {
      padding: 20px;
      max-width: 800px;
      margin: auto;
    }

    h2 {
      color: #333;
      text-align: center;
    }

    ul#mobileGames {
      list-style-type: none;
      padding: 0;
    }

    li.game {
      background: #fff;
      margin: 10px 0;
      padding: 15px;
      border-left: 5px solid #401ab2;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    li.game:hover {
      border-left: 5px solid #27ae60;
      background-color: #d4f4d6;
    }

    .game-title {
      font-size: 1.2em;
      font-weight: bold;
      margin-bottom: 5px;
    }

    .game-genre {
      color: #666;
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
    <h1>Top Mobile Games</h1>
  </header>
 <nav>
    <a href="category.php">Categories</a>
    <a href="about.php">About</a>
     <a href="website.php">Home</a>
    <a href="contact.php">Contact</a>
    <a href="login.php">Login/Sign Up</a>
    <a href="pclist.php">PC Games</a>
   
    <a href="events.php">Events</a>
  </nav>

  <main>
    <h2>Game List (Mobile)</h2>
    <ul id="mobileGames">
      <li class="game">
        <a href="D:\html\gamepage3.html">
        <div class="game-title">PUBG Mobile</div>
        <div class="game-genre">Battle Royale</div>
        </a>
      </li>
      <li class="game">
        <div class="game-title">Call of Duty: Mobile</div>
        <div class="game-genre">Shooter</div>
      </li>
      <li class="game">
        <div class="game-title">Clash Royale</div>
        <div class="game-genre">Strategy</div>
      </li>
      <li class="game">
        <div class="game-title">Among Us</div>
        <div class="game-genre">Social Deduction</div>
      </li>
      <li class="game">
        <div class="game-title">Genshin Impact</div>
        <div class="game-genre">Open World RPG</div>
      </li>
      <li class="game">
        <div class="game-title">Subway Surfers</div>
        <div class="game-genre">Arcade</div>
      </li>
      <li class="game">
        <div class="game-title">Candy Crush Saga</div>
        <div class="game-genre">Puzzle</div>
      </li>
    </ul>
  </main>

  <footer>
    &copy; 2025 Mobile Game List by You
  </footer>

</body>
</html>
