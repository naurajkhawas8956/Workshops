<?php
require __DIR__ . '/auth_check.php';
// Connect to the database.
require __DIR__ . '/connect.php';

// Start with empty form values and no errors.
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$errors = [];
$title = '';
$description = '';
$level = '';
$lengthInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// Read and clean the form values.
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $lengthInput = trim($_POST['length'] ?? '');
    $length = filter_var($lengthInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]);

    // Check each field against the table columns.
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if (mb_strlen($description) > 255) {
        $errors[] = 'Description must be 255 characters or fewer.';
    }
    if (!in_array($level, $levels, true)) {
        $errors[] = 'Please choose a valid level.';
    }
    if ($length === false) {
        $errors[] = 'Length must be a whole number from 1 to 52 weeks.';
    }

    // Validate the uploaded image (size and real file type).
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

    // Move the image with a random safe name.
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // Insert the course and go back to the list.
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses (CourseTitle, CourseDescription, Level, Length, CourseImage)
                 VALUES (:title, :description, :level, :length, :image)'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description === '' ? null : $description,
                'level' => $level,
                'length' => $length,
                'image' => $imageFile, // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            // Remove the new image if the database save failed.
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

// Page settings for the shared layout.
$pageTitle = 'Add Course';
$buttonText = 'Add';
$currentImage = null;
require __DIR__ . '/functions.php';
require __DIR__ . '/header.php';
?>
        <h2>Add Course</h2>
<?php require __DIR__ . '/course_form.php'; ?>
<?php require __DIR__ . '/footer.php'; ?>
