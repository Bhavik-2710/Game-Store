<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 350px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #444;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border 0.3s;
        }

        input:focus {
            border-color: #007BFF;
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007BFF;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        .error {
            color: red;
            margin-top: 10px;
        }

        .success {
            margin-top: 15px;
            padding: 10px;
            background: #e6ffed;
            border: 1px solid #28a745;
            color: #155724;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Form</h1>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="contact">Contact:</label>
            <input type="text" id="contact" name="contact" required>

            <button type="submit">Submit</button>
        </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $contact = $_POST["contact"];

    if (empty($name) || empty($email) || empty($contact)) {
        echo "<p class='error'>❌ Error: Enter proper data</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p class='error'>❌ Error: Invalid email format</p>";
    } elseif (!preg_match('/^[0-9]{10}$/', $contact)) {
        echo "<p class='error'>❌ Error: Contact number must be 10 digits</p>";
    } else {
        $emailExists = false;

        if (file_exists("emailpass.txt")) {
            $file = fopen("emailpass.txt", "r");
            while (($line = fgets($file)) !== false) {
                list($savedUser, $savedEmail, $savedContact) = explode(",", trim($line));
                if ($email === $savedEmail) {
                    $emailExists = true;
                    break;
                }
            }
            fclose($file);
        }

        if ($emailExists) {
            echo "<p class='error'>❌ Error: This email is already registered</p>";
        } else {
            // Save data
            $file = fopen("emailpass.txt", "a");
           fwrite($file, "$username,$email,$password\n");
            fclose($file);

            echo "<div class='success'>";
            echo "<h3>✅ Registration Successful</h3>";
            echo "<p><strong>Name:</strong> $name</p>";
            echo "<p><strong>Email:</strong> $email</p>";
            echo "<p><strong>Contact:</strong> $contact</p>";
            echo "</div>";
        }
    }
}
?>

    </div>
</body>
</html>
