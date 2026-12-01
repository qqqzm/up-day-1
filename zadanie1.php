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
            <option value="<?= $i ?>"><?= $i ?></option>
        <?php endfor; ?>
    </select>
    <button type="submit">Показать</button>
</form>

<hr>

</body>
</html>

<?php

if (isset($_GET['n'])) {
    $n = (int)$_GET['n'];

    if ($n < 2 || $n > 9) {
        echo "<p>Пожалуйста, выберите число от 2 до 9.</p>";
    } else {
        echo "<h3>Таблица умножения на $n</h3>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";

        for ($i = 1; $i <= 10; $i++) {
            $res = $n * $i;

            if ($res % 2 == 0) {
                $style = ' style="background:#ffe9d2"';
            } else {
                $style = '';
            }

            echo "<tr$style>";
            echo "<td>$n × $i</td>";
            echo "<td>$res</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
} else {
    echo "<p>Выберите число и нажмите «Показать».</p>";
}
