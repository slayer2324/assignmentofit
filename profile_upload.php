<?php
$name = "";
$errors = [];
$success = false;
$fileInfo = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validate Name
    $name = trim($_POST['username']);
    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters long.";
    }

    // Validate File
    if (!isset($_FILES['profile_pic']) || $_FILES['profile_pic']['error'] !== 0) {
        $errors[] = "Profile picture is required.";
    } else {
        $file = $_FILES['profile_pic'];
        $fileName = $file['name'];
        $fileTmp = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Allowed extensions
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($fileType, $allowed)) {
            $errors[] = "Invalid file type. Only JPG, JPEG, PNG, GIF allowed.";
        }

        if ($fileSize > 2 * 1024 * 1024) {
            $errors[] = "File size exceeds 2MB limit.";
        }
    }

    // Process upload if no errors
    if (empty($errors)) {

        if (!is_dir("uploads")) {
            mkdir("uploads");
        }

        $targetPath = "uploads/" . $fileName;

        if (move_uploaded_file($fileTmp, $targetPath)) {
            $success = true;

            $fileInfo = [
                'name' => $fileName,
                'size' => round($fileSize / 1024 / 1024, 2) . " MB",
                'type' => $file['type'],
                'path' => $targetPath
            ];
        } else {
            $errors[] = "Failed to upload file.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile Picture Upload</title>
</head>
<body>

<h2>Profile Picture Upload</h2>

<?php if (!empty($errors)): ?>
    <h3>Upload Errors:</h3>
    <ul style="color:red;">
        <?php foreach ($errors as $err): ?>
            <li><?= $err ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if ($success): ?>
    <h3 style="color:green;">Profile Picture Uploaded Successfully!</h3>

    <p><strong>User Name:</strong> <?= htmlspecialchars($name) ?></p>

    <h4>File Information:</h4>
    <p><strong>File Name:</strong> <?= $fileInfo['name'] ?></p>
    <p><strong>File Size:</strong> <?= $fileInfo['size'] ?></p>
    <p><strong>File Type:</strong> <?= $fileInfo['type'] ?></p>
    <p><strong>Saved Location:</strong> <?= $fileInfo['path'] ?></p>

    <img src="<?= $fileInfo['path'] ?>" width="200">
<?php endif; ?>

<hr>

<form method="POST" enctype="multipart/form-data">
    <label>Name:</label>
    <input type="text" name="username" required><br><br>

    <label>Profile Picture:</label>
    <input type="file" name="profile_pic" required><br><br>

    <button type="submit">Upload</button>
</form>

</body>
</html>
