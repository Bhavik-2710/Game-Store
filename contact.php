<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <style>
      yello{
        color: yellow;
      }
     .nev{
        background-color: #2d176c;
        padding: 1px;
        color: aliceblue;
      }
      .web{
        background-color: rgb(110, 102, 166);
      }
      h2{
        background-color:black ;
        color: aliceblue;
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
    </style>
</head>
<body>
<nav>
    <a href="category.php">Categories</a>
    <a href="about.php">About</a>
     <a href="website.php">Home</a>
  
    <a href="login.php">Login/Sign Up</a>
    <a href="pclist.php">PC Games</a>
    <a href="mobilelist.php">Mobile Games</a>
    <a href="events.php">Events</a>
  </nav>

  <hr>
  <div class="nev">
    <b>Helpline Number : +91 9374554270
    <br><i>Email address : 24dce115@charusta.edu.in</i>
      </b>
      </div>
      <div class ="web">
    <br>other websites: not yet,coming soon
    </div>
    <hr>
    <br><h2><yello>social media :</yello>
      <br>Instagram :<img src="https://techdocs.akamai.com/identity-cloud/img/social-login/identity-providers/instagram-logo.jpeg" height="25"> bhavik_27_10
    <br>discord :<img src="data:image/png;base64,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" height="25"> <a href="https://discord.gg/UkkC9TDb">https://discord.gg/UkkC9TDb</a>
    </h2>
</body>
</html>