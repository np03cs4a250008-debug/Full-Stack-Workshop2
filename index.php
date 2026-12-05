<?php
  require_once 'functions.php';
  require_once 'functions.php'; // second call is safe: require_once loads the file only once

  $featuredCourses = [
    [
      "title" => "Introduction to Java",
      "description" => "Learn Java programming fundamentals, object-oriented programming, and build simple applications through video lectures and exercises.",
      "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRqt2W2nhr2_FbnEgqREFDCQipT2XsqTRaLDBtzUoqODmeBZkvSmUWWwt5C&s=10",
      "alt" => "Java logo",
      "caption" => "Java Programming Logo",
      "category" => [
        "Level" => "Beginner",
        "Length" => "8 weeks"
      ]
    ],
    [
      "title" => "Database Management",
      "description" => "Learn SQL, database design, data organisation, and how to create, manage, and retrieve information from databases.",
      "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcREhPu4UXkiyFFW8ERMZjf-MqpXV5drjIZiUA12GeyB6Q&s=10",
      "alt" => "Database illustration",
      "caption" => "Database Management Illustration",
      "category" => [
        "Level" => "Intermediate",
        "Length" => "6 weeks"
      ]
    ],
    [
      "title" => "Game Development",
      "description" => "Learn how to create 3D games using Unity Engine.",
      "image" => "https://300mind.studio/wp-content/uploads/2023/07/unity-game-engine-1024x614-1.webp",
      "alt" => "Unity game engine",
      "caption" => "Unity Game Development Engine",
      "category" => [
        "Level" => "Beginner",
        "Length" => "10 weeks"
      ]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Workshop 1</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <header class="site-header">
    <nav class="nav">
      <div class="nav-logo">
      <img src="https://cdn.dribbble.com/userupload/10668229/file/original-3171b1e0f42709a8a5d9fb27fe295cec.png?crop=225x0-1665x1080" alt="Website Logo">
      </div>

      <div class="nav-title">
        <h1>SoloLearn</h1>
      </div>
      
      <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    
    <section class="hero" id="home">
  <div class="hero-text">
    <p class="eyebrow">Welcome to SoloLearn</p>
    <h1>Learn New Skills With Us</h1>
    <p class="hero-description">
      Welcome to SoloLearn. Explore courses that you like and learn new skills.
    </p>
  </div>

  <iframe 
    width="560" 
    height="315" 
    src="https://www.youtube.com/embed/Jco1r6hk6Z4?si=uJYBdkmMOL" 
    title="YouTube video player" 
    frameborder="0" 
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
    referrerpolicy="strict-origin-when-cross-origin" 
    allowfullscreen>
  </iframe>
</section>

    <section id="courses">
    <h2>Available Courses</h2>
    <p>These are the courses you can currently enroll in:</p>

    <div class="courses-container">

        <?php foreach ($featuredCourses as $course): ?>
        <div class="card">
            <figure>
                <img src="<?= $course["image"] ?>"
                     alt="<?= $course["alt"] ?>" class="card-image">
                <figcaption><?= $course["caption"] ?></figcaption>
            </figure>

            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
        </div>
        <?php endforeach; ?>

    </div>
</section>

<section id="beginner-courses">
    <h2>Beginner Courses</h2>
    <p>Courses that are a great place to start:</p>

    <div class="courses-container">

        <?php foreach ($beginnerCourses as $course): ?>
        <div class="card">
            <figure>
                <img src="<?= $course["image"] ?>"
                     alt="<?= $course["alt"] ?>" class="card-image">
                <figcaption><?= $course["caption"] ?></figcaption>
            </figure>

            <h3><?= $course["title"] ?></h3>
            <p><?= $course["description"] ?></p>
        </div>
        <?php endforeach; ?>

    </div>
</section>

<section id="course-summary">
    <h2>Course at a glance</h2>

    <ul>
        <?php foreach ($courseSummaries as $summary): ?>
        <li><?= $summary ?></li>
        <?php endforeach; ?>
    </ul>

    <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
</section>

<section id="audio-lectures">

    <h2>Audio Lectures</h2>

    <p>Listen to lectures and improve your knowledge on the go.</p>

    <div class="courses-container">

        <div class="card audio-card">

            <h3>Introduction to Java</h3>

            <p>Learn Java programming fundamentals and basic concepts.</p>

            <audio controls>
                <source src="java.mp3" type="audio/mpeg">
                Your browser does not support audio.
            </audio>

        </div>

        <div class="card audio-card">

            <h3>Database Management</h3>

            <p>Understand databases, SQL and data organisation.</p>

            <audio controls>
                <source src="db.mp3" type="audio/mpeg">
                Your browser does not support audio.
            </audio>

        </div>

        <div class="card audio-card">

            <h3>Web Development</h3>

            <p>Learn HTML, CSS and the fundamentals of website development.</p>

            <audio controls>
                <source src="unity.mp3" type="audio/mpeg">
                Your browser does not support audio.
            </audio>

        </div>

    </div>

</section>


    <section id="about">
      <h2>About the website</h2>
      <p>This is a simple learning website for students who want to learn new skills. Students can learn at their own pace and on their own schedule.</p>
    </section>
    <section id="contact-section">

    <h2>Contact Us Here</h2>
    <p>Follow us on social media to stay updated.</p>

    <div class="social-links">
        <a href="https://www.facebook.com/heraldcollegektm/" target="_blank">Facebook</a>
        <a href="https://www.instagram.com/heraldcollegektm/" target="_blank">Instagram</a>
    </div>

</section>

  </main>

<footer id="contact">

    <h2>SoloLearn</h2>
    <p>Learn new skills and explore technology with us.</p>

    <div class="footer-links">
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
    </div>

    <p class="copyright">
        &copy; 2026 Lily Thapa. All Rights Reserved.
    </p>

</footer>
</body>
</html>
