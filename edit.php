<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, title, description, image_url, image_alt, duration_weeks, category_id, level_id
     FROM course WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$categories = $pdo->query('SELECT category_id, category_name FROM category ORDER BY category_name')->fetchAll();
$levels     = $pdo->query('SELECT level_id, level_name FROM level ORDER BY level_id')->fetchAll();

$title       = $record['title'];
$description = $record['description'] ?? '';
$imageAlt    = $record['image_alt'] ?? '';
$weeks       = (string) $record['duration_weeks'];
$categoryId  = (string) $record['category_id'];
$levelId     = (string) $record['level_id'];
$dstmt = $pdo->prepare('SELECT detail_text FROM course_detail WHERE course_id = :id ORDER BY sort_order');
$dstmt->execute(['id' => $id]);
$detailsText = implode("\n", $dstmt->fetchAll(PDO::FETCH_COLUMN));
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageAlt    = trim($_POST['image_alt'] ?? '');
    $weeks       = trim($_POST['weeks'] ?? '');
    $categoryId  = trim($_POST['category_id'] ?? '');
    $levelId     = trim($_POST['level_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if (mb_strlen($description) > 2000) {
        $errors[] = 'Description must be 2000 characters or fewer.';
    }
    if (mb_strlen($imageAlt) > 255) {
        $errors[] = 'Image description must be 255 characters or fewer.';
    }
    $weeksInt = filter_var($weeks, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 104]]);
    if ($weeksInt === false) {
        $errors[] = 'Duration must be a whole number from 1 to 104.';
    }
    $detailsText = trim($_POST['details'] ?? '');
    $detailLines = parseDetails($detailsText);
    if (count($detailLines) > 10) {
        $errors[] = 'Please enter at most 10 course details.';
    }
    foreach ($detailLines as $dl) {
        if (mb_strlen($dl) > 255) {
            $errors[] = 'Each course detail must be 255 characters or fewer.';
            break;
        }
    }
    $categoryInt = filter_var($categoryId, FILTER_VALIDATE_INT);
    if ($categoryInt === false || !in_array($categoryInt, array_map('intval', array_column($categories, 'category_id')), true)) {
        $errors[] = 'Please choose a valid category.';
    }
    $levelInt = filter_var($levelId, FILTER_VALIDATE_INT);
    if ($levelInt === false || !in_array($levelInt, array_map('intval', array_column($levels, 'level_id')), true)) {
        $errors[] = 'Please choose a valid level.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                'UPDATE course
                 SET title = :title,
                     description = :description,
                     image_url = COALESCE(:image, image_url),
                     image_alt = :alt,
                     duration_weeks = :weeks,
                     category_id = :category,
                     level_id = :level
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'image'       => $imageFile, // NULL keeps the current image
                'alt'         => $imageAlt,
                'weeks'       => $weeksInt,
                'category'    => $categoryInt,
                'level'       => $levelInt,
                'id'          => $id,
            ]);
            saveDetails($pdo, $id, $detailLines);
            $pdo->commit();
            // Remove the old file only if it was an uploaded file (not an external URL)
            if ($imageFile !== null && !empty($record['image_url'])
                && !preg_match('#^https?://#i', $record['image_url'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['image_url']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit Course';
$submitLabel = 'Save changes';
require __DIR__ . '/header.php';
?>
      <section class="section">
        <h2>Edit Course</h2>
        <?php if ($errors): ?>
          <ul class="errors">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <?php require __DIR__ . '/course_form.php'; ?>
      </section>
<?php require __DIR__ . '/footer.php'; ?>