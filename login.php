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

session_start();
$message = "";

// ---------------- LOGIN ----------------
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];
    } else {
        $error = "❌ Invalid username or password!";
    }
}

// ---------------- LOGOUT ----------------
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

// ---------------- CRUD (ADMIN ONLY) ----------------
if (isset($_SESSION['role']) && $_SESSION['role'] === "admin") {
    // Create new user
    if (isset($_POST['create_user'])) {
        $new_user = trim($_POST['new_username']);
        $new_pass = trim($_POST['new_password']);
        $role = $_POST['role'];

        if (!empty($new_user) && !empty($new_pass)) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
                $stmt->execute([$new_user, $hashed, $role]);
                $message = "✅ New user added successfully!";
            } catch (PDOException $e) {
                $message = "❌ Username already exists!";
            }
        }
    }

    // Update user
    if (isset($_POST['update_user'])) {
        $id = $_POST['id'];
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $role = $_POST['role'];

        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
            $stmt->execute([$username, $hashed, $role, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username=?, role=? WHERE id=?");
            $stmt->execute([$username, $role, $id]);
        }
        $message = "✅ User updated successfully!";
    }

    // Delete user
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
        $message = "🗑️ User deleted successfully!";
    }

    // Fetch users
    $stmt = $pdo->query("SELECT id, username, role FROM users ORDER BY id ASC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Game Store Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        .box { background: white; width: 700px; margin: 40px auto; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0px 4px 10px rgba(0,0,0,0.1);}
        input, button, select { padding: 10px; margin: 5px; width: 90%; }
        button { background: #007bff; border: none; color: white; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; }
        .msg { color: green; font-weight: bold; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #007bff; color: white; }
        .logout { text-align: right; margin-bottom: 10px; }
        .editbox { background: #f9f9f9; padding: 10px; border-radius: 8px; margin-top: 15px; }
    </style>
</head>
<body>
<div class="box">
    <?php if (!isset($_SESSION['user'])): ?>
        <h2>Login</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Enter Username" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <p>No account? <a href="index.php">Sign Up</a></p>

    <?php else: ?>
        <div class="logout">
            Welcome, <b><?= $_SESSION['user'] ?></b> (<?= $_SESSION['role'] ?>) | 
            <a href="index.php?logout=true">Logout</a>
        </div>

        <?php if (!empty($message)) echo "<p class='msg'>$message</p>"; ?>

        <?php if ($_SESSION['role'] === "admin"): ?>
            <h2>Admin Dashboard</h2>
            <h3>Registered Users</h3>

            <!-- CREATE USER -->
            <div class="editbox">
                <form method="POST">
                    <h4>Add New User</h4>
                    <input type="text" name="new_username" placeholder="Username" required>
                    <input type="password" name="new_password" placeholder="Password" required>
                    <select name="role">
                        <option value="customer">Customer</option>
                        <option value="admin">Admin</option>
                    </select>
                    <button type="submit" name="create_user">Add User</button>
                </form>
            </div>

            <!-- USER TABLE -->
            <table>
                <tr><th>ID</th><th>Username</th><th>Role</th><th>Actions</th></tr>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= $u['username'] ?></td>
                    <td><?= $u['role'] ?></td>
                    <td>
                        <!-- Edit Form Inline -->
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <input type="text" name="username" value="<?= $u['username'] ?>" required>
                            <input type="password" name="password" placeholder="(Leave blank to keep)">
                            <select name="role">
                                <option value="customer" <?= $u['role']=='customer'?'selected':'' ?>>Customer</option>
                                <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
                            </select>
                            <button type="submit" name="update_user">Update</button>
                        </form>
                        <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Delete this user?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>

            <p><a href="website.php">Go to Game Store</a></p>

        <?php else: ?>
            <h2>Customer Dashboard</h2>
            <p>You are logged in as a Customer.</p>
            <p><a href="website.php">Go to Game Store</a></p>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>
