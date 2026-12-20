<?php


function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}


function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["level"] === $level
  );
}


function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . $course["length"] . ")",
    $courses
  );
}


function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["length"],
    0
  );
}


// ---- Course details (table: course_detail) ----
function parseDetails(string $text): array {
  $out = [];
  foreach (preg_split('/\R/', $text) as $line) {
    $line = trim($line);
    if ($line !== '') {
      $out[] = $line;
    }
  }
  return $out;
}

function saveDetails(PDO $pdo, int $courseId, array $lines): void {
  $del = $pdo->prepare('DELETE FROM course_detail WHERE course_id = :id');
  $del->execute(['id' => $courseId]);
  $ins = $pdo->prepare(
    'INSERT INTO course_detail (course_id, detail_text, sort_order)
     VALUES (:course, :text, :sort)'
  );
  foreach ($lines as $i => $text) {
    $ins->execute(['course' => $courseId, 'text' => $text, 'sort' => $i + 1]);
  }
}