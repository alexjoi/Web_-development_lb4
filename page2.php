<?php
session_start();

$sessionName = isset($_SESSION["name"]) ? $_SESSION["name"] : "Немає даних";
$cookieName = isset($_COOKIE["name"]) ? $_COOKIE["name"] : "Немає даних";
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Порівняння Cookie та Session</title>
</head>
<body>
    <h1>Порівняння Cookie та Session</h1>

    <h2>Session</h2>
    <p><?php echo htmlspecialchars($sessionName); ?></p>

    <h2>Cookie</h2>
    <p><?php echo htmlspecialchars($cookieName); ?></p>

    <h2>Порівняння</h2>

    <?php
    if ($sessionName == $cookieName) {
        echo "<p>Дані збігаються.</p>";
    } else {
        echo "<p>Дані відрізняються.</p>";
    }
    ?>

    <a href="logout.php">Завершити Session</a>
    <br><br>
    <a href="index.php">Повернутися на головну</a>
</body>
</html>