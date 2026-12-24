<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get username and password

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find user in database

    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch();

    // Verify password

    if (
        $user &&
        password_verify($password, $user['password'])
    ) {

        // Create new session ID

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;

    } else {

        $error = 'Incorrect username or password.';

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - GetEducation</title>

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

            <h2>Login</h2>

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

                <button type="submit">Login</button>

            </form>

            <p>
                Don't have an account?
                <a href="register.php">Register here</a>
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
