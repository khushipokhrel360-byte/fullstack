<?php
require_once 'functions.php';
require_once 'functions.php'; // loaded a second time on purpose: require_once skips it, so no "already defined" error

// Task 2: one array, each course is its own array of details
$featuredCourses = [
    [
        "title"       => "Computer Science",
        "description" => "Learn programming, computer fundamentals and technology.",
        "image"       => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt"         => "Computer and programming workspace",
        "link"        => "https://www.w3schools.com/",
        "category"    => ["Level" => "Beginner", "Length" => 6]
    ],
    [
        "title"       => "Science",
        "description" => "Explore scientific concepts and practical knowledge.",
        "image"       => "https://images.unsplash.com/photo-1517976487492-5750f3195933?w=600",
        "alt"         => "Science and technology equipment",
        "link"        => "https://www.khanacademy.org/",
        "category"    => ["Level" => "Beginner", "Length" => 4]
    ],
    [
        "title"       => "Mathematics",
        "description" => "Improve your mathematical and problem-solving skills.",
        "image"       => "https://images.unsplash.com/photo-1509228468518-180dd4864904?w=600",
        "alt"         => "Mathematics calculations in a notebook",
        "link"        => "https://www.mathsisfun.com/",
        "category"    => ["Level" => "Intermediate", "Length" => 8]
    ],
    [
        "title"       => "Study Skills",
        "description" => "Build habits for focus, note-taking and effective revision.",
        "image"       => "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600",
        "alt"         => "Students studying together",
        "link"        => "https://www.coursera.org/learn/learning-how-to-learn",
        "category"    => ["Level" => "Beginner", "Length" => 1]
    ],
];

// Task 3 + 4: built-in array functions, wrapped in our own functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSpace - Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">Edu<span>Space.</span></div>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#beginner">Beginner</a>
            <a href="#resources">Resources</a>
            <a href="#tutorials">Tutorials</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <!-- Main Layout -->
    <main id="home">

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-text">
                <p class="tagline">YOUR FUTURE STARTS HERE</p>
                <h1>Learn Today,<br>Lead Tomorrow.</h1>
                <p>
                    Explore learning materials, improve your skills
                    and discover new opportunities with EduSpace.
                </p>
                <a href="#courses" class="btn">Explore Courses</a>
            </div>

            <figure>
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800"
                     alt="Students studying together">
                <figcaption>Learning is better together.</figcaption>
            </figure>
        </section>

        <!-- Courses Section (cards printed with foreach) -->
        <section id="courses" class="courses">
            <h2>Explore Our Courses</h2>
            <p class="subtitle">Choose a subject and start learning.</p>

            <div class="course-grid">
                <?php foreach ($featuredCourses as $course): ?>
                <article class="course-card">
                    <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <span class="badge"><?= $course["category"]["Level"] ?></span>
                    <span class="badge badge-length"><?= formatDuration($course["category"]["Length"]) ?></span>
                    <br>
                    <a href="<?= $course["link"] ?>">Learn More →</a>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Beginner Courses (array_filter) -->
        <section id="beginner" class="courses">
            <h2>Beginner Courses</h2>
            <p class="subtitle">New to the subject? Start with these.</p>

            <div class="course-grid">
                <?php foreach ($beginnerCourses as $course): ?>
                <article class="course-card">
                    <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <span class="badge"><?= $course["category"]["Level"] ?></span>
                    <span class="badge badge-length"><?= formatDuration($course["category"]["Length"]) ?></span>
                    <br>
                    <a href="<?= $course["link"] ?>">Learn More →</a>
                </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Course at a glance (array_map) + total (array_reduce) -->
        <section id="glance" class="glance">
            <h2>Course at a Glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                <li><?= $summary ?></li>
                <?php endforeach; ?>
            </ul>
            <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
        </section>

        <!-- Resources Section -->
        <section id="resources" class="resources">
            <h2>Learning Resources</h2>

            <div class="resource-flex">
                <article>
                    <h3>Study Notes</h3>
                    <p>Access useful notes and study materials for different subjects.</p>
                    <a href="https://www.geeksforgeeks.org/">Explore Notes →</a>
                </article>

                <article>
                    <h3>Online Tutorials</h3>
                    <p>Learn new concepts through step-by-step tutorials.</p>
                    <a href="https://www.w3schools.com/">View Tutorials →</a>
                </article>

                <article>
                    <h3>Practice Exercises</h3>
                    <p>Test your knowledge with exercises and examples.</p>
                    <a href="https://www.hackerrank.com/">Start Practicing →</a>
                </article>
            </div>
        </section>

        <!-- Multimedia Section -->
        <section id="tutorials" class="multimedia">
            <h2>Multimedia Learning</h2>
            <p class="subtitle">Learn through videos and audio lessons.</p>

            <div class="media-grid">

                <article class="media-card">
                    <h3>Video Tutorial</h3>
                    <video controls width="100%">
                        <source src="https://www.w3schools.com/html/mov_bbb.mp4"
                                type="video/mp4">
                        Your browser does not support video.
                    </video>
                    <p>Watch an educational video lesson.</p>
                </article>

                <article class="media-card">
                    <h3>Audio Lesson</h3>
                    <audio controls>
                        <source src="https://www.w3schools.com/html/horse.mp3"
                                type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                    <p>Listen to an audio lesson.</p>
                </article>

            </div>
        </section>

        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Study Corner</h2>

            <h3>Latest Announcements</h3>
            <ul>
                <li>New programming tutorials available.</li>
                <li>Mathematics practice materials updated.</li>
                <li>Weekly learning resources added.</li>
            </ul>

            <h3>Study Tips</h3>
            <ol>
                <li>Create a daily study schedule.</li>
                <li>Take short breaks.</li>
                <li>Practice what you learn.</li>
                <li>Stay consistent.</li>
            </ol>
        </aside>

        <!-- About Section -->
        <section id="about" class="about">
            <h2>About EduSpace</h2>
            <p>
                EduSpace is a student-friendly learning platform designed
                to make education more accessible. Our goal is to help
                students explore resources, develop skills and learn
                at their own pace.
            </p>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <h2>EduSpace.</h2>
        <p>Your journey towards knowledge starts here.</p>
        <p>© 2026 EduSpace. All Rights Reserved.</p>
    </footer>

</body>
</html>
