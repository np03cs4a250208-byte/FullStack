<?php
require 'auth_check.php';

require __DIR__ . '/connect.php';

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {

    header('Location: index.php');

    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Image, AltText
     FROM Courses
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $stmt = $pdo->prepare(
            'DELETE FROM Courses WHERE CourseID = :id'
        );

        $stmt->execute(['id' => $id]);

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'The course could not be deleted.';
    }

    if ($error === '') {

        // Workshop Part 2: Delete image after DELETE

        if (!empty($record['Image'])) {

            try {

                $check = $pdo->prepare(
                    'SELECT COUNT(*) FROM Courses
                     WHERE Image = :image'
                );

                $check->execute([
                    'image' => $record['Image']
                ]);

                if ((int) $check->fetchColumn() === 0) {

                    $path = __DIR__ . '/uploads/'
                        . basename($record['Image']);

                    if (is_file($path)) {
                        unlink($path);
                    }
                }

            } catch (PDOException $e) {

                error_log($e->getMessage());
            }
        }

        header('Location: index.php');

        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Delete Course - GetEducation</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>

        <h1>GetEducation</h1>

        <p>Your Gateway to Knowledge</p>

        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#courses">Courses</a>
            <a href="add.php">Add Course</a>
            <a href="logout.php">Logout</a>
        </nav>

    </header>

    <main>

        <section class="form-container">

            <h2>Delete Course</h2>

            <?php if ($error): ?>

                <p class="errors">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>

            <?php if (!empty($record['Image'])): ?>

                <img class="current-image"
                     src="uploads/<?= rawurlencode(
                         basename($record['Image'])
                     ) ?>"
                     alt="<?= htmlspecialchars(
                         $record['AltText']
                         ?: $record['Title']
                     ) ?>">

            <?php endif; ?>

            <p>

                Are you sure you want to delete

                <strong>
                    <?= htmlspecialchars($record['Title']) ?>
                </strong>?

            </p>

            <p>This action cannot be undone.</p>

            <form method="post">

                <button type="submit" class="delete-btn">
                    Yes, Delete
                </button>

                <a href="index.php">Cancel</a>

            </form>

        </section>

    </main>

    <footer>

        <h3>GetEducation</h3>

        <p>Copyright 2026 GetEducation. All rights reserved.</p>

    </footer>

</body>
</html>
