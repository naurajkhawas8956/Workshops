<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3"><?= htmlspecialchars($description) ?></textarea>

  <label for="level">Level</label>
  <select id="level" name="level">
    <option value="">Choose a level</option>
    <?php foreach ($levels as $option): ?>
      <option value="<?= htmlspecialchars($option) ?>" <?= $level === $option ? 'selected' : '' ?>>
        <?= htmlspecialchars($option) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="length">Length (weeks)</label>
  <input type="number" id="length" name="length" min="1" max="52" value="<?= htmlspecialchars($lengthInput) ?>">

  <?php if (!empty($currentImage)): ?>
    <p class="hint">Current image:</p>
    <img class="current-image" src="<?= htmlspecialchars(courseImageSrc($currentImage)) ?>" alt="">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
</form>
