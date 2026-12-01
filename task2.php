<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
</head>
<body>
<h1>Анкета абитуриента</h1>
<form method="post">
    <label>ФИО: <input type="text" name="fio" required></label><br><br>
    <label>Возраст: <input type="number" name="age" required></label><br><br>
    <label>Любимый язык:
        <select name="lang">
            <option value="PHP">PHP</option>
            <option value="Python">Python</option>
            <option value="JavaScript">JavaScript</option>
            <option value="C++">C++</option>
        </select>
    </label><br><br>
    <label><input type="checkbox" name="agree"> Согласен на обработку данных</label><br><br>
    <button type="submit">Отправить</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fio = $_POST['fio'] ?? '';
    $age = (int)($_POST['age'] ?? 0);
    $lang = $_POST['lang'] ?? '';
    $agree = isset($_POST['agree']);
    $errors = [];

    if (trim($fio) === '') $errors[] = "Не заполнено ФИО.";
    if ($age < 14) $errors[] = "Возраст должен быть не меньше 14 лет.";
    if (!$agree) $errors[] = "Без согласия анкета не принимается.";

    if (!empty($errors)) {
        echo '<p style="color:red;">';
        foreach ($errors as $err) echo "$err<br>";
        echo '</p>';
    } else {
        $fioSafe = htmlspecialchars($fio);
        $ageSafe = htmlspecialchars($age);
        $langSafe = htmlspecialchars($lang);
        echo "<h3>Анкета принята!</h3>";
        echo "Имя: $fioSafe<br>";
        echo "Возраст: $ageSafe<br>";
        echo "Любимый язык: $langSafe<br>";
        if ($lang === 'PHP') {
            echo "<p>Отличный выбор!</p>";
        }
    }
}
?>
</body>
</html>