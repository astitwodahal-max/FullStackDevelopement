<?php
require_once 'functions.php';
 

$courses = [
  [
    "title"       => "Web Development Fundamentals",
    "description" => "Learn how websites are built using HTML and CSS. This module covers page structure, styling, layouts and responsive design.",
    "image"       => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=70",
    "alt"         => "Laptop on a desk showing web development code",
    "category"    => "Programming",
    "level"       => "Beginner",
    "length"      => "6 weeks",
    "tag_class"   => "",
    "details"     => [
      "12 lessons · 6 hours",
      "Includes exercises and a mini project",
      "Certificate of completion"
    ]
  ],
  [
    "title"       => "JavaScript Essentials",
    "description" => "Variables, functions, DOM manipulation and events.",
    "image"       => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=900&q=70",
    "alt"         => "JavaScript code displayed on a computer screen",
    "category"    => "Programming",
    "level"       => "Intermediate",
    "length"      => "5 weeks",
    "tag_class"   => "tag-green",
    "details"     => [
      "15 lessons",
      "Quizzes after each unit"
    ]
  ],
  [
    "title"       => "Database Basics",
    "description" => "Tables, keys, relationships and simple SQL queries.",
    "image"       => "https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=900&q=70",
    "alt"         => "Digital globe with connected data points representing databases",
    "category"    => "Data",
    "level"       => "Beginner",
    "length"      => "4 weeks",
    "tag_class"   => "tag-orange",
    "details"     => [
      "10 lessons",
      "Practice datasets"
    ]
  ],
  [
    "title"       => "Data Structures & Algorithms",
    "description" => "Arrays, linked lists, trees, sorting and searching.",
    "image"       => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=900&q=70",
    "alt"         => "Mathematical equations written on a chalkboard",
    "category"    => "Computer Science",
    "level"       => "Advanced",
    "length"      => "8 weeks",
    "tag_class"   => "tag-purple",
    "details"     => [
      "20 lessons",
      "Weekly challenges"
    ]
  ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks      = getTotalWeeks($courses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="LearnHub - a student learning resource platform with courses, tutorials, videos and study materials.">
  <title>LearningPlatform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a href="#home" class="brand">
        <span class="brand-logo" aria-hidden="true">LP</span>
        <span class="brand-text">
          <strong>Learning Platform</strong>
          <small>Learn. Practice. Succeed.</small>
        </span>
      </a>

      <nav class="main-nav" aria-label="Main navigation">
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#categories">Categories</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#video">Video Lessons</a></li>
          <li><a href="#podcast">Audio</a></li>
          <li><a href="#tips">Study Tips</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <div class="layout">

    <main>
      <section id="home" class="hero">
        <div class="hero-text">
          <h1>Welcome to Learning Platform</h1>
          <p>
            Your one-stop platform for lecture notes, tutorials, practice
            exercises, videos and audio lessons. Explore resources made for
            students, organised by subject and difficulty.
          </p>
          <div class="hero-buttons">
            <a href="#courses" class="btn btn-primary">Browse Courses</a>
            <a href="#video" class="btn btn-secondary">Watch a Lesson</a>
          </div>
        </div>
        <figure class="hero-figure">
          <img
            src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=70"
            alt="A group of students studying together around a table with laptops and notebooks">
          <figcaption>Learning Platform helps students understand topics faster.</figcaption>
        </figure>
      </section>

      <section id="categories" class="section">
        <h2>Resource Categories</h2>
        <p class="section-intro">Pick a subject area to find notes, slides and practice material.</p>

        <div class="category-list">
          <article class="category-card">
            <img
              src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=500&q=70"
              alt="Programming code displayed on a computer screen">
            <h3>Programming</h3>
            <p>HTML, CSS, JavaScript, Python and more.</p>
            <a href="#courses">View resources</a>
          </article>

          <article class="category-card">
            <img
              src="https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=500&q=70"
              alt="Mathematics equations written on a chalkboard">
            <h3>Mathematics</h3>
            <p>Algebra, calculus, statistics and discrete maths.</p>
            <a href="#courses">View resources</a>
          </article>

          <article class="category-card">
            <img
              src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=500&q=70"
              alt="Digital globe with network connections representing networking and the internet">
            <h3>Networking</h3>
            <p>Protocols, security basics and cloud concepts.</p>
            <a href="#courses">View resources</a>
          </article>

          <article class="category-card">
            <img
              src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=500&q=70"
              alt="Notebook and pen ready for academic writing">
            <h3>Academic Writing</h3>
            <p>Essays, referencing and report writing guides.</p>
            <a href="#courses">View resources</a>
          </article>
        </div>
      </section>

      <section id="courses" class="section">
        <h2>Featured Courses &amp; Modules</h2>
        <p class="section-intro">Start with these popular learning modules.</p>

        <div class="course-grid">
          <?php foreach ($courses as $index => $course): ?>
            <article class="course-card<?php echo $index === 0 ? ' course-featured' : ''; ?>">
              <img
                src="<?php echo htmlspecialchars($course['image']); ?>"
                alt="<?php echo htmlspecialchars($course['alt']); ?>">
              <div class="course-body">
                <span class="tag <?php echo htmlspecialchars($course['tag_class']); ?>">
                  <?php echo htmlspecialchars($course['level']); ?>
                </span>
                <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                <p class="course-category">Category: <?php echo htmlspecialchars($course['category']); ?></p>
                <p><?php echo htmlspecialchars($course['description']); ?></p>
                <ul>
                  <?php foreach ($course['details'] as $detail): ?>
                    <li><?php echo htmlspecialchars($detail); ?></li>
                  <?php endforeach; ?>
                </ul>
                <a href="#" class="btn btn-primary">Start Course</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- 3.1 Beginner Courses (array_filter via getCoursesByLevel) -->
        <h3>Beginner Courses</h3>
        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="course-card">
              <img
                src="<?php echo htmlspecialchars($course['image']); ?>"
                alt="<?php echo htmlspecialchars($course['alt']); ?>">
              <div class="course-body">
                <span class="tag <?php echo htmlspecialchars($course['tag_class']); ?>">
                  <?php echo htmlspecialchars($course['level']); ?>
                </span>
                <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                <p class="course-category">Category: <?php echo htmlspecialchars($course['category']); ?></p>
                <p><?php echo htmlspecialchars($course['description']); ?></p>
                <ul>
                  <?php foreach ($course['details'] as $detail): ?>
                    <li><?php echo htmlspecialchars($detail); ?></li>
                  <?php endforeach; ?>
                </ul>
                <a href="#" class="btn btn-primary">Start Course</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- 3.2 Course at a glance (array_map via getCourseSummaries) -->
        <h3>Course at a glance</h3>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?php echo htmlspecialchars($summary); ?></li>
          <?php endforeach; ?>
        </ul>

        <!-- 3.3 Total study time (array_reduce via getTotalWeeks) -->
        <p><strong>Total study time: <?php echo formatDuration($totalWeeks); ?></strong></p>
      </section>

      <section id="video" class="section">
        <h2>Video Lesson</h2>
        <p class="section-intro">Watch a short introductory lesson. Use the controls to play, pause and adjust volume.</p>

        <figure class="media-figure">
          <video controls preload="metadata" poster="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1000&q=70">
            <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
            Your browser does not support the HTML5 video element.
          </video>
          <figcaption>Lesson 1: Introduction to Digital Learning (sample video).</figcaption>
        </figure>
      </section>

      <section id="podcast" class="section">
        <h2>Audio Lessons &amp; Study Podcast</h2>
        <p class="section-intro">Listen on the go while commuting or revising.</p>

        <article class="audio-card">
          <img
            src="https://images.unsplash.com/photo-1478737270239-2f02b77fc618?auto=format&fit=crop&w=400&q=70"
            alt="Studio microphone and headphones used for recording a podcast">
          <div class="audio-info">
            <h3>Episode 1: How to Study Smarter</h3>
            <p>Practical techniques for focus, memory and exam preparation.</p>
            <audio controls>
              <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
              Your browser does not support the HTML5 audio element.
            </audio>
          </div>
        </article>
      </section>

      <section id="tips" class="section">
        <h2>Study Tips</h2>
        <div class="tips-wrap">
          <article class="tip">
            <h3>Plan Your Week</h3>
            <ol>
              <li>List all deadlines</li>
              <li>Split big tasks into small ones</li>
              <li>Schedule revision slots</li>
            </ol>
          </article>
          <article class="tip">
            <h3>Active Recall</h3>
            <ul>
              <li>Test yourself with flashcards</li>
              <li>Explain topics in your own words</li>
              <li>Solve past papers</li>
            </ul>
          </article>
          <article class="tip">
            <h3>Healthy Habits</h3>
            <ul>
              <li>Sleep 7&ndash;8 hours</li>
              <li>Take short breaks</li>
              <li>Stay hydrated</li>
            </ul>
          </article>
        </div>
      </section>

    </main>

    <aside class="sidebar" aria-label="Secondary information">
      <section class="side-box">
        <h2>Announcements</h2>
        <ul>
          <li><strong>New:</strong> JavaScript Essentials module is live.</li>
          <li><strong>Reminder:</strong> Week 1 workshop submission is due Friday.</li>
          <li><strong>Event:</strong> Study group meets Saturday 10 AM.</li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
          <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">CSS Grid Guide</a></li>
          <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">CSS Flexbox Guide</a></li>
        </ul>
      </section>

      <section class="side-box">
        <h2>Upcoming Deadlines</h2>
        <ul>
          <li>Assignment 1 &ndash; 5 days left</li>
          <li>Quiz 2 &ndash; 8 days left</li>
          <li>Group project &ndash; 3 weeks left</li>
        </ul>
      </section>
    </aside>

  </div>

  <footer id="contact" class="site-footer">
    <div class="footer-grid">
      <section class="footer-about">
        <h2>Learning Platform</h2>
        <p>A free learning platform created to help students access quality academic resources anytime, anywhere.</p>
      </section>

      <section>
        <h2>Explore</h2>
        <ul>
          <li><a href="#categories">Categories</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#video">Video Lessons</a></li>
          <li><a href="#tips">Study Tips</a></li>
        </ul>
      </section>

      <section>
        <h2>Contact</h2>
        <ul>
          <li>Email: <a href="mailto:support@LearningPlatform.example">support@LearningPlatform.example</a></li>
          <li>Phone: +977-1-0000000</li>
          <li>Kathmandu, Nepal</li>
        </ul>
      </section>
    </div>
    <p class="copyright">&copy; 2026 LearningPlatform. Built for the Week 2 Workshop.</p>
  </footer>

</body>
</html>