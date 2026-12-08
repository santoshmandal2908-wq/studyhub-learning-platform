<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Web Development",
      "description" => "Learn HTML, CSS and JavaScript and build responsive websites from scratch.",
      "image" => "images/web-dev.jpg",
      "alt" => "Laptop showing web development code",
      "category" => ["Level" => "Beginner", "Length" => "6 weeks"],
      "link" => "https://developer.mozilla.org/en-US/docs/Learn",
      "linkText" => "Open MDN Learn"
    ],
    [
      "title" => "Python Basics",
      "description" => "Variables, loops, functions and simple projects for beginners.",
      "image" => "images/python.jpg",
      "alt" => "Python programming on a computer screen",
      "category" => ["Level" => "Beginner", "Length" => "5 weeks"],
      "link" => "https://docs.python.org/3/tutorial/",
      "linkText" => "Python Tutorial"
    ],
    [
      "title" => "Java Programming",
      "description" => "Object-oriented programming, classes and objects explained step by step.",
      "image" => "images/java.jpg",
      "alt" => "Java code written in a code editor",
      "category" => ["Level" => "Intermediate", "Length" => "8 weeks"],
      "link" => "https://dev.java/learn/",
      "linkText" => "Learn Java"
    ],
    [
      "title" => "Computational Mathematics",
      "description" => "Numerical methods and problem solving using Python.",
      "image" => "images/math.jpg",
      "alt" => "Mathematics formulas written on a board",
      "category" => ["Level" => "Intermediate", "Length" => "6 weeks"],
      "link" => "#tutorials",
      "linkText" => "See tutorials"
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyHub - Student Learning Resource Platform</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Header -->
  <header class="site-header">
    <div class="brand">
      <h1>StudyHub</h1>
      <p class="tagline">Learn. Practice. Grow.</p>
    </div>

    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#overview">Overview</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#media">Video &amp; Audio</a></li>
        <li><a href="#announcements">Announcements</a></li>
      </ul>
    </nav>
  </header>

  <div class="page-layout">

    <!-- Main content -->
    <main>

      <!-- Welcome -->
      <section id="home" class="hero">
        <h2>Welcome to StudyHub</h2>
        <p>
          StudyHub is a free learning resource platform for students. Find course
          materials, step-by-step tutorials, videos, and the latest academic
          announcements, all in one place.
        </p>
        <figure>
          <img src="images/hero-students.jpg"
               alt="Student studying on a laptop in a university library">
          <figcaption>Figure 1: Learning together makes studying easier.</figcaption>
        </figure>
      </section>

      <!-- Courses -->
      <section id="courses">
        <h2>Popular Courses</h2>
        <div class="card-grid">
          <?php foreach ($featuredCourses as $index => $course): ?>
            <article class="card<?= $index === 0 ? ' featured' : '' ?>">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p class="meta">
                <span class="badge"><?= $course["category"]["Level"] ?></span>
                <span class="badge"><?= $course["category"]["Length"] ?></span>
              </p>
              <a class="btn" href="<?= $course["link"] ?>"><?= $course["linkText"] ?></a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Course overview -->
      <section id="overview">
        <h2>Course Overview</h2>

        <h3>Beginner Courses</h3>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p class="meta">
                <span class="badge"><?= $course["category"]["Level"] ?></span>
                <span class="badge"><?= $course["category"]["Length"] ?></span>
              </p>
            </article>
          <?php endforeach; ?>
        </div>

        <h3 class="subheading">Courses at a Glance</h3>
        <ul class="summary-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>

        <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <!-- Tutorials -->
      <section id="tutorials">
        <h2>Study Tutorials</h2>
        <article>
          <h3>How to Learn Programming Effectively</h3>
          <ol>
            <li>Understand the concept before writing code.</li>
            <li>Practice with small examples every day.</li>
            <li>Build a mini project using what you learned.</li>
            <li>Read your errors carefully and fix them yourself.</li>
          </ol>
        </article>
        <article>
          <h3>Useful Study Materials</h3>
          <ul>
            <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
            <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
            <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener">Khan Academy</a></li>
          </ul>
        </article>
      </section>

      <!-- Video and audio -->
      <section id="media">
        <h2>Video &amp; Audio Lessons</h2>

        <div class="media-row">
          <article class="media-item">
            <h3>Video Lesson</h3>
            <video controls width="100%">
              <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </article>

          <article class="media-item">
            <h3>Audio Lesson</h3>
            <audio controls>
              <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <p>Listen to short audio notes while you revise.</p>
          </article>
        </div>
      </section>

      <!-- Announcements -->
      <section id="announcements">
        <h2>Announcements</h2>
        <article class="notice">
          <h3>Workshop Week 1</h3>
          <p>Submit your learning platform project before the deadline.</p>
        </article>
        <article class="notice">
          <h3>New Resources Added</h3>
          <p>New Python and Java study notes are available in the courses section.</p>
        </article>
      </section>

    </main>

    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>Quick Links</h2>
      <ul>
        <li><a href="#courses">Browse Courses</a></li>
        <li><a href="#tutorials">Study Tutorials</a></li>
        <li><a href="#media">Watch &amp; Listen</a></li>
      </ul>

      <h2>Study Tips</h2>
      <ul>
        <li>Study in short sessions of 25 minutes.</li>
        <li>Take notes in your own words.</li>
        <li>Revise a little every day.</li>
      </ul>

      <figure>
        <img src="images/notes.jpg"
             alt="Notebook and pen on a desk">
        <figcaption>Good notes make revision easy.</figcaption>
      </figure>
    </aside>

  </div>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="footer-grid">
      <section>
        <h3>StudyHub</h3>
        <p>A learning resource platform for students.</p>
      </section>
      <section>
        <h3>Explore</h3>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
        </ul>
      </section>
      <section>
        <h3>Contact</h3>
        <p>Email: santoshmandal2908@gmail.com</p>
      </section>
    </div>
    <p class="copyright">&copy; 2026 StudyHub. Built for Week 02 Workshop.</p>
  </footer>

</body>
</html>
