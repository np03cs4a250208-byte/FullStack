<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } elseif (mb_strlen($username) > 50) {

        $error = 'Username must not exceed 50 characters.';

    } else {

        // Check if username already exists

        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert new user

            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password)
                 VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register - GetEducation</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>

        <h1>GetEducation</h1>

        <p>Your Gateway to Knowledge</p>

        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#courses">Courses</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>

    </header>

    <main>

        <section class="form-container">

            <h2>Create Account</h2>

            <?php if ($error): ?>

                <ul class="errors">
                    <li>
                        <?= htmlspecialchars($error) ?>
                    </li>
                </ul>

            <?php endif; ?>

            <form method="post">

                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    maxlength="50"
                    placeholder="Enter username"
                    required
                >

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >

                <button type="submit">Register</button>

            </form>

            <p>
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

        </section>

    </main>

    <footer>

        <h3>GetEducation</h3>

        <p>Your Gateway to Knowledge</p>

        <p>Copyright 2026 GetEducation. All rights reserved.</p>

    </footer>

</body>

</html>
