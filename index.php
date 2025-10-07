<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gamestore";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

$message = "";
$error = "";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!preg_match("/^[a-zA-Z0-9_]{3,15}$/", $username)) {
        $error = "Username must be 3–15 characters (letters, numbers, or underscores only).";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
 
        $hashed = password_hash($password, PASSWORD_DEFAULT);

     
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $error = "Username already exists. Please choose another.";
        } else {
           
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                $stmt->execute([$username, $hashed, $role]);
                $message = "Registration successful! <a href='login.php'>Login here</a>";
            } catch (PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Game Store Sign Up</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        .box { background: #fff; width: 350px; margin: 80px auto; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0px 4px 10px rgba(0,0,0,0.1);}
        input, select, button { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #28a745; border: none; color: white; cursor: pointer; border-radius: 5px; }
        button:hover { background: #218838; }
        .msg { color: green; }
        .error { color: red; }
    </style>
    <script>
       
        function validateForm() {
            const username = document.forms["regForm"]["username"].value.trim();
            const password = document.forms["regForm"]["password"].value.trim();

            const userPattern = /^[a-zA-Z0-9_]{3,15}$/;
            if (username === "" || password === "") {
                alert("All fields are required!");
                return false;
            }
            if (!userPattern.test(username)) {
                alert("Username must be 3–15 characters (letters, numbers, or underscores).");
                return false;
            }
            if (password.length < 6) {
                alert("Password must be at least 6 characters long.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<div class="box">
    <h2>Sign Up</h2>

    <?php 
    if ($error) echo "<p class='error'>$error</p>"; 
    if ($message) echo "<p class='msg'>$message</p>"; 
    ?>

    <form method="POST" name="regForm" onsubmit="return validateForm()">
        <input type="text" name="username" placeholder="Enter Username" required><br>
        <input type="password" name="password" placeholder="Enter Password" required><br>
        <select name="role" required>
            <option value="customer">Customer</option>
            <option value="admin">Admin</option>
        </select><br>
        <button type="submit" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
