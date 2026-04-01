<?php
$fileCountries = 'countries.txt';
$fileDictionary = 'dictionary.txt';
$message = "";

if (!file_exists($fileDictionary)) {
    file_put_contents($fileDictionary, "Россия\nУкраина\nБеларусь\nКазахстан\nФранция\nГермания\nСША\nКитай");
}
if (!file_exists($fileCountries)) {
    file_put_contents($fileCountries, "");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userInput = isset($_POST['country']) ? trim($_POST['country']) : '';

    if (!empty($userInput)) {
        $dictionary = file($fileDictionary, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $addedCountries = file($fileCountries, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $userInputLower = mb_strtolower($userInput);
        $dictionaryLower = array_map('mb_strtolower', $dictionary);
        $addedLower = array_map('mb_strtolower', $addedCountries);

        if (in_array($userInputLower, $dictionaryLower)) {
            if (!in_array($userInputLower, $addedLower)) {
                $index = array_search($userInputLower, $dictionaryLower);
                $originalName = $dictionary[$index];

                file_put_contents($fileCountries, $originalName . PHP_EOL, FILE_APPEND);
                $message = "<p style='color: green;'>Страна \"$originalName\" успешно добавлена!</p>";
            } else {
                $message = "<p style='color: orange;'>Эта страна уже есть в вашем списке.</p>";
            }
        } else {
            $message = "<p style='color: red;'>Ошибка: К сожалению, страны \"$userInput\" нет в нашем справочнике.</p>";
        }
    } else {
        $message = "<p style='color: blue;'>Пожалуйста, введите название страны.</p>";
    }
}

$displayList = file($fileCountries, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 2: Валидация по словарю</title>
</head>
<body>

    <h2>Добавление стран (с проверкой по словарю)</h2>

    <form method="POST" action="">
        <input type="text" name="country" placeholder="Введите название страны">
        <button type="submit">Добавить</button>
    </form>

    <?php echo $message; ?>

    <hr>

    <?php if (!empty($displayList)): ?>
        <h3>Ваш список стран:</h3>
        <select name="user_countries">
            <?php foreach ($displayList as $country): ?>
                <option value="<?php echo htmlspecialchars($country); ?>">
                    <?php echo htmlspecialchars($country); ?>
                </option>
            <?php endforeach; ?>
        </select>
    <?php else: ?>
        <p>Вы еще не добавили ни одной валидной страны.</p>
    <?php endif; ?>

    <p><small>Доступные в словаре страны (для теста): Россия, Франция, Китай и др.</small></p>

</body>
</html>