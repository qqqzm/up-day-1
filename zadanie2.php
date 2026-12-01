<?php

$errors = [];
$success = false;
$data = [
    'name' => '',
    'age' => '',
    'language' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $age  = (int)($_POST['age'] ?? 0);
    $lang = $_POST['language'] ?? '';

    $data = [
        'name' => $name,
        'age'  => $age ?: '',
        'language' => $lang
    ];

    if ($name === '') {
        $errors[] = 'Не указано ФИО.';
    }
    if ($age < 14) {
        $errors[] = 'Возраст не указан или меньше 14 лет.';
    }
    if ($lang === '') {
        $errors[] = 'Не выбран любимый язык программирования.';
    }
    if (!isset($_POST['agree'])) {
        $errors[] = 'Без согласия анкета не принимается.';
    }

    if (empty($errors)) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 20px; }
        .card { border: 2px solid #4caf50; padding: 15px; border-radius: 8px; background: #f1f8e9; }
        .error { color: red; font-weight: bold; }
        label { display: block; margin: 10px 0 5px; }
        input[type="text"], input[type="number"], select {
            width: 100%; padding: 6px; box-sizing: border-box;
        }
        button { margin-top: 15px; padding: 8px 20px; }
    </style>
</head>
<body>

<h2>Анкета</h2>

<?php if ($success): ?>
    <div class="card">
        <h3>Анкета принята!</h3>
        <p><b>Имя:</b> <?= htmlspecialchars($data['name']) ?></p>
        <p><b>Возраст:</b> <?= htmlspecialchars((string)$data['age']) ?></p>
        <p><b>Любимый язык:</b> <?= htmlspecialchars($data['language']) ?></p>
        <?php if ($data['language'] === 'PHP'): ?>
            <p><i>Отличный выбор!</i></p>
        <?php endif; ?>
    </div>
<?php else: ?>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $err): ?>
                <p><?= htmlspecialchars($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">ФИО:</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($data['name']) ?>" required>

        <label for="age">Возраст:</label>
        <input type="number" id="age" name="age" min="1" value="<?= htmlspecialchars((string)$data['age']) ?>" required>

        <label for="language">Любимый язык программирования:</label>
        <select id="language" name="language" required>
            <option value="">— выберите —</option>
            <?php foreach (['PHP', 'Python', 'JavaScript', 'C++'] as $l): ?>
                <option value="<?= $l ?>" <?= ($data['language'] === $l) ? 'selected' : '' ?>>
                    <?= $l ?>
                </option>
            <?php endforeach; ?>
        </select>

        <p>
            <label>
                <input type="checkbox" name="agree" value="1" <?= isset($_POST['agree']) ? 'checked' : '' ?>>
                Согласен на обработку данных
            </label>
        </p>

        <button type="submit">Отправить</button>
    </form>

<?php endif; ?>

</body>
</html>