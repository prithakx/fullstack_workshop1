<?php
require_once 'functions.php';
require_once 'functions.php';

$courses = [
  [
    "title"       => "HTML Beginner Guide",
    "description" => "Learn the basics of HTML and how to create webpages.",
    "image"       => "html.png",
    "alt"         => "HTML logo on a dark screen",
    "category"    => [
      "Level"  => "Beginner",
      "Length" => 4
    ]
  ],
  [
    "title"       => "CSS Beginner Guide",
    "description" => "Understand how to style and layout webpages using CSS.",
    "image"       => "css.png",
    "alt"         => "CSS stylesheet with coloured rules",
    "category"    => [
      "Level"  => "Beginner",
      "Length" => 5
    ]
  ],
  [
    "title"       => "JavaScript Beginner Guide",
    "description" => "Add buttons, effects, and interactivity to your site.",
    "image"       => "js.png",
    "alt"         => "JavaScript code open in a code editor",
    "category"    => [
      "Level"  => "Intermediate",
      "Length" => 6
    ]
  ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks      = getTotalWeeks($courses);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>E Learn Nepal</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

  <header id="home">
    <img class="logo" src="E_learn.png" alt="E Learn Nepal">
    <nav>
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#about">About</a></li>
      </ul>
    </nav>
  </header>

  <main>

    <!-- Featured Subjects -->
    <section>
      <h2>Featured Subjects</h2>
      <div style="display: flex; gap: 20px; flex-wrap: wrap;">

        <article>
          <h3>Computer Science</h3>
          <p>Computer Science is not just about computers. It is the study of computation and information...</p>
          <ul>
            <li>Programming</li>
            <li>Networking</li>
            <li>Databases</li>
          </ul>
        </article>

        <article>
          <h3>Mathematics</h3>
          <p>Mathematics is the foundation of logic, problem solving, and modern technology.</p>
          <ul>
            <li>Algebra</li>
            <li>Statistics</li>
            <li>Calculus</li>
          </ul>
        </article>

        <article>
          <h3>English</h3>
          <p>Strong English skills open doors in academia, careers, and global communication.</p>
          <ul>
            <li>Reading</li>
            <li>Writing</li>
            <li>Grammar</li>
          </ul>
        </article>

      </div>
    </section>

    <!-- Study Guides (all courses) -->
    <section id="courses">
      <h2>Study Guides</h2>
      <div class="courses">

        <?php foreach ($courses as $course): ?>
          <article>
            <h3><?= $course["title"] ?></h3>
            <figure>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <figcaption><?= $course["description"] ?></figcaption>
            </figure>
            <span class="category-tag"><?= $course["category"]["Level"] ?></span>
          </article>
        <?php endforeach; ?>

      </div>
    </section>

    <!-- Beginner Courses (array_filter) -->
    <section>
      <h2>Beginner Courses</h2>
      <div class="courses">

        <?php foreach ($beginnerCourses as $course): ?>
          <article>
            <h3><?= $course["title"] ?></h3>
            <figure>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <figcaption><?= $course["description"] ?></figcaption>
            </figure>
            <span class="category-tag"><?= $course["category"]["Level"] ?></span>
          </article>
        <?php endforeach; ?>

      </div>
    </section>

    <!-- Course at a Glance (array_map + array_reduce) -->
    <section>
      <h2>Course at a Glance</h2>
      <ul>
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
        <?php endforeach; ?>
      </ul>
      <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
    </section>

    <div class="content">

      <!-- Practice Materials -->
      <section id="resources">
        <h2>Practice Materials</h2>
        <article>
          <h3>Video Tutorial</h3>
          <p>Watch and learn programming basics.</p>
          <video width="300" controls>
            <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
          </video>
        </article>
        <article>
          <h3>Audio Lesson</h3>
          <p>Listen to a learning podcast.</p>
          <audio controls>
            <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mp3">
          </audio>
        </article>
      </section>

      <!-- Study Tips -->
      <aside>
        <h2>Study Tips</h2>
        <ul>
          <li>Study a little every day</li>
          <li>Take regular breaks</li>
          <li>Practice what you learn</li>
          <li>Join study groups</li>
        </ul>
      </aside>

    </div>

  </main>

  <footer id="about">
    <h3>E Learn Nepal</h3>
    <p>Learn something new every day.</p>
    <p>Copyright 2026 E Learn Nepal</p>
  </footer>

</body>
</html>
