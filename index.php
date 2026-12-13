
<?php

require_once 'functions.php';
require_once 'functions.php';

// Featured Courses Array
$featuredCourses = [

    [
        "title" => "Introduction to Algebra",
        "description" => "Learn variables, equations, expressions, and essential problem-solving techniques.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=700&q=85",
        "alt" => "Mathematical equations and geometric shapes",
        "category" => [
            "Name" => "Mathematics",
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ],
        "lessons" => 8
    ],

    [
        "title" => "Fundamentals of Chemistry",
        "description" => "Explore atoms, chemical reactions, elements, and the science of matter.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=700&q=85",
        "alt" => "Scientific laboratory equipment used for chemistry experiments",
        "category" => [
            "Name" => "Science",
            "Level" => "Beginner",
            "Length" => "10 weeks"
        ],
        "lessons" => 10
    ],

    [
        "title" => "Web Development Basics",
        "description" => "Understand HTML, CSS, responsive design, and the foundations of the web.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=85",
        "alt" => "Student using a laptop to study computer programming",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => "12 weeks"
        ],
        "lessons" => 12
    ],

    [
        "title" => "Academic Writing Skills",
        "description" => "Improve your grammar, vocabulary, essay writing, and communication skills.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=700&q=85",
        "alt" => "Notebook and pen used for writing and language study",
        "category" => [
            "Name" => "Languages",
            "Level" => "Intermediate",
            "Length" => "6 weeks"
        ],
        "lessons" => 6
    ]

];

