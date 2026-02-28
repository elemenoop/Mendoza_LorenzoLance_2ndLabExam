<?php
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname  = trim($_POST["fullname"]);
    $email     = trim($_POST["email"]);
    $username  = trim($_POST["username"]);
    $password  = trim($_POST["password"]);

    if (empty($fullname) || empty($email) || empty($username) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $success = "Registration Successful! Welcome, " . htmlspecialchars($fullname) . "!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ── Base ── */
        body {
            font-family: 'Nunito', Arial, sans-serif;
            background: #0D0D0D;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        /* ── Card ── */
        .card {
            background: #1E1E1E;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.4);
            width: 380px;
            border-top: 4px solid #F5C300;
        }

        /* ── Heading ── */
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #F5C300;
            font-size: 24px;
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
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            margin-bottom: 16px;
            border: 1px solid #3A3A3A;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            color: #E8E8E8;
            background: #2C2C2C;
            font-family: 'Nunito', Arial, sans-serif;
            transition: border-color 0.2s;
        }
        input::placeholder { color: #555; }
        input:focus {
            outline: none;
            border-color: #F5C300;
        }

        /* ── Button ── */
        button {
            width: 100%;
            padding: 12px;
            background: #F5C300;
            color: #0D0D0D;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.5px;
            cursor: pointer;
            margin-top: 5px;
            transition: background 0.2s;
            font-family: 'Nunito', Arial, sans-serif;
        }
        button:hover { background: #FFD740; }

        /* ── Messages ── */
        .error {
            color: #ff6b6b;
            font-size: 14px;
            margin-bottom: 12px;
            text-align: center;
        }
        .success {
            color: #F5C300;
            font-size: 15px;
            margin-bottom: 12px;
            text-align: center;
            font-weight: bold;
        }

        /* ── Nav link ── */
        .link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #888;
        }
        .link a {
            color: #F5C300;
            text-decoration: none;
            font-weight: 700;
        }
        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="card">
    <h2>Create Account</h2>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
        <div class="link">
            <a href="login.php">Back to Login</a>
        </div>
    <?php else: ?>
    <form method="POST" action="">
        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="Enter full name"
               value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>">

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label>Username</label>
        <input type="text" name="username" placeholder="Choose a username"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

        <label>Password</label>
        <input type="password" name="password" placeholder="Min. 6 characters">

        <button type="submit">Register</button>
    </form>

    <div class="link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
    <?php endif; ?>
</div>
</body>
</html>