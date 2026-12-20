<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["action"] == "add") {
        $content = file_get_contents("games.csv");

        if ($content != "" && substr($content, -1) != "\n") {
            file_put_contents("games.csv", $content . PHP_EOL);
        }

        $file = fopen("games.csv", "a");

        $id = $_POST["id"];
        $name = $_POST["name"];
        $genre = $_POST["genre"];
        $year = $_POST["year"];
        $rating = $_POST["rating"];

        fputcsv($file, array($id, $name, $genre, $year, $rating));
        fclose($file);
    }

    if ($_POST["action"] == "delete") {
        $file = fopen("games.csv", "r");
        $headers = fgetcsv($file);
        $games = array();

        while (($row = fgetcsv($file)) !== false) {
            if ($row[0] != $_POST["id"]) {
                $games[] = $row;
            }
        }

        fclose($file);

        $file = fopen("games.csv", "w");
        fputcsv($file, $headers);

        foreach ($games as $game) {
            fputcsv($file, $game);
        }

        fclose($file);
    }

    header("Location: index.php");
    exit;
}

$file = fopen("games.csv", "r");
$headers = fgetcsv($file);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Каталог відеоігор</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 30px;
        }

        h1, h2 {
            text-align: center;
        }

        form {
            background-color: white;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #ccc;
        }

        input {
            padding: 8px;
            margin: 5px;
        }

        button {
            padding: 10px 20px;
            background-color: #333;
            color: white;
            border: none;
            cursor: pointer;
        }

        .delete-button {
            background-color: #c0392b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #999;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #eeeeee;
        }

        td form {
            margin: 0;
            padding: 0;
            border: none;
            background: none;
        }
    </style>
</head>
<body>

    <h1>Каталог відеоігор</h1>

    <h2>Додавання нової гри</h2>

    <form method="POST">
        <input type="hidden" name="action" value="add">
        <input type="number" name="id" placeholder="ID" required>
        <input type="text" name="name" placeholder="Назва гри" required>
        <input type="text" name="genre" placeholder="Жанр" required>
        <input type="number" name="year" placeholder="Рік випуску" required>
        <input type="number" name="rating" placeholder="Рейтинг" step="0.1" min="0" max="10" required>
        <button type="submit">Додати гру</button>
    </form>

    <h2>Список ігор</h2>

    <table>
        <tr>
            <?php
            foreach ($headers as $header) {
                echo "<th>" . htmlspecialchars($header) . "</th>";
            }
            ?>
            <th>Дія</th>
        </tr>

        <?php
        while (($row = fgetcsv($file)) !== false) {
            echo "<tr>";

            foreach ($row as $value) {
                echo "<td>" . htmlspecialchars($value) . "</td>";
            }

            echo "<td>";
            echo '<form method="POST">';
            echo '<input type="hidden" name="action" value="delete">';
            echo '<input type="hidden" name="id" value="' . htmlspecialchars($row[0]) . '">';
            echo '<button type="submit" class="delete-button">Видалити</button>';
            echo '</form>';
            echo "</td>";

            echo "</tr>";
        }

        fclose($file);
        ?>
    </table>

</body>
</html>