// Array Functions

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="LearnSpace is a student learning platform with courses, study resources, and multimedia lessons.">

    <title>LearnSpace | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- HEADER AND NAVIGATION -->

    <header class="site-header">

        <div class="container header-inner">

            <a href="#home" class="brand">
                <span class="brand-icon">L</span>
                <span class="brand-name">Learn<span>Space</span></span>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#resources">Resources</a>
                <a href="#media">Media</a>
                <a href="#announcements" class="nav-cta">Updates</a>
            </nav>

        </div>

    </header>


    <!-- HERO SECTION -->

    <section class="container hero" id="home">

        <div class="hero-content">

            <span class="hero-label">
                Your learning journey starts here
            </span>

            <h1>Discover. Learn. Achieve.</h1>

            <p>
                Explore engaging courses, discover useful study materials,
                and develop the skills you need to succeed in your academic
                journey.
            </p>

            <div class="hero-actions">

                <a href="#courses" class="btn btn-light">
                    Explore Courses
                </a>

                <a href="#resources" class="btn btn-outline">
                    Study Resources
                </a>

            </div>

        </div>

        <figure>

            <img
                class="hero-image"
                src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=85"
                alt="University students working together on a learning project"
            >

            <figcaption class="hero-caption">
                Learn together and achieve more.
            </figcaption>

        </figure>

    </section>


    <!-- MAIN CONTENT AND SIDEBAR -->

    <main class="container page-layout">

        <div class="main-content">


            <!-- FEATURED COURSES -->

            <section class="section" id="courses">

                <div class="section-heading">

                    <div>
                        <h2>Featured Courses</h2>
                        <p>Build your knowledge with our popular subjects.</p>
                    </div>

                    <a href="#resources" class="text-link">
                        View all resources →
                    </a>

                </div>

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <img
                                class="course-image"
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>"
                                loading="lazy"
                            >

                            <div class="course-body">

                                <span class="course-category">
                                    <?= htmlspecialchars($course["category"]["Name"]) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($course["title"]) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course["description"]) ?>
                                </p>

                                <div class="course-meta">

                                    <span>
                                        <?= $course["lessons"] ?> lessons
                                    </span>

                                    <span>
                                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    </span>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- BEGINNER COURSES -->

            <section class="section">

                <div class="section-heading">

                    <div>
                        <h2>Beginner Courses</h2>
                        <p>Courses suitable for beginners.</p>
                    </div>

                </div>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img
                                class="course-image"
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>"
                                loading="lazy"
                            >

                            <div class="course-body">

                                <span class="course-category">
                                    <?= htmlspecialchars($course["category"]["Name"]) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($course["title"]) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course["description"]) ?>
                                </p>

                                <div class="course-meta">

                                    <span>
                                        <?= $course["lessons"] ?> lessons
                                    </span>

                                    <span>
                                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    </span>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- COURSE AT A GLANCE -->

            <section class="section">

                <div class="section-heading">

                    <div>
                        <h2>Course at a Glance</h2>
                        <p>A quick summary of all courses.</p>
                    </div>

                </div>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>

                </ul>

            </section>


            <!-- TOTAL STUDY TIME -->

            <section class="section">

                <h2>Total Study Time</h2>

                <p>
                    Total study time:
                    <?= $totalWeeks ?> weeks
                </p>

            </section>


            <!-- STUDY RESOURCES -->

            <section class="section" id="resources">

                <div class="section-heading">

                    <div>
                        <h2>Study Resources</h2>
                        <p>Useful materials to support your learning.</p>
                    </div>

                </div>

                <div class="resource-list">

                    <article class="resource-item">

                        <div class="resource-icon" aria-hidden="true">
                            📘
                        </div>

                        <div class="resource-info">

                            <h3>Mathematics Study Guide</h3>

                            <p>
                                Algebra formulas, worked examples,
                                and practice exercises.
                            </p>

                        </div>

                        <a
                            href="https://www.khanacademy.org/math"
                            class="resource-action"
                            aria-label="Explore mathematics resources"
                            target="_blank"
                            rel="noopener noreferrer"
                        >↗</a>

                    </article>


                    <article class="resource-item">

                        <div class="resource-icon" aria-hidden="true">
                            🧪
                        </div>

                        <div class="resource-info">

                            <h3>Science Learning Library</h3>

                            <p>
                                Explore biology, chemistry,
                                physics, and scientific discoveries.
                            </p>

                        </div>

                        <a
                            href="https://www.khanacademy.org/science"
                            class="resource-action"
                            aria-label="Explore science resources"
                            target="_blank"
                            rel="noopener noreferrer"
                        >↗</a>

                    </article>


                    <article class="resource-item">

                        <div class="resource-icon" aria-hidden="true">
                            💻
                        </div>

                        <div class="resource-info">

                            <h3>Computer Science Tutorials</h3>

                            <p>
                                Learn programming concepts,
                                algorithms, and web development.
                            </p>

                        </div>

                        <a
                            href="https://developer.mozilla.org/en-US/docs/Learn_web_development"
                            class="resource-action"
                            aria-label="Explore web development tutorials"
                            target="_blank"
                            rel="noopener noreferrer"
                        >↗</a>

                    </article>

                </div>

            </section>


            <!-- MULTIMEDIA LEARNING -->

            <section class="section" id="media">

                <div class="section-heading">

                    <div>
                        <h2>Multimedia Learning</h2>
                        <p>Learn through videos and audio lessons.</p>
                    </div>

                </div>


                <article class="media-card">

                    <h3>Video Lesson: Exploring the Natural World</h3>

                    <p>
                        Observe patterns in nature and discover how
                        scientific observation helps us understand
                        the world around us.
                    </p>

                    <figure>

                        <div class="video-wrapper">

                            <video
                                controls
                                preload="metadata"
                                poster="https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?auto=format&fit=crop&w=1000&q=85"
                            >

                                <source
                                    src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                                    type="video/mp4"
                                >

                                Your browser does not support HTML5 video.

                            </video>

                        </div>

                        <figcaption class="media-caption">
                            Video lesson: observing a flower and its
                            movement in nature.
                        </figcaption>

                    </figure>

                </article>


                <article class="media-card">

                    <h3>Audio Lesson: Focus and Study Time</h3>

                    <p>
                        Use this instrumental audio sample during
                        independent study or a revision session.
                    </p>

                    <audio controls preload="metadata" class="audio-player">

                        <source
                            src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                            type="audio/mpeg"
                        >

                        Your browser does not support HTML5 audio.

                    </audio>

                    <p class="media-caption">
                        Audio learning resource for a focused study session.
                    </p>

                </article>

            </section>

        </div>


        <!-- SIDEBAR -->

        <aside class="sidebar" aria-label="Student information">


            <!-- LEARNING PROGRESS -->

            <section class="sidebar-card">

                <h2>Learning Progress</h2>

                <div class="progress-item">

                    <div class="progress-info">
                        <span>Mathematics</span>
                        <span>75%</span>
                    </div>

                    <div
                        class="progress-track"
                        role="progressbar"
                        aria-label="Mathematics progress"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="75"
                    >

                        <div class="progress-fill" style="width:75%"></div>

                    </div>

                </div>


                <div class="progress-item">

                    <div class="progress-info">
                        <span>Science</span>
                        <span>50%</span>
                    </div>

                    <div
                        class="progress-track"
                        role="progressbar"
                        aria-label="Science progress"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="50"
                    >

                        <div class="progress-fill green" style="width:50%"></div>

                    </div>

                </div>


                <div class="progress-item">

                    <div class="progress-info">
                        <span>Technology</span>
                        <span>30%</span>
                    </div>

                    <div
                        class="progress-track"
                        role="progressbar"
                        aria-label="Technology progress"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="30"
                    >

                        <div class="progress-fill orange" style="width:30%"></div>

                    </div>

                </div>

                <a href="#courses" class="text-link">
                    Continue learning →
                </a>

            </section>


            <!-- ANNOUNCEMENTS -->

            <section class="sidebar-card" id="announcements">

                <h2>Announcements</h2>

                <article class="announcement">

                    <time datetime="2026-11-30">
                        November 30, 2026
                    </time>

                    <h3>New Science Materials</h3>

                    <p>
                        New chemistry study materials and practice
                        activities are now available.
                    </p>

                </article>


                <article class="announcement">

                    <time datetime="2026-12-03">
                        December 3, 2026
                    </time>

                    <h3>Study Skills Workshop</h3>

                    <p>
                        Learn effective note-taking, revision,
                        and time-management techniques.
                    </p>

                </article>

            </section>


            <!-- STUDY TIP -->

            <section class="study-tip">

                <h2>💡 Study Tip of the Day</h2>

                <p>
                    Break your study sessions into smaller tasks.
                    After focusing for a while, take a short break
                    and return with a fresh mind.
                </p>

            </section>

        </aside>

    </main>


    <!-- FOOTER -->

    <footer class="site-footer">

        <div class="container">

            <div class="footer-grid">


                <div class="footer-brand">

                    <a href="#home" class="brand">

                        <span class="brand-icon">L</span>

                        <span class="brand-name">
                            Learn<span>Space</span>
                        </span>

                    </a>

                    <p>
                        Empowering students with accessible,
                        engaging, and meaningful learning resources
                        for a brighter academic future.
                    </p>

                </div>


                <nav class="footer-column" aria-label="Learning links">

                    <h2>Learning</h2>

                    <ul>
                        <li><a href="#courses">Courses</a></li>
                        <li><a href="#resources">Study Resources</a></li>
                        <li><a href="#media">Video Lessons</a></li>
                        <li><a href="#media">Audio Lessons</a></li>
                    </ul>

                </nav>


                <nav class="footer-column" aria-label="Useful links">

                    <h2>Useful Links</h2>

                    <ul>

                        <li>
                            <a
                                href="https://www.khanacademy.org/"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Khan Academy
                            </a>
                        </li>

                        <li>
                            <a
                                href="https://www.coursera.org/"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Coursera
                            </a>
                        </li>

                        <li>
                            <a
                                href="https://www.edx.org/"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                edX
                            </a>
                        </li>

                    </ul>

                </nav>

            </div>


            <div class="footer-bottom">

                <p>
                    &copy; 2026 LearnSpace. All rights reserved.
                </p>

                <p>
                    Designed for curious minds and lifelong learners.
                </p>

            </div>

        </div>

    </footer>

</body>

</html>
