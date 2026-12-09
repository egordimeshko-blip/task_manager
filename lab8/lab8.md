У файл lab8.md надіслати код обробника файлових завантажень.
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