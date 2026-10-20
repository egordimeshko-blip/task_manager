<?php
$errors = [];
$tasks = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($title === "") {
        $errors[] = "Назва є обов’язковою";
    }
    if ($description === "") {
        $errors[] = "Опис є обов’язковим";
    }

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['avatar']['tmp_name'];
        $fileName = $_FILES['avatar']['name'];
        $fileSize = $_FILES['avatar']['size'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileSize > 2 * 1024 * 1024) {
            $errors[] = "Файл завеликий!";
        }

        if (!in_array($fileExtension, ['jpg', 'jpeg', 'png'])) {
            $errors[] = "Дозволені лише JPG або PNG.";
        }

        if (empty($errors)) {
            $uploadDir = __DIR__ . "/uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $destPath = $uploadDir . $fileName;
            if (!move_uploaded_file($fileTmpPath, $destPath)) {
                $errors[] = "Помилка при збереженні файлу.";
            }
        }
    } else {
        $errors[] = "Файл не завантажено.";
    }

    if (empty($errors)) {
        $tasks[] = [
            "title" => $title,
            "description" => $description,
            "priority" => $_POST["priority"] ?? "Low",
            "is_completed" => false
        ];
    }

    echo "<pre>";
    var_dump($_FILES);
    echo "</pre>";
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Створити завдання</title>
    <style>
        .error { color: red; }
        .task-done { color: green; text-decoration: line-through; }
        .task-pending { color: gray; }
    </style>
</head>
<body>

<h1>Нове завдання</h1>

<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?= $error ?></p>
    <?php endforeach; ?>
<?php endif; ?>

<form action="create.php" method="POST" enctype="multipart/form-data">
    <label>Назва:
        <input type="text" name="title">
    </label><br><br>

    <label>Опис:
        <textarea name="description"></textarea>
    </label><br><br>

    <label>Пріоритет:
        <select name="priority">
            <option>Low</option>
            <option>Medium</option>
            <option>High</option>
        </select>
    </label><br><br>

    <label>Аватар:
        <input type="file" name="avatar" accept="image/png, image/jpeg">
    </label><br><br>

    <button type="submit">Зберегти</button>
</form>

</body>
</html>