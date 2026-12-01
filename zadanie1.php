<?php

$n = isset($_GET['n']) ? (int)$_GET['n'] : 0;
$valid = ($n >= 2 && $n <= 9);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
</head>
<body>

<h2>Таблица умножения</h2>

<form method="GET" action="">
    <label for="n">Выберите число:</label>
    <select name="n" id="n">
        <?php for ($i = 2; $i <= 9; $i++): ?>
            <option value="<?= $i ?>" <?= ($i == $n) ? 'selected' : '' ?>>
                <?= $i ?>
            </option>
        <?php endfor; ?>
    </select>
    <button type="submit">Показать</button>
</form>

<hr>

<?php if ($valid): ?>
    <h3>Таблица умножения на <?= $n ?></h3>
    <table border="1" cellpadding="5" cellspacing="0">
        <?php for ($i = 1; $i <= 10; $i++):
            $res = $n * $i;
            $bg = ($res % 2 == 0) ? ' style="background:#ffe9d2"' : '';
            ?>
            <tr<?= $bg ?>>
                <td><?= $n ?> × <?= $i ?></td>
                <td><?= $res ?></td>
            </tr>
        <?php endfor; ?>
    </table>
<?php elseif (isset($_GET['n'])): ?>
    <p>Пожалуйста, выберите число от 2 до 9.</p>
<?php else: ?>
    <p>Выберите число и нажмите «Показать».</p>
<?php endif; ?>

</body>
</html>