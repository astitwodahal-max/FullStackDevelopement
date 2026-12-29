<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$levelOptions = $pdo->query('SELECT level_id, level_name FROM level ORDER BY level_id')->fetchAll();

$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');          // level_id
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];
if ($search !== '') {
    $where[] = '(c.title LIKE :s1 OR c.description LIKE :s2 OR cat.category_name LIKE :s3)';
    $params['s1'] = '%' . $search . '%';
    $params['s2'] = '%' . $search . '%';
    $params['s3'] = '%' . $search . '%';
}
if ($filter !== '' && filter_var($filter, FILTER_VALIDATE_INT) !== false) {
    $where[] = 'c.level_id = :filter';
    $params['filter'] = (int) $filter;
} else {
    $filter = '';
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM course c
              LEFT JOIN category cat ON cat.category_id = c.category_id
              LEFT JOIN level lv ON lv.level_id = c.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = "SELECT c.course_id, c.title, c.description, c.image_url, c.image_alt,
               cat.category_name AS category, lv.level_name AS level, lv.tag_class,
               CONCAT(c.duration_weeks, ' weeks') AS length"
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Course details for the courses on this page (table: course_detail)
$details = [];
if ($rows) {
    $ids = array_column($rows, 'course_id');
    $ph  = implode(',', array_fill(0, count($ids), '?'));
    $d   = $pdo->prepare("SELECT course_id, detail_text FROM course_detail WHERE course_id IN ($ph) ORDER BY course_id, sort_order");
    $d->execute($ids);
    foreach ($d->fetchAll() as $r) {
        $details[$r['course_id']][] = $r['detail_text'];
    }
}

// Week 2 functions now work on the database rows (current page)
$beginnerCourses = getCoursesByLevel($rows, 'Beginner');
$courseSummaries = getCourseSummaries($rows);
$totalWeeks      = getTotalWeeks($rows);

function imageSrc(string $img): string {
    return preg_match('#^https?://#i', $img) ? $img : 'uploads/' . rawurlencode($img);
}

$pageTitle = 'LearningPlatform';
require __DIR__ . '/header.php';
?>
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
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=70"
               alt="A group of students studying together around a table with laptops and notebooks">
          <figcaption>Learning Platform helps students understand topics faster.</figcaption>
        </figure>
      </section>

      <section id="categories" class="section">
        <h2>Resource Categories</h2>
        <p class="section-intro">Pick a subject area to find notes, slides and practice material.</p>
        <div class="category-list">
          <article class="category-card">
            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=500&q=70" alt="Programming code displayed on a computer screen">
            <h3>Programming</h3>
            <p>HTML, CSS, JavaScript, Python and more.</p>
            <a href="index.php?q=Programming#courses">View resources</a>
          </article>
          <article class="category-card">
            <img src="https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=500&q=70" alt="Mathematics equations written on a chalkboard">
            <h3>Mathematics</h3>
            <p>Algebra, calculus, statistics and discrete maths.</p>
            <a href="index.php?q=Mathematics#courses">View resources</a>
          </article>
          <article class="category-card">
            <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=500&q=70" alt="Digital globe with network connections representing networking and the internet">
            <h3>Networking</h3>
            <p>Protocols, security basics and cloud concepts.</p>
            <a href="index.php?q=Networking#courses">View resources</a>
          </article>
          <article class="category-card">
            <img src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=500&q=70" alt="Notebook and pen ready for academic writing">
            <h3>Academic Writing</h3>
            <p>Essays, referencing and report writing guides.</p>
            <a href="index.php?q=Writing#courses">View resources</a>
          </article>
        </div>
      </section>

      <section id="courses" class="section">
        <h2>Featured Courses &amp; Modules</h2>
        <p class="section-intro">Start with these popular learning modules.</p>

        <form method="get" action="index.php#courses" class="search-form" role="search">
          <label for="q" class="visually-hidden">Search courses</label>
          <input type="search" id="q" name="q" placeholder="Search courses..."
                 value="<?= htmlspecialchars($search) ?>">
          <label for="filter" class="visually-hidden">Level</label>
          <select id="filter" name="filter">
            <option value="">All levels</option>
            <?php foreach ($levelOptions as $lo): ?>
              <option value="<?= (int) $lo['level_id'] ?>"
                <?= $filter === (string) $lo['level_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($lo['level_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-primary">Search</button>
          <a href="index.php#courses">Reset</a>
          <a href="add.php" class="btn btn-primary">+ Add Course</a>
        </form>

        <div class="course-grid">
          <?php if (!$rows): ?>
            <p>No records found.</p>
          <?php endif; ?>
          <?php foreach ($rows as $row): ?>
            <article class="course-card">
              <?php if (!empty($row['image_url'])): ?>
                <img src="<?= htmlspecialchars(imageSrc($row['image_url'])) ?>"
                     alt="<?= htmlspecialchars($row['image_alt'] ?? '') ?>">
              <?php endif; ?>
              <div class="course-body">
                <span class="tag <?= htmlspecialchars($row['tag_class'] ?? '') ?>">
                  <?= htmlspecialchars($row['level'] ?? '') ?>
                </span>
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p class="course-category">Category: <?= htmlspecialchars($row['category'] ?? '') ?> &middot; <?= htmlspecialchars($row['length']) ?></p>
                <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
                <?php if (!empty($details[$row['course_id']])): ?>
                  <ul>
                    <?php foreach ($details[$row['course_id']] as $d): ?>
                      <li><?= htmlspecialchars($d) ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
                <div class="card-actions">
                  <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                  <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <nav class="pagination" aria-label="Pages">
<?php
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') {
        $linkParams['q'] = $search;
    }
    if ($filter !== '') {
        $linkParams['filter'] = $filter;
    }
    $url = 'index.php?' . http_build_query($linkParams) . '#courses';
    $cls = $i === $page ? ' class="current"' : '';
    echo '<a' . $cls . ' href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
}
?>
        </nav>

        <h3>Beginner Courses</h3>
        <div class="course-grid">
          <?php if (!$beginnerCourses): ?>
            <p>No records found.</p>
          <?php endif; ?>
          <?php foreach ($beginnerCourses as $row): ?>
            <article class="course-card">
              <?php if (!empty($row['image_url'])): ?>
                <img src="<?= htmlspecialchars(imageSrc($row['image_url'])) ?>"
                     alt="<?= htmlspecialchars($row['image_alt'] ?? '') ?>">
              <?php endif; ?>
              <div class="course-body">
                <span class="tag <?= htmlspecialchars($row['tag_class'] ?? '') ?>"><?= htmlspecialchars($row['level']) ?></span>
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p class="course-category">Category: <?= htmlspecialchars($row['category'] ?? '') ?> &middot; <?= htmlspecialchars($row['length']) ?></p>
                <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
                <?php if (!empty($details[$row['course_id']])): ?>
                  <ul>
                    <?php foreach ($details[$row['course_id']] as $d): ?>
                      <li><?= htmlspecialchars($d) ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <h3>Course at a glance</h3>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>

        <p><strong>Total study time (this page): <?= htmlspecialchars(formatDuration($totalWeeks)) ?></strong></p>
      </section>

      <section id="manage" class="section">
        <h2>Manage Courses</h2>
        <p class="section-intro">Add, edit or delete courses.</p>
        <div class="course-tools">
          <a href="add.php" class="btn btn-primary">+ Add Course</a>
        </div>
        <div class="table-wrap">
          <table class="manage-table">
            <thead>
              <tr><th>Title</th><th>Category</th><th>Level</th><th>Length</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php if (!$rows): ?>
                <tr><td colspan="5">No records found.</td></tr>
              <?php endif; ?>
              <?php foreach ($rows as $row): ?>
                <tr>
                  <td><?= htmlspecialchars($row['title']) ?></td>
                  <td><?= htmlspecialchars($row['category'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['level'] ?? '') ?></td>
                  <td><?= htmlspecialchars($row['length']) ?></td>
                  <td class="actions">
                    <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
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
          <img src="https://images.unsplash.com/photo-1478737270239-2f02b77fc618?auto=format&fit=crop&w=400&q=70"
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
<?php require __DIR__ . '/footer.php'; ?>