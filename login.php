<?php
$error = "";
$success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $success = "Login Successful! Welcome, " . htmlspecialchars($username) . "!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ── Base ── */
        body {
            font-family: 'Nunito', Arial, sans-serif;
            background: #0D0D0D;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* ── Card ── */
        .card {
            background: #1E1E1E;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.4);
            width: 350px;
            border-top: 4px solid #F5C300;
        }

        /* ── Heading ── */
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #F5C300;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        /* ── Labels ── */
        label {
            display: block;
            margin-bottom: 5px;
            color: #aaa;
            font-size: 14px;
            font-weight: 600;
        }

        /* ── Inputs ── */
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #3A3A3A;
            border-radius: 6px;
            box-sizing: border-box;
            background: #2C2C2C;
            color: #E8E8E8;
            font-family: 'Nunito', Arial, sans-serif;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        input[type="text"]::placeholder,
        input[type="password"]::placeholder { color: #555; }
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #F5C300;
        }

        /* ── Button ── */
        button {
            width: 100%;
            padding: 10px;
            background: #F5C300;
            color: #0D0D0D;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: background 0.2s;
            font-family: 'Nunito', Arial, sans-serif;
        }
        button:hover { background: #FFD740; }

        /* ── Messages ── */
        .error  { color: #ff6b6b; font-size: 14px; margin-bottom: 10px; }
        .success {
            color: #F5C300;
            font-size: 14px;
            margin-bottom: 10px;
            text-align: center;
            font-weight: 700;
        }

        /* ── Nav link ── */
        .link { text-align: center; margin-top: 15px; font-size: 14px; color: #888; }
        .link a { color: #F5C300; text-decoration: none; font-weight: 700; }
        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="card">
    <h2>Login</h2>
    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php else: ?>
    <form method="POST" action="">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">
        <button type="submit">Login</button>
    </form>
    <?php endif; ?>
    <div class="link">
        Don't have an account? <a href="register.php">Register here</a>
    </div>
</div>
</body>
</html>