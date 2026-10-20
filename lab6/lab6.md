У lab6.md вставити блок коду з формою (<form>) з усіма атрибутами name, method та action. :
<form action="create.php" method="POST">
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

    <button type="submit">Зберегти</button>
</form>
