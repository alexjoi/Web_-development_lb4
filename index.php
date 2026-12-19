<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);

    if ($name != "") {
        $_SESSION["name"] = $name;
        setcookie("name", $name, time() + 3600, "/");

        header("Location: index.php");
        exit;
    }
}

$sessionName = isset($_SESSION["name"]) ? $_SESSION["name"] : "";
$cookieName = isset($_COOKIE["name"]) ? $_COOKIE["name"] : "";
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Збереження імені</title>
</head>
<body>
    <h1>Введення імені</h1>

    <form method="POST">
        <label>Ваше ім'я:</label>
        <input type="text" name="name" required>
        <button type="submit">Зберегти</button>
    </form>

    <h2>Збережені дані</h2>

    <p>Session: <?php echo htmlspecialchars($sessionName); ?></p>
    <p>Cookie: <?php echo htmlspecialchars($cookieName); ?></p>

    <a href="page2.php">Перейти на другу сторінку</a>
</body>
</html>