<?php
// Expects: $title, $description, $imageAlt, $weeks, $categoryId, $levelId,
//          $categories, $levels, $submitLabel, optional $record (edit page)
?>
<form method="post" enctype="multipart/form-data" class="form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="150"
         value="<?= htmlspecialchars($title) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>

  <label for="category_id">Category</label>
  <select id="category_id" name="category_id">
    <option value="">-- choose --</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= (int) $c['category_id'] ?>"
        <?= (string) $categoryId === (string) $c['category_id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($c['category_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="level_id">Level</label>
  <select id="level_id" name="level_id">
    <option value="">-- choose --</option>
    <?php foreach ($levels as $l): ?>
      <option value="<?= (int) $l['level_id'] ?>"
        <?= (string) $levelId === (string) $l['level_id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($l['level_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="weeks">Duration (weeks)</label>
  <input type="number" id="weeks" name="weeks" min="1" max="104"
         value="<?= htmlspecialchars($weeks) ?>">

  <label for="details">Course details (one per line, maximum 10)</label>
  <textarea id="details" name="details" rows="4"><?= htmlspecialchars($detailsText) ?></textarea>

  <?php if (!empty($record['image_url'])): ?>
    <p>Current image:</p>
    <img class="thumb"
         src="<?= htmlspecialchars(preg_match('#^https?://#i', $record['image_url']) ? $record['image_url'] : 'uploads/' . rawurlencode($record['image_url'])) ?>"
         alt="">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <label for="image_alt">Image description (alt text)</label>
  <input type="text" id="image_alt" name="image_alt" maxlength="255"
         value="<?= htmlspecialchars($imageAlt) ?>">

  <button type="submit"><?= htmlspecialchars($submitLabel) ?></button>
  <a href="index.php">Cancel</a>
</form>