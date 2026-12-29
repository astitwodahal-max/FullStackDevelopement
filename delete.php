<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, image_url FROM course WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $pdo->prepare('DELETE FROM course_detail WHERE course_id = :id')->execute(['id' => $id]);
        $del = $pdo->prepare('DELETE FROM course WHERE course_id = :id');
        $del->execute(['id' => $id]);
        $pdo->commit();

        if (!empty($record['image_url']) && !preg_match('#^https?://#i', $record['image_url'])) {
            $path = __DIR__ . '/uploads/' . basename($record['image_url']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete Course';
require __DIR__ . '/header.php';
?>
      <section class="section">
        <h2>Delete Course</h2>
        <?php if ($error): ?>
          <p class="errors"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <p>Are you sure you want to delete
           <strong><?= htmlspecialchars($record['title']) ?></strong>?</p>
        <form method="post" class="form">
          <button type="submit">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
<?php require __DIR__ . '/footer.php'; ?>