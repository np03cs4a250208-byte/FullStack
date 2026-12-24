<?php
require 'session_config.php';

require __DIR__ . '/connect.php';

$levels = [
    1 => 'Beginner',
    2 => 'Intermediate',
    3 => 'Advanced'
];

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$fromSql = ' FROM Courses m';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(
    1,
    (int) ceil($totalRecords / $perPage)
);

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID,
               m.Title,
               m.Description,
               m.Image,
               m.AltText,
               m.LevelID,
               m.DurationWeeks'
       . $fromSql
       . $whereSql
       . ' ORDER BY m.CourseID DESC
           LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$featuredCourses = $stmt->fetchAll();

// Beginner courses

$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE LevelID = :level'
);

$stmt->execute(['level' => 1]);

$beginnerCourses = $stmt->fetchAll();

// Course summaries

$stmt = $pdo->prepare(
    'SELECT Title, LevelID, DurationWeeks FROM Courses'
);

$stmt->execute();

$courseSummaries = $stmt->fetchAll();

// Total duration

$stmt = $pdo->prepare(
    'SELECT SUM(DurationWeeks) FROM Courses'
);

$stmt->execute();

$totalWeeks = $stmt->fetchColumn() ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>GetEducation</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>GetEducation</h1>
        <p>Your Gateway to Knowledge</p>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#beginner">Beginner Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="add.php">Add Course</a>
            <a href="#about">About</a>
            
        </nav>
    </header>

    <main id="home">

        <section class="home">
            <h2>Welcome to GetEducation</h2>

            <p>
                Welcome to our learning website. Here you can find
                different courses, study materials and useful resources.
            </p>

            <a href="#courses" class="button">
                Explore Courses
            </a>
        </section>

        <section id="courses">

            <h2>Popular Courses</h2>

            <!-- Search and filter -->

            <form method="get"
                  action="index.php"
                  class="search-form">

                <input type="search"
                       name="q"
                       placeholder="Search courses..."
                       value="<?= htmlspecialchars($search) ?>">

                <select name="filter">

                    <option value="">All Levels</option>

                    <?php foreach ($levels as $id => $name): ?>

                        <option value="<?= (int) $id ?>"
                            <?= $filter === (string) $id
                                ? 'selected' : '' ?>>

                            <?= htmlspecialchars($name) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit">Search</button>

                <a href="index.php">Reset</a>

            </form>

            <p>
                <?= $totalRecords ?> course(s) found.
            </p>

            <div class="courses">

                <?php if (!$featuredCourses): ?>

                    <p>No records found.</p>

                <?php endif; ?>

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="card">

                        <?php if (!empty($course['Image'])): ?>

                            <img src="uploads/<?= rawurlencode(
                                basename($course['Image'])
                            ) ?>"
                            alt="<?= htmlspecialchars(
                                $course['AltText']
                                ?: $course['Title']
                            ) ?>">

                        <?php endif; ?>

                        <h3>
                            <?= htmlspecialchars($course['Title']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars(
                                $course['Description'] ?? ''
                            ) ?>
                        </p>

                        <p>
                            Level:
                            <?= htmlspecialchars(
                                $levels[$course['LevelID']]
                                ?? 'Unknown'
                            ) ?>
                        </p>

                        <p>
                            Duration:
                            <?= (int) $course['DurationWeeks'] ?>
                            weeks
                        </p>

                        <div class="card-actions">

                            <a class="edit-btn"
                               href="edit.php?id=<?= (int) $course['CourseID'] ?>">
                                Edit
                            </a>

                            <a class="delete-btn"
                               href="delete.php?id=<?= (int) $course['CourseID'] ?>">
                                Delete
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <!-- Pagination -->

            <div class="pagination">

                <?php

                for ($i = 1; $i <= $totalPages; $i++) {

                    $linkParams = ['page' => $i];

                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }

                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }

                    $url = 'index.php?'
                        . http_build_query($linkParams);

                    $class = $i === $page ? 'active' : '';

                    echo '<a class="' . $class . '" href="'
                        . htmlspecialchars($url)
                        . '">' . $i . '</a> ';
                }

                ?>

            </div>

            <p class="page-info">
                Page <?= $page ?> of <?= $totalPages ?>
            </p>

        </section>

        <section id="beginner">

            <h2>Beginner Courses</h2>

            <div class="courses">

                <?php if (!$beginnerCourses): ?>

                    <p>No records found.</p>

                <?php endif; ?>

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="card">

                        <?php if (!empty($course['Image'])): ?>

                            <img src="uploads/<?= rawurlencode(
                                basename($course['Image'])
                            ) ?>"
                            alt="<?= htmlspecialchars(
                                $course['AltText']
                                ?: $course['Title']
                            ) ?>">

                        <?php endif; ?>

                        <h3>
                            <?= htmlspecialchars($course['Title']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars(
                                $course['Description'] ?? ''
                            ) ?>
                        </p>

                        <p>
                            Duration:
                            <?= (int) $course['DurationWeeks'] ?>
                            weeks
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>

        <section id="summary">

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $course): ?>

                    <li>

                        <?= htmlspecialchars($course['Title']) ?>

                        -

                        <?= htmlspecialchars(
                            $levels[$course['LevelID']]
                            ?? 'Unknown'
                        ) ?>

                        -

                        <?= (int) $course['DurationWeeks'] ?> weeks

                    </li>

                <?php endforeach; ?>

            </ul>

            <p class="total">
                Total study time: <?= (int) $totalWeeks ?> weeks
            </p>

        </section>

        <section id="resources">

            <h2>Study Resources</h2>

            <div class="resources">

                <article>
                    <h3>Study Notes</h3>
                    <p>Students can read notes and important topics here.</p>
                </article>

                <article>
                    <h3>Online Tutorials</h3>
                    <p>Learn different subjects with online tutorials.</p>
                </article>

                <article>
                    <h3>Practice Questions</h3>
                    <p>Practice questions and check your knowledge.</p>
                </article>

            </div>

        </section>

        <section id="media">

            <h2>Learning Media</h2>

            <div class="media">

                <article>

                    <h3>Educational Video</h3>

                    <video width="100%" controls>

                        <source src="video/video2.mp4"
                                type="video/mp4">

                    </video>

                    <p>Watch videos to learn new things.</p>

                </article>

                <article>

                    <h3>Audio Learning</h3>

                    <audio controls>

                        <source src="Audio/audio2.mp3"
                                type="audio/mpeg">

                    </audio>

                    <p>Listen to audio lessons.</p>

                </article>

            </div>

            <figure>

                <img src="Images/image4.jpg"
                     alt="Student studying">

                <figcaption>
                    Study hard and achieve your goals.
                </figcaption>

            </figure>

        </section>

        <aside>

            <h2>Some Study Tips</h2>

            <ul>
                <li>Make a daily study routine.</li>
                <li>Study in a quiet place.</li>
                <li>Take breaks between study time.</li>
                <li>Write important notes.</li>
                <li>Revise your lessons daily.</li>
            </ul>

        </aside>

    </main>

    <footer id="about">

        <h3>GetEducation</h3>

        <p>Your Gateway to Knowledge</p>

        <p>Copyright 2026 GetEducation. All rights reserved.</p>

    </footer>

</body>
</html>
