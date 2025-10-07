<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Top PC Games</title>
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
      background: #212121;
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

    ul#pcGames {
      list-style-type: none;
      padding: 0;
    }

    li.game {
      background: #fff;
      margin: 10px 0;
      padding: 15px;
      border-left: 5px solid #35a122;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    li.game:hover {
      border-left: 5px solid #2980b9;
      background-color: #e0e7ff;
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
    <h1>Top PC Games</h1>
  </header>
  <nav>
    <a href="category.php">Categories</a>
    <a href="about.php">About</a>
     <a href="website.php">Home</a>
    <a href="contact.php">Contact</a>
    <a href="login.php">Login/Sign Up</a>
   
    <a href="mobilelist.php">Mobile Games</a>
    <a href="events.php">Events</a>
  </nav>
  <main>
    <h2>Game List (PC)</h2>
    <ul id="pcGames">
      <li class="game">
        <div class="game-title">Counter-Strike: Global Offensive</div>
        <div class="game-genre">First-Person Shooter</div>
      </li>
      <li class="game">
        <div class="game-title">Valorant</div>
        <div class="game-genre">Tactical Shooter</div>
      </li>
      <li class="game">
        <div class="game-title">The Witcher 3: Wild Hunt</div>
        <div class="game-genre">Action RPG</div>
      </li>
      <li class="game">
        <div class="game-title">Dota 2</div>
        <div class="game-genre">MOBA</div>
      </li>
      <li class="game">
        <div class="game-title">Cyberpunk 2077</div>
        <div class="game-genre">Open World RPG</div>
      </li>
      <li class="game">
        <div class="game-title">League of Legends</div>
        <div class="game-genre">MOBA</div>
      </li>
      <li class="game">
        <div class="game-title">GTA V</div>
        <div class="game-genre">Action-Adventure</div>
      </li>
    </ul>
  </main>

  <footer>
    &copy; 2025 PC Game List by You
  </footer>

</body>
</html>
