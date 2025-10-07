<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Game Categories</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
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
      background-color: #242424;
      color: white;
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

    .categories {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }

    .category {
      background-color: white;
      border-left: 6px solid #3498db;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      transition: 0.6s ease;
      cursor: pointer;
      text-align: center;
    }

    .category:hover {
      border-left-color: #2ecc71;
      background-color: #e8fcec;
      transform: translateY(-5px);
    }

    .category h3 {
      margin: 0 0 10px;
      color: #333;
    }

    .category p {
      color: #666;
      font-size: 14px;
    }

    footer {
      background-color: #333;
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 50px;
    }
  </style>
</head>
<body>

  <header>
    <h1>Explore Game Categories</h1>
  </header>
  <nav>
   
    <a href="about.php">About</a>
     <a href="website.php">Home</a>
    <a href="contact.php">Contact</a>
    <a href="login.php">Login/Sign Up</a>
    <a href="pclist.php">PC Games</a>
    <a href="mobilelist.php">Mobile Games</a>
    <a href="events.php">Events</a>
  </nav>

  <main>
    <h2>Categories</h2>
    <div class="categories">
      
    </div>
  </main>

  <footer>
    &copy; 2025 Game Store – Categories Page
  </footer>

<script id="categories-data" type="application/json">
{
  "categories": [
    { "name": "Action", "description": "Fast-paced games that test your reflexes and coordination." },
    { "name": "Adventure", "description": "Story-driven exploration and puzzle-solving games." },
    { "name": "RPG", "description": "Role-playing games with character progression and quests." },
    { "name": "Strategy", "description": "Plan your moves and manage resources to win." },
    { "name": "Simulation", "description": "Real-world activities like farming, flying, or building cities." },
    { "name": "Sports", "description": "Football, racing, basketball, and other competitive sports." },
    { "name": "Multiplayer", "description": "Online games to play with or against friends." },
    { "name": "Mobile", "description": "Top games for Android and iOS devices." }
    
  ]
}
</script>


<script>
  const jsonData = JSON.parse(document.getElementById("categories-data").textContent);
  const categoriesContainer = document.querySelector(".categories");

  categoriesContainer.innerHTML = "";

  jsonData.categories.forEach(category => {
    const div = document.createElement("div");
    div.classList.add("category");

    div.innerHTML = `
      <h3>${category.name}</h3>
      <p>${category.description}</p>
    `;

    categoriesContainer.appendChild(div);
  });
</script>

  

</body>
</html>
