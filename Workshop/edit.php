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
    'SELECT * FROM Courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);

$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$title = $record['Title'];
$description = $record['Description'] ?? '';
$altText = $record['AltText'] ?? '';
$level = (string) $record['LevelID'];
$duration = $record['DurationWeeks'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $altText = trim($_POST['altText'] ?? '');
    $level = $_POST['level'] ?? '';
    $duration = $_POST['duration'] ?? '';

    // Validate course information

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must not exceed 100 characters.';
    }

    if (strlen($description) > 65535) {
        $errors[] = 'Description is too long.';
    }

    if (mb_strlen($altText) > 150) {
        $errors[] = 'Alt text must not exceed 150 characters.';
    }

    if (!in_array($level, ['1', '2', '3'], true)) {
        $errors[] = 'Please select a valid course level.';
    }

    $validDuration = filter_var(
        $duration,
        FILTER_VALIDATE_INT
    );

    if (
        $validDuration === false ||
        $validDuration < 1 ||
        $validDuration > 2147483647
    ) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // Workshop Part 2: Secure image upload

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if (
        $file !== null &&
        $file['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';

                $mime = null;
            }
        }
    }

    // Move new uploaded image

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16))
            . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file(
            $file['tmp_name'],
            $imagePath
        )) {

            $errors[] = 'The image could not be saved.';

            $imageFile = null;
            $imagePath = null;
        }
    }

    // Update course

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET Title = :title,
                     Description = :description,
                     Image = COALESCE(:image, Image),
                     AltText = :altText,
                     LevelID = :level,
                     DurationWeeks = :duration
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'altText' => $altText,
                'level' => (int) $level,
                'duration' => $validDuration,
                'id' => $id
            ]);

        } catch (PDOException $e) {

            if (
                $imagePath !== null &&
                is_file($imagePath)
            ) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved. Please try again.';
        }

        if (!$errors) {

            // Remove old image after successful update

            if (
                $imageFile !== null &&
                !empty($record['Image'])
            ) {

                try {

                    $check = $pdo->prepare(
                        'SELECT COUNT(*) FROM Courses
                         WHERE Image = :image'
                    );

                    $check->execute([
                        'image' => $record['Image']
                    ]);

                    if ((int) $check->fetchColumn() === 0) {

                        $oldPath = __DIR__ . '/uploads/'
                            . basename($record['Image']);

                        if (is_file($oldPath)) {
                            unlink($oldPath);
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
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Course - GetEducation</title>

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

            <h2>Edit Course</h2>

            <?php if ($errors): ?>

                <ul class="errors">

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?= htmlspecialchars($error) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

            <form method="post"
                  enctype="multipart/form-data">

                <label for="title">Course Title</label>

                <input type="text"
                       id="title"
                       name="title"
                       maxlength="100"
                       value="<?= htmlspecialchars($title) ?>"
                       required>

                <label for="description">
                    Course Description
                </label>

                <textarea id="description"
                          name="description"
                          rows="5"><?= htmlspecialchars($description) ?></textarea>

                <label for="level">Course Level</label>

                <select id="level" name="level" required>

                    <option value="">Select Level</option>

                    <option value="1"
                        <?= $level === '1' ? 'selected' : '' ?>>
                        Beginner
                    </option>

                    <option value="2"
                        <?= $level === '2' ? 'selected' : '' ?>>
                        Intermediate
                    </option>

                    <option value="3"
                        <?= $level === '3' ? 'selected' : '' ?>>
                        Advanced
                    </option>

                </select>

                <label for="duration">Duration (weeks)</label>

                <input type="number"
                       id="duration"
                       name="duration"
                       min="1"
                       max="2147483647"
                       step="1"
                       value="<?= htmlspecialchars((string) $duration) ?>"
                       required>

                <label for="altText">Image Alt Text</label>

                <input type="text"
                       id="altText"
                       name="altText"
                       maxlength="150"
                       value="<?= htmlspecialchars($altText) ?>">

                <?php if (!empty($record['Image'])): ?>

                    <p>Current Image:</p>

                    <img class="current-image"
                         src="uploads/<?= rawurlencode(
                             basename($record['Image'])
                         ) ?>"
                         alt="<?= htmlspecialchars(
                             $record['AltText']
                             ?: $record['Title']
                         ) ?>">

                <?php endif; ?>

                <label for="file">
                    Image (JPG, PNG or WEBP, maximum 2 MB)
                </label>

                <input type="file"
                       id="file"
                       name="file"
                       accept="image/jpeg,image/png,image/webp">

                <p>
                    Leave empty to keep the current image.
                </p>

                <button type="submit">Save Changes</button>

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
