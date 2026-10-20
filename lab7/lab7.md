У lab7.md винести фрагмент коду вашого блоку валідації (if ($_SERVER['REQUEST_METHOD'] === 'POST') { ... }).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newTask = [
        "title" => $_POST["title"] ?? "",
        "priority" => $_POST["priority"] ?? "Low",
        "is_completed" => false
    ];
    $tasks[] = $newTask;
}
?>
