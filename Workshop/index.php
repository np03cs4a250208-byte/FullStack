<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GetEducation</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php
    require_once 'functions.php';

    $featuredCourses = [

        [
            "title" => "Web Development",
            "description" => "Learn HTML, CSS and how to create websites.",
            "image" => "Images/image1.jpg",
            "alt" => "Computer used for web development",
            "category" => [
                "Level" => "Beginner",
                "Length" => "6 weeks"
            ]
        ],

        [
            "title" => "Mathematics",
            "description" => "Improve your maths and problem solving skills.",
            "image" => "Images/image2.jpg",
            "alt" => "Mathematics equations",
            "category" => [
                "Level" => "Beginner",
                "Length" => "4 weeks"
            ]
        ],

        [
            "title" => "Science",
            "description" => "Learn about science and different experiments.",
            "image" => "Images/image3.jpg",
            "alt" => "Science laboratory",
            "category" => [
                "Level" => "Intermediate",
                "Length" => "5 weeks"
            ]
        ],

        [
            "title" => "Computer Programming",
            "description" => "Learn basic programming and coding skills.",
            "image" => "Images/image1.jpg",
            "alt" => "Computer programming screen",
            "category" => [
                "Level" => "Intermediate",
                "Length" => "4 weeks"
            ]
        ]

    ];

    $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

    $courseSummaries = getCourseSummaries($featuredCourses);

    $totalWeeks = getTotalWeeks($featuredCourses);

    ?>

    <header>
        <h1>GetEducation</h1>
        <p>Your Gateway to Knowledge</p>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#beginner">Beginner Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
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

            <a href="#courses" class="button">Explore Courses</a>
        </section>

        <section id="courses">
            <h2>Popular Courses</h2>

            <div class="courses">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="card">

                        <img src="<?php echo $course['image']; ?>"
                             alt="<?php echo $course['alt']; ?>">

                        <h3><?php echo $course['title']; ?></h3>

                        <p><?php echo $course['description']; ?></p>

                        <p>Level:
                            <?php echo $course['category']['Level']; ?>
                        </p>

                        <p>Duration:
                            <?php echo formatDuration((int)$course['category']['Length']); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <section id="beginner">
            <h2>Beginner Courses</h2>

            <div class="courses">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="card">

                        <img src="<?php echo $course['image']; ?>"
                             alt="<?php echo $course['alt']; ?>">

                        <h3><?php echo $course['title']; ?></h3>

                        <p><?php echo $course['description']; ?></p>

                        <p>Duration:
                            <?php echo formatDuration((int)$course['category']['Length']); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <section id="summary">
            <h2>Course at a Glance</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>

                    <li><?php echo $summary; ?></li>

                <?php endforeach; ?>
            </ul>

            <p class="total">
                Total study time: <?php echo $totalWeeks; ?> weeks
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
                        <source src="video/video2.mp4" type="video/mp4">
                    </video>

                    <p>Watch videos to learn new things.</p>
                </article>

                <article>
                    <h3>Audio Learning</h3>

                    <audio controls>
                        <source src="Audio/audio2.mp3" type="audio/mpeg">
                    </audio>

                    <p>Listen to audio lessons.</p>
                </article>

            </div>

            <figure>
                <img src="Images/image4.jpg" alt="Student studying">
                <figcaption>Study hard and achieve your goals.</figcaption>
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

    <!-- Footer -->
    <footer id="about">
        <h3>GetEducation</h3>
        <p>Your Gateway to Knowledge</p>
        <p>Copyright 2026 GetEducation. All rights reserved.</p>
    </footer>

</body>
</html>